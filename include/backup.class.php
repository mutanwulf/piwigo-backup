<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

/**
 * Backup-Engine: arbeitet in kleinen, wiederaufnehmbaren Schritten,
 * damit PHP-Zeitlimits von Shared Hosting kein Problem sind.
 *
 * Ablauf eines Jobs:  db  ->  scan  ->  files  ->  finish
 * Zustand liegt in <store>/job.json, Ergebnis in <store>/<YYYYMMDD-HHMMSS>/
 */
class PwgBackup
{
  const CONF_KEY   = 'piwigo_backup';
  const BATCH_ROWS = 500;
  const FILE_RE    = '/^(db\.sql(\.gz)?|files-\d{4}\.zip|README\.txt)$/';

  /** Nur fuer Tests: feste Zeit pro Schritt in Sekunden. */
  static $budget = null;

  /** Verzeichnis-Schluessel => Sprachschluessel der Beschriftung */
  static $dir_labels = array(
    'upload'    => 'pwgb_dir_upload',
    'galleries' => 'pwgb_dir_galleries',
    'local'     => 'pwgb_dir_local',
    'plugins'   => 'pwgb_dir_plugins',
    'themes'    => 'pwgb_dir_themes',
  );

  /** Uebersetzter Text mit sprintf-Argumenten (Texte stehen in language/<code>/plugin.lang.php) */
  static function t($key, $args = array())
  {
    $s = l10n($key);
    return count($args) ? vsprintf($s, $args) : $s;
  }

  /* ------------------------------------------------------------------ */
  /* Konfiguration                                                       */
  /* ------------------------------------------------------------------ */

  static function defaults()
  {
    return array(
      'dirs'             => array('upload', 'galleries', 'local'),
      'part_mb'          => 50,
      'keep'             => 3,
      'skip_history'     => true,
      'auto_db_hours'    => 24,
      'auto_files_hours' => 168,
      'store_dir'        => '',
      'token'            => '',
      'cron_key'         => '',
      'last_db'          => 0,
      'last_files'       => 0,
    );
  }

  static function config()
  {
    global $conf;
    $c = isset($conf[self::CONF_KEY]) ? $conf[self::CONF_KEY] : array();
    if (is_string($c))
    {
      $d = json_decode($c, true);
      $c = is_array($d) ? $d : array();
    }
    if (!is_array($c)) $c = array();

    $cfg = array_merge(self::defaults(), $c);
    $changed = false;
    if ($cfg['token'] === '')    { $cfg['token']    = bin2hex(random_bytes(8));  $changed = true; }
    if ($cfg['cron_key'] === '') { $cfg['cron_key'] = bin2hex(random_bytes(16)); $changed = true; }
    if ($changed) self::saveConfig($cfg);
    return $cfg;
  }

  static function saveConfig($cfg)
  {
    conf_update_param(self::CONF_KEY, json_encode($cfg), true);
  }

  static function updateConfig($changes)
  {
    $cfg = self::config();
    self::saveConfig(array_merge($cfg, $changes));
  }

  /* ------------------------------------------------------------------ */
  /* Pfade                                                               */
  /* ------------------------------------------------------------------ */

  static function root()
  {
    static $r = null;
    if ($r === null)
    {
      $r = rtrim(str_replace('\\', '/', realpath(PHPWG_ROOT_PATH)), '/');
    }
    return $r;
  }

  static function dirPath($key)
  {
    global $conf;
    if ($key == 'upload' && !empty($conf['upload_dir']))
    {
      $p = preg_replace('#^\./#', '', trim($conf['upload_dir']));
      $p = trim($p, '/');
      if ($p !== '' && $p[0] !== '/' && strpos($p, '..') === false) return $p;
    }
    return $key;
  }

