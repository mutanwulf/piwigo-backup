<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

global $template, $page, $lang;
include_once(dirname(__FILE__).'/include/backup.class.php');

$plugin_dir = basename(dirname(__FILE__));
$token = get_pwg_token();

/* ---------- Einstellungen speichern ---------- */
if (isset($_POST['pwgb_save']))
{
  if (!isset($_POST['pwg_token']) || !hash_equals($token, (string) $_POST['pwg_token']))
  {
    $page['errors'][] = l10n('pwgb_err_token');
  }
  else
  {
    $dirs = array();
    if (isset($_POST['dirs']) && is_array($_POST['dirs']))
    {
      foreach ($_POST['dirs'] as $k)
      {
        if (isset(PwgBackup::$dir_labels[$k])) $dirs[] = $k;
      }
    }
    $store = isset($_POST['store_dir']) ? trim($_POST['store_dir']) : '';
    $ok = true;
    if ($store !== '')
    {
      $s = rtrim(str_replace('\\', '/', $store), '/');
      if ((!is_dir($s) && !@mkdir($s, 0755, true)) || !is_writable($s))
      {
        $page['errors'][] = l10n('pwgb_err_store_invalid');
        $ok = false;
      }
    }

    if ($ok)
    {
      $changes = array(
        'dirs'             => $dirs,
        'part_mb'          => max(10, min(500, (int) $_POST['part_mb'])),
        'keep'             => max(0, min(100, (int) $_POST['keep'])),
        'skip_history'     => !empty($_POST['skip_history']),
        'auto_db_hours'    => max(0, min(8760, (int) $_POST['auto_db_hours'])),
        'auto_files_hours' => max(0, min(8760, (int) $_POST['auto_files_hours'])),
        'store_dir'        => $store,
      );
      if (!empty($_POST['new_cron_key'])) $changes['cron_key'] = bin2hex(random_bytes(16));
      PwgBackup::updateConfig($changes);
      $page['infos'][] = l10n('pwgb_settings_saved');
    }
  }
}

/* ---------- Anzeige ---------- */
$cfg = PwgBackup::config();
$error = null;
$sets = array();
$status = array('phase' => 'idle', 'percent' => 0, 'message' => '', 'log' => array());
$store = '';

try
{
  $store = PwgBackup::storeDir();
  $status = PwgBackup::status();
  $sets = PwgBackup::listSets();
}
catch (Exception $e)
{
  $error = $e->getMessage();
}

$dl = get_root_url().'plugins/'.$plugin_dir.'/download.php';
foreach ($sets as &$set)
{
  foreach ($set['files'] as &$f)
  {
    $f['url'] = htmlspecialchars($dl.'?id='.$set['id'].'&file='.$f['name'].'&pwg_token='.$token);
  }
  unset($f);
}
unset($set);

$dirs = array();
foreach (PwgBackup::$dir_labels as $k => $label)
{
  $dirs[] = array('key' => $k, 'label' => l10n($label), 'checked' => in_array($k, $cfg['dirs']));
}

$free = @disk_free_space($store !== '' ? $store : PHPWG_ROOT_PATH);

// Alle Plugin-Texte (pwgb_*) fuer Template und JavaScript bereitstellen
$L = array();
foreach ($lang as $k => $v)
{
  if (strpos($k, 'pwgb_') === 0) $L[$k] = $v;
}
$L['pwgb_free'] = sprintf($L['pwgb_free'], $free !== false ? PwgBackup::humanSize($free) : $L['pwgb_unknown']);
$L['pwgb_part_note'] = sprintf($L['pwgb_part_note'], (int) ini_get('max_execution_time'));
$js = array();
foreach ($L as $k => $v)
{
  if (strpos($k, 'pwgb_js_') === 0) $js[$k] = $v;
}
$json_flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$template->assign(array(
  'PWGB_WS'        => get_root_url().'ws.php?format=json',
  'PWGB_DL'        => $dl,
  'PWGB_TOKEN'     => $token,
  'PWGB_INIT'      => json_encode($status, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
  'PWGB_ERROR'     => $error,
  'PWGB_SETS'      => $sets,
  'PWGB_DIRS'      => $dirs,
  'PWGB_CFG'       => $cfg,
  'PWGB_STORE'     => $store,
  'L'              => $L,
  'PWGB_I18N'      => json_encode($js, $json_flags),
  'PWGB_HAS_ZIP'   => class_exists('ZipArchive'),
  'PWGB_HAS_GZ'    => function_exists('gzopen'),
  'PWGB_CRON_URL'  => get_absolute_root_url().'plugins/'.$plugin_dir.'/cron.php?key='.$cfg['cron_key'],
));

$template->set_filename('plugin_admin_content', dirname(__FILE__).'/template/admin.tpl');
$template->assign_var_from_handle('ADMIN_CONTENT', 'plugin_admin_content');
