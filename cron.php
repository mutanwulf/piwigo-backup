<?php
// Aufruf per Cron-Dienst:  .../plugins/piwigo_backup/cron.php?key=GEHEIMER_SCHLUESSEL
// Optional: &type=db|files|full erzwingt eine Sicherung (sonst nur wenn faellig).
define('PHPWG_ROOT_PATH', '../../');
include_once(PHPWG_ROOT_PATH.'include/common.inc.php');
include_once(dirname(__FILE__).'/include/backup.class.php');

header('Content-Type: text/plain; charset=utf-8');

$cfg = PwgBackup::config();
$key = isset($_GET['key']) ? (string) $_GET['key'] : '';
if ($key === '' || !hash_equals($cfg['cron_key'], $key))
{
  header('HTTP/1.1 403 Forbidden');
  die('Forbidden');
}

try
{
  $force = isset($_GET['type']) ? (string) $_GET['type'] : '';
  $s = PwgBackup::cron($force);
  echo 'phase='.$s['phase']."\n";
  echo 'percent='.(isset($s['percent']) ? $s['percent'] : 0)."\n";
  echo 'message='.(isset($s['message']) ? $s['message'] : '')."\n";
  if (!empty($s['error'])) echo 'error='.$s['error']."\n";
}
catch (Exception $e)
{
  header('HTTP/1.1 500 Internal Server Error');
  echo 'error='.$e->getMessage()."\n";
}