  static function storeDir()
  {
    global $conf;
    $cfg = self::config();

    if ($cfg['store_dir'] !== '')
    {
      $dir = rtrim(str_replace('\\', '/', $cfg['store_dir']), '/');
    }
    else
    {
      $data = isset($conf['data_location']) ? $conf['data_location'] : '_data/';
      $data = preg_replace('#^\./#', '', trim($data));
      $base = ($data !== '' && $data[0] === '/') ? rtrim($data, '/') : self::root().'/'.trim($data, '/');
      $dir = $base.'/backups_'.$cfg['token'];
    }

    if (!is_dir($dir) && !@mkdir($dir, 0755, true))
    {
      throw new Exception(self::t('pwgb_err_mkdir', array($dir)));
    }
    if (!is_writable($dir))
    {
      throw new Exception(self::t('pwgb_err_notwritable', array($dir)));
    }

    if (!is_file($dir.'/.htaccess'))
    {
      @file_put_contents($dir.'/.htaccess',
        "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n".
        "<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n");
    }
    if (!is_file($dir.'/index.php'))
    {
      @file_put_contents($dir.'/index.php', "<?php\n// Zugriff verweigert\n");
    }
    return $dir;
  }

  static function setDir($id)
  {
    if (!preg_match('/^\d{8}-\d{6}$/', $id)) throw new Exception(self::t('pwgb_err_bad_id'));
    return self::storeDir().'/'.$id;
  }

  /* ------------------------------------------------------------------ */
  /* Job-Zustand                                                         */
  /* ------------------------------------------------------------------ */

  static function loadJob()
  {
    $f = self::storeDir().'/job.json';
    if (!is_file($f)) return null;
    $j = json_decode(file_get_contents($f), true);
    return is_array($j) ? $j : null;
  }

  static function saveJob($job)
  {
    $json = json_encode($job);
    if ($json === false) throw new Exception(self::t('pwgb_err_job_json'));
    $f = self::storeDir().'/job.json';
    $tmp = $f.'.tmp';
    if (file_put_contents($tmp, $json) === false || !@rename($tmp, $f))
    {
      throw new Exception(self::t('pwgb_err_job_write'));
    }
  }

  static function addLog(&$job, $key, $args = array())
  {
    $job['log'][] = array('t' => time(), 'k' => $key, 'a' => $args);
    if (count($job['log']) > 30) $job['log'] = array_slice($job['log'], -30);
  }

  /** Log-Eintraege in der Sprache des aktuellen Aufrufs ausgeben */
  static function renderLog($log)
  {
    $out = array();
    foreach ($log as $e)
    {
      $out[] = date('H:i:s', $e['t']).'  '.self::t($e['k'], $e['a']);
    }
    return $out;
  }

  /* ------------------------------------------------------------------ */
  /* Start / Abbruch                                                     */
  /* ------------------------------------------------------------------ */

  static function start($type, $direct = false)
  {
    if (!in_array($type, array('db', 'files', 'full'), true)) throw new Exception(self::t('pwgb_err_bad_type'));
    $cfg = self::config();
    $store = self::storeDir();

    if (self::loadJob()) throw new Exception(self::t('pwgb_err_already_running'));

    $do_db    = ($type == 'db'    || $type == 'full');
    $do_files = ($type == 'files' || $type == 'full');

    if ($do_files)
    {
      if (!class_exists('ZipArchive')) throw new Exception(self::t('pwgb_err_no_zip'));
      if (!count($cfg['dirs'])) throw new Exception(self::t('pwgb_err_no_dirs'));
    }

    // ID = Zeitstempel; bei Kollision (zwei Starts in derselben Sekunde) eine Sekunde weiterzaehlen
    $t = time();
    do
    {
      $id = date('Ymd-His', $t++);
      $dir = $store.'/'.$id;
    }
    while (is_dir($dir) && $t < time() + 60);
    if (!@mkdir($dir, 0755)) throw new Exception(self::t('pwgb_err_mkdir_set'));

    $stack = array();
    foreach ($cfg['dirs'] as $key)
    {
      if (!isset(self::$dir_labels[$key])) continue;
      $rel = self::dirPath($key);
      if (is_dir(self::root().'/'.$rel)) $stack[] = $rel;
    }

    $job = array(
      'id'           => $id,
      'type'         => $type,
      'started'      => time(),
      'do_db'        => $do_db,
      'do_files'     => $do_files,
      'part_bytes'   => max(10, (int) $cfg['part_mb']) * 1048576,
      'skip_history' => (bool) $cfg['skip_history'],
      'phase'        => $do_db ? 'db' : 'scan',
      'db'           => array(
        'tables' => null, 'ti' => 0, 'off' => -1, 'order' => '', 'size' => 0,
        'file'   => function_exists('gzopen') ? 'db.sql.gz' : 'db.sql',
      ),
      'scan'         => array('stack' => $stack, 'count' => 0, 'bytes' => 0, 'fsize' => 0),
      'files'        => array('pos' => 0, 'part' => 0, 'done' => 0, 'bytes' => 0, 'skipped' => 0),
      'error'        => null,
      'log'          => array(),
      // Direkt-Modus: fertige Dateien werden vom Browser geholt und danach vom Server geloescht
      'direct'       => (bool) $direct,
      'ready'        => array(),
      'readme'       => false,
    );
    self::addLog($job, $direct ? 'pwgb_log_started_direct' : 'pwgb_log_started', array($id, $type));
    self::saveJob($job);
    return self::jobStatus($job);
  }

  /** Direkt-Modus: Browser hat die Datei vollstaendig erhalten -> vom Server loeschen. */
  static function release($file)
  {
    if (!preg_match(self::FILE_RE, $file)) throw new Exception(self::t('pwgb_err_bad_file'));
    $store = self::storeDir();
    $lock = fopen($store.'/job.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) throw new Exception(self::t('pwgb_err_busy_release'));
    try
    {
      $job = self::loadJob();
      if (!$job || empty($job['direct']) || !in_array($file, $job['ready'], true))
      {
        throw new Exception(self::t('pwgb_err_not_ready'));
      }
      @unlink($store.'/'.$job['id'].'/'.$file);
      $job['ready'] = array_values(array_diff($job['ready'], array($file)));
      self::saveJob($job);
    }
    catch (Exception $e)
    {
      flock($lock, LOCK_UN); fclose($lock);
      throw $e;
    }
    flock($lock, LOCK_UN); fclose($lock);
    return array('released' => $file);
  }

  static function cancel()
  {
    $store = self::storeDir();
    $lock = fopen($store.'/job.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB))
    {
      throw new Exception(self::t('pwgb_err_busy_cancel'));
    }
    $job = self::loadJob();
    if ($job)
    {
      self::rrmdir($store.'/'.$job['id']);
      @unlink($store.'/job.json');
    }
    flock($lock, LOCK_UN);
    fclose($lock);
    return array('phase' => 'idle', 'percent' => 0, 'message' => self::t('pwgb_msg_cancelled'), 'log' => array());
  }

  /* ------------------------------------------------------------------ */
  /* Schritt-Ausfuehrung                                                 */
  /* ------------------------------------------------------------------ */

  static function status()
  {
    $job = self::loadJob();
    return $job ? self::jobStatus($job)
                : array('phase' => 'idle', 'percent' => 0, 'message' => '', 'log' => array());
  }

  /** Fuehrt Arbeit fuer ca. 20 s aus und gibt den Status zurueck. */
  static function step()
  {
    $store = self::storeDir();
    $lock = fopen($store.'/job.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB))
    {
      return array('phase' => 'busy', 'percent' => 0,
        'message' => self::t('pwgb_msg_busy'), 'log' => array());
    }

    try
    {
      $result = self::stepLocked();
    }
    catch (Exception $e)
    {
      flock($lock, LOCK_UN);
      fclose($lock);
      throw $e;
    }
    flock($lock, LOCK_UN);
    fclose($lock);
    return $result;
  }

  private static function stepLocked()
  {
    $job = self::loadJob();
    if (!$job) return self::status();

    ignore_user_abort(true);
    $max = (int) ini_get('max_execution_time');
    $budget = ($max > 0) ? max(3, min(20, $max * 0.6)) : 20;
    if (self::$budget !== null) $budget = self::$budget;
    @set_time_limit(max($max, 120));
    $deadline = microtime(true) + $budget;

    $job['error'] = null;
    try
    {
      while ($job['phase'] != 'done' && microtime(true) < $deadline)
      {
        // Direkt-Modus: erst weiterarbeiten, wenn der Browser alle fertigen Dateien geholt hat
        if (!empty($job['ready']) && ($job['phase'] == 'files' || $job['phase'] == 'finish')) break;

        switch ($job['phase'])
        {
          case 'db':     self::stepDb($job, $deadline);    break;
          case 'scan':   self::stepScan($job, $deadline);  break;
          case 'files':  self::stepFiles($job, $deadline); break;
          case 'finish': self::finish($job);               break;
          default: throw new Exception(self::t('pwgb_err_unknown_phase', array($job['phase'])));
        }
      }
      if ($job['phase'] != 'done') self::saveJob($job);
    }
    catch (Exception $e)
    {
      $job['error'] = $e->getMessage();
      self::addLog($job, 'pwgb_log_error', array($e->getMessage()));
      self::saveJob($job);
    }
    return self::jobStatus($job);
  }

  /* ------------------------------------------------------------------ */
  /* Phase: Datenbank                                                    */
  /* ------------------------------------------------------------------ */

  private static function stepDb(&$job, $deadline)
  {
    global $prefixeTable;
    $d =& $job['db'];
    $file = self::storeDir().'/'.$job['id'].'/'.$d['file'];
    self::truncateTo($file, $d['size']);

    if ($d['tables'] === null)
    {
      $tables = array();
      $res = pwg_query('SHOW TABLES');
      while ($row = pwg_db_fetch_row($res))
      {
        if (strpos($row[0], $prefixeTable) === 0) $tables[] = $row[0];
      }
      $cs = 'utf8';
      $res = pwg_query("SHOW VARIABLES LIKE 'character_set_connection'");
      if ($row = pwg_db_fetch_row($res)) $cs = $row[1];

      $head = "-- Piwigo Backup ".date('Y-m-d H:i:s')."\n"
            . "-- Table prefix: ".$prefixeTable."\n\n"
            . "/*!40101 SET NAMES ".$cs." */;\n"
            . "SET FOREIGN_KEY_CHECKS=0;\n"
            . "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n";
      $d['size']   = self::dbAppend($file, $head);
      $d['tables'] = $tables;
      $d['off']    = -1;
      self::addLog($job, 'pwgb_log_tables', array(count($tables)));
      self::saveJob($job);
    }

    $n = count($d['tables']);
    while ($d['ti'] < $n && microtime(true) < $deadline)
    {
      $t = $d['tables'][$d['ti']];
      $short = substr($t, strlen($prefixeTable));

      if ($d['off'] == -1)
      {
        $res = pwg_query('SHOW CREATE TABLE `'.$t.'`');
        $row = pwg_db_fetch_row($res);
        $out = "--\n-- Tabelle `".$t."`\n--\n\nDROP TABLE IF EXISTS `".$t."`;\n".$row[1].";\n\n";

        $order = array();
        $res = pwg_query("SHOW KEYS FROM `".$t."` WHERE Key_name = 'PRIMARY'");
        while ($k = pwg_db_fetch_assoc($res))
        {
          $order[(int) $k['Seq_in_index']] = '`'.$k['Column_name'].'`';
        }
        ksort($order);
        $d['order'] = implode(',', $order);

        $d['size'] = self::dbAppend($file, $out);
        $d['off'] = 0;

        $nodata = ($short == 'sessions') || ($job['skip_history'] && $short == 'history');
        if ($nodata)
        {
          $d['ti']++;
          $d['off'] = -1;
        }
        self::saveJob($job);
        continue;
      }

      $sql = 'SELECT * FROM `'.$t.'`'
           . ($d['order'] !== '' ? ' ORDER BY '.$d['order'] : '')
           . ' LIMIT '.(int) $d['off'].','.self::BATCH_ROWS;
      $res = pwg_query($sql);
      $vals = array();
      while ($r = pwg_db_fetch_assoc($res))
      {
        $line = array();
        foreach ($r as $v)
        {
          $line[] = ($v === null) ? 'NULL' : "'".pwg_db_real_escape_string((string) $v)."'";
        }
        $vals[] = '('.implode(',', $line).')';
      }
      $cnt = count($vals);

      if ($cnt > 0)
      {
        $d['size'] = self::dbAppend($file, 'INSERT INTO `'.$t.'` VALUES '.implode(",\n", $vals).";\n");
        $d['off'] += $cnt;
      }
      if ($cnt < self::BATCH_ROWS)
      {
        $d['size'] = self::dbAppend($file, "\n");
        $d['ti']++;
        $d['off'] = -1;
      }
      self::saveJob($job);
    }

    if ($d['ti'] >= $n)
    {
      $d['size'] = self::dbAppend($file, "SET FOREIGN_KEY_CHECKS=1;\n");
      self::addLog($job, 'pwgb_log_db_done', array(self::humanSize($d['size'])));
      if (!empty($job['direct'])) $job['ready'][] = $d['file'];
      $job['phase'] = $job['do_files'] ? 'scan' : 'finish';
      self::saveJob($job);
    }
  }

  private static function dbAppend($file, $str)
  {
    if (substr($file, -3) === '.gz')
    {
      $h = gzopen($file, 'ab6');
      if (!$h) throw new Exception(self::t('pwgb_err_db_write'));
      gzwrite($h, $str);
      gzclose($h);
    }
    elseif (file_put_contents($file, $str, FILE_APPEND) === false)
    {
      throw new Exception(self::t('pwgb_err_db_write'));
    }
    clearstatcache(true, $file);
    return filesize($file);
  }

  private static function truncateTo($file, $size)
  {
    clearstatcache(true, $file);
    if (!is_file($file)) return;
    $cur = filesize($file);
    if ($cur > $size)
    {
      $h = fopen($file, 'r+b');
      ftruncate($h, $size);
      fclose($h);
    }
  }

  /* ------------------------------------------------------------------ */
  /* Phase: Dateien suchen                                               */
  /* ------------------------------------------------------------------ */

  private static function stepScan(&$job, $deadline)
  {
    $s =& $job['scan'];
    $root = self::root();
    $store = rtrim(str_replace('\\', '/', realpath(self::storeDir())), '/');
    $list = self::storeDir().'/'.$job['id'].'/filelist.txt';
    self::truncateTo($list, $s['fsize']);

    $h = fopen($list, 'ab');
    if (!$h) throw new Exception(self::t('pwgb_err_list_write'));
    $lastSave = microtime(true);

    while (count($s['stack']) && microtime(true) < $deadline)
    {
      $rel = array_pop($s['stack']);
      $abs = $root.'/'.$rel;

      $real = realpath($abs);
      if ($real === false) continue;
      if (rtrim(str_replace('\\', '/', $real), '/') === $store) continue; // Backup-Ordner nie mitsichern

      $entries = @scandir($abs);
      if ($entries === false)
      {
        self::addLog($job, 'pwgb_log_unreadable', array($rel));
        continue;
      }

      $buf = '';
      foreach ($entries as $e)
      {
        if ($e === '.' || $e === '..') continue;
        $r = $rel.'/'.$e;
        $a = $abs.'/'.$e;
        if (is_link($a)) continue;
        if (!preg_match('//u', $e))
        {
          self::addLog($job, 'pwgb_log_skip_utf8', array($rel.'/...'));
          continue;
        }
        if (is_dir($a))
        {
          $s['stack'][] = $r;
        }
        elseif (is_file($a) && strpos($e, "\n") === false && strpos($e, "\r") === false)
        {
          $buf .= $r."\n";
          $s['count']++;
          $s['bytes'] += (int) @filesize($a);
        }
      }
      fwrite($h, $buf);

      if (microtime(true) - $lastSave > 2)
      {
        fflush($h);
        clearstatcache(true, $list);
        $s['fsize'] = filesize($list);
        self::saveJob($job);
        $lastSave = microtime(true);
      }
    }

    fflush($h);
    fclose($h);
    clearstatcache(true, $list);
    $s['fsize'] = filesize($list);

    if (!count($s['stack']))
    {
      self::addLog($job, 'pwgb_log_scan_done', array($s['count'], self::humanSize($s['bytes'])));
      $job['phase'] = $s['count'] > 0 ? 'files' : 'finish';
    }
    self::saveJob($job);
  }

  /* ------------------------------------------------------------------ */
  /* Phase: Dateien packen                                               */
  /* ------------------------------------------------------------------ */

  private static function stepFiles(&$job, $deadline)
  {
    $f =& $job['files'];
    $root = self::root();
    $dir = self::storeDir().'/'.$job['id'];
    $list = $dir.'/filelist.txt';

    $fh = fopen($list, 'rb');
    if (!$fh) throw new Exception(self::t('pwgb_err_list_missing'));
    fseek($fh, $f['pos']);

    $stored = '/\.(jpe?g|png|gif|webp|heic|mp4|m4v|mov|avi|mkv|webm|mp3|zip|gz|7z|rar)$/i';

    while (microtime(true) < $deadline)
    {
      $entries = array();
      $bytes = 0;
      while (($line = fgets($fh)) !== false)
      {
        $rel = rtrim($line, "\r\n");
        if ($rel === '') continue;
        $a = $root.'/'.$rel;
        if (!is_file($a) || !is_readable($a))
        {
          $f['skipped']++;
          self::addLog($job, 'pwgb_log_skip_file', array($rel));
          continue;
        }
        $sz = (int) filesize($a);
        $entries[] = $rel;
        $bytes += $sz;
        if ($bytes >= $job['part_bytes'] || count($entries) >= 2000) break;
      }
      $newpos = ftell($fh);

      if (!count($entries))
      {
        $f['pos'] = $newpos;
        $job['phase'] = 'finish';
        break;
      }

      $partNo = $f['part'] + 1;
      $path = $dir.'/'.sprintf('files-%04d.zip', $partNo);
      @unlink($path);

      $zip = new ZipArchive();
      if ($zip->open($path, ZipArchive::CREATE) !== true)
      {
        fclose($fh);
        throw new Exception(self::t('pwgb_err_zip_open', array(basename($path))));
      }
      foreach ($entries as $rel)
      {
        if (!$zip->addFile($root.'/'.$rel, $rel))
        {
          $f['skipped']++;
          continue;
        }
        if (method_exists($zip, 'setCompressionName') && preg_match($stored, $rel))
        {
          $zip->setCompressionName($rel, ZipArchive::CM_STORE);
        }
      }
      if (!$zip->close())
      {
        fclose($fh);
        @unlink($path);
        throw new Exception(self::t('pwgb_err_zip_close', array($partNo)));
      }

      $f['pos']   = $newpos;
      $f['part']  = $partNo;
      $f['done'] += count($entries);
      $f['bytes'] += $bytes;
      if (!empty($job['direct']))
      {
        $job['ready'][] = basename($path);
        self::saveJob($job);
        break;
      }
      self::saveJob($job);
    }
    fclose($fh);
  }

  /* ------------------------------------------------------------------ */
  /* Abschluss                                                           */
  /* ------------------------------------------------------------------ */

  private static function finish(&$job)
  {
    global $prefixeTable;
    $dir = self::storeDir().'/'.$job['id'];
    @unlink($dir.'/filelist.txt');
    $direct = !empty($job['direct']);

    if ($direct && !empty($job['readme']))
    {
      // Alles geliefert und freigegeben: Server aufraeumen
      self::rrmdir($dir);
      $changes = array();
      if ($job['do_db'])    $changes['last_db']    = time();
      if ($job['do_files']) $changes['last_files'] = time();
      self::updateConfig($changes);
      self::addLog($job, 'pwgb_log_direct_done');
      @unlink(self::storeDir().'/job.json');
      $job['phase'] = 'done';
      return;
    }

    $manifest = array(
      'id'       => $job['id'],
      'type'     => $job['type'],
      'started'  => $job['started'],
      'finished' => time(),
      'db_file'  => $job['do_db'] ? $job['db']['file'] : null,
      'parts'    => $job['do_files'] ? $job['files']['part'] : 0,
      'files'    => $job['files']['done'],
      'skipped'  => $job['files']['skipped'],
      'prefix'   => $prefixeTable,
      'piwigo'   => defined('PHPWG_VERSION') ? PHPWG_VERSION : '',
    );
    file_put_contents($dir.'/manifest.json', json_encode($manifest));

    $readme = self::t('pwgb_readme_head', array($job['id']));
    if ($job['do_db'])    $readme .= self::t('pwgb_readme_db', array($job['db']['file'], $prefixeTable));
    if ($job['do_files']) $readme .= self::t('pwgb_readme_files');
    $readme = str_replace("\n", "\r\n", $readme);   // Windows-Editoren
    file_put_contents($dir.'/README.txt', $readme);

    if ($direct)
    {
      // README als letzte Datei ausliefern, danach beendet der naechste Schritt den Job
      $job['readme'] = true;
      $job['ready'][] = 'README.txt';
      self::saveJob($job);
      return;
    }

    $changes = array();
    if ($job['do_db'])    $changes['last_db']    = time();
    if ($job['do_files']) $changes['last_files'] = time();
    self::updateConfig($changes);

    if ($job['do_files'] && $job['files']['skipped'] > 0)
    {
      self::addLog($job, 'pwgb_log_finished_skipped', array($job['files']['skipped']));
    }
    else
    {
      self::addLog($job, 'pwgb_log_finished');
    }

    // Erst Job-Datei entfernen, damit der neue Satz bei der Aufbewahrung mitzaehlt
    @unlink(self::storeDir().'/job.json');
    self::applyRetention();
    $job['phase'] = 'done';
  }

  static function applyRetention()
  {
    $cfg = self::config();
    $keep = (int) $cfg['keep'];
    if ($keep < 1) return;

    $withFiles = array();
    $dbOnly = array();
    foreach (self::listSets() as $set)
    {
      if (!$set['complete']) continue;
      if ($set['has_files']) $withFiles[] = $set['id']; else $dbOnly[] = $set['id'];
    }
    // listSets() liefert neueste zuerst
    foreach (array_slice($withFiles, $keep) as $id) self::rrmdir(self::setDir($id));
    foreach (array_slice($dbOnly, $keep) as $id)    self::rrmdir(self::setDir($id));
  }

  /* ------------------------------------------------------------------ */
  /* Automatik (Cron-URL)                                                */
  /* ------------------------------------------------------------------ */

  static function cron($force = '')
  {
    $cfg = self::config();
    $job = self::loadJob();

    if (!$job)
    {
      $now = time();
      $type = '';
      if (in_array($force, array('db', 'files', 'full'), true))
      {
        $type = $force;
      }
      else
      {
        $db_due    = $cfg['auto_db_hours'] > 0 && ($now - $cfg['last_db']) >= $cfg['auto_db_hours'] * 3600;
        $files_due = $cfg['auto_files_hours'] > 0 && count($cfg['dirs'])
                     && ($now - $cfg['last_files']) >= $cfg['auto_files_hours'] * 3600;
        if ($files_due)  $type = 'full';
        elseif ($db_due) $type = 'db';
      }
      if ($type === '')
      {
        return array('phase' => 'idle', 'percent' => 0, 'message' => self::t('pwgb_msg_nothing'), 'log' => array());
      }
      self::start($type);
    }
    return self::step();
  }

  /* ------------------------------------------------------------------ */
  /* Status / Listen                                                     */
  /* ------------------------------------------------------------------ */

  static function jobStatus($job)
  {
    $phase = $job['phase'];
    $r = array(
      'phase' => $phase, 'id' => $job['id'], 'error' => $job['error'],
      'log'   => self::renderLog(array_slice($job['log'], -8)),
    );

    $r['direct'] = !empty($job['direct']);
    $r['ready'] = array();
    if (!empty($job['ready']))
    {
      foreach ($job['ready'] as $fn)
      {
        $p = self::storeDir().'/'.$job['id'].'/'.$fn;
        $r['ready'][] = array('name' => $fn, 'bytes' => is_file($p) ? filesize($p) : 0);
      }
    }

    if ($phase == 'done')
    {
      $r['percent'] = 100;
      $r['message'] = self::t('pwgb_msg_done');
      return $r;
    }

    // Anteile der Phasen am Gesamtfortschritt
    if (!$job['do_files'])      $rng = array('db' => array(0, 100));
    elseif ($job['do_db'])      $rng = array('db' => array(0, 10), 'scan' => array(10, 15), 'files' => array(15, 100));
    else                        $rng = array('scan' => array(0, 5), 'files' => array(5, 100));

    $frac = 0;
    switch ($phase)
    {
      case 'db':
        $d = $job['db'];
        $n = is_array($d['tables']) ? count($d['tables']) : 0;
        $frac = $n ? min(1, $d['ti'] / $n) : 0;
        $r['message'] = ($n && $d['ti'] < $n)
          ? self::t('pwgb_msg_db_named', array(min($n, $d['ti'] + 1), $n, $d['tables'][$d['ti']]))
          : self::t('pwgb_msg_db', array(min($n, $d['ti'] + 1), $n));
        break;
      case 'scan':
        $s = $job['scan'];
        $frac = 0.5;
        $r['message'] = self::t('pwgb_msg_scan', array($s['count'], self::humanSize($s['bytes'])));
        break;
      case 'files':
        $total = max(1, $job['scan']['bytes']);
        $frac = min(1, $job['files']['bytes'] / $total);
        $r['message'] = self::t('pwgb_msg_files', array($job['files']['done'], $job['scan']['count'],
                          self::humanSize($job['files']['bytes']), self::humanSize($job['scan']['bytes'])));
        break;
      default:
        $frac = 1;
        $r['message'] = self::t('pwgb_msg_finish');
        $rng[$phase] = array(99, 99);
    }
    $range = isset($rng[$phase]) ? $rng[$phase] : array(99, 99);
    $r['percent'] = (int) round($range[0] + ($range[1] - $range[0]) * $frac);
    if ($job['error']) $r['message'] = self::t('pwgb_msg_error', array($job['error']));
    return $r;
  }

  /** Alle Sicherungssaetze, neueste zuerst. */
  static function listSets()
  {
    $store = self::storeDir();
    $job = self::loadJob();
    $active = $job ? $job['id'] : null;
    $sets = array();

    foreach (scandir($store) as $e)
    {
      if (!preg_match('/^\d{8}-\d{6}$/', $e) || !is_dir($store.'/'.$e) || $e === $active) continue;

      $files = array();
      $total = 0;
      $has_db = $has_files = false;
      foreach (scandir($store.'/'.$e) as $fn)
      {
        if (!preg_match(self::FILE_RE, $fn)) continue;
        $sz = filesize($store.'/'.$e.'/'.$fn);
        $files[] = array('name' => $fn, 'size' => self::humanSize($sz));
        $total += $sz;
        if (strpos($fn, 'db.sql') === 0) $has_db = true;
        if (substr($fn, -4) == '.zip')   $has_files = true;
      }

      $manifest = is_file($store.'/'.$e.'/manifest.json');
      $dt = DateTime::createFromFormat('Ymd-His', $e);
      $sets[$e] = array(
        'id'        => $e,
        'date'      => $dt ? $dt->format('d.m.Y H:i') : $e,
        'complete'  => $manifest,
        'has_db'    => $has_db,
        'has_files' => $has_files,
        'size'      => self::humanSize($total),
        'files'     => $files,
      );
    }
    krsort($sets);
    return array_values($sets);
  }

  static function filePath($id, $file)
  {
    if (!preg_match(self::FILE_RE, $file)) return null;
    $p = self::setDir($id).'/'.$file;
    return is_file($p) ? $p : null;
  }

  static function deleteSet($id)
  {
    $dir = self::setDir($id);
    $job = self::loadJob();
    if ($job && $job['id'] === $id) throw new Exception(self::t('pwgb_err_set_running'));
    if (!is_dir($dir)) throw new Exception(self::t('pwgb_err_not_found'));
    self::rrmdir($dir);
  }

  /* ------------------------------------------------------------------ */
  /* Helfer                                                              */
  /* ------------------------------------------------------------------ */

  static function rrmdir($dir)
  {
    if (!is_dir($dir)) return;
    foreach (scandir($dir) as $e)
    {
      if ($e === '.' || $e === '..') continue;
      $p = $dir.'/'.$e;
      if (is_dir($p) && !is_link($p)) self::rrmdir($p); else @unlink($p);
    }
    @rmdir($dir);
  }

  static function humanSize($b)
  {
    $b = (float) $b;
    $u = explode(',', self::t('pwgb_units'));
    $i = 0;
    while ($b >= 1024 && $i < 4) { $b /= 1024; $i++; }
    return number_format($b, $i ? 1 : 0, self::t('pwgb_dec_point'), '').' '.$u[$i];
  }
}
