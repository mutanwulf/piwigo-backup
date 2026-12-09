<?php
/*
Plugin Name: Piwigo Backup
Version: 1.0.1
Description: Backs up the database and albums from the administration - no console needed, in small steps, optionally as direct download. Suited for shared hosting.
Plugin URI: https://piwigo.org
Author: ms@comsertec
Has Settings: true
*/

defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

add_event_handler('init', 'pwgbackup_init');
add_event_handler('get_admin_plugin_menu_links', 'pwgbackup_admin_menu');
add_event_handler('ws_add_methods', 'pwgbackup_ws_add_methods');

/** Sprachdatei des Plugins laden (language/<code>/plugin.lang.php, Rueckfall: en_UK) */
function pwgbackup_init()
{
  load_language('plugin.lang', dirname(__FILE__).'/');
}

function pwgbackup_admin_menu($menu)
{
  $menu[] = array(
    'NAME' => l10n('pwgb_menu'),
    'URL'  => get_root_url().'admin.php?page=plugin-'.basename(dirname(__FILE__)),
  );
  return $menu;
}

function pwgbackup_ws_add_methods($arr)
{
  $service = &$arr[0];
  $opts = array('admin_only' => true, 'post_only' => true);

  $service->addMethod('pwg.backup.start', 'pwgbackup_ws_start',
    array('pwg_token' => array(), 'type' => array('default' => 'full'), 'direct' => array('default' => '0')),
    'Starts a backup (db, files or full), optionally in direct-download mode', null, $opts);
  $service->addMethod('pwg.backup.step', 'pwgbackup_ws_step',
    array('pwg_token' => array()),
    'Runs one work step of the running backup', null, $opts);
  $service->addMethod('pwg.backup.release', 'pwgbackup_ws_release',
    array('pwg_token' => array(), 'file' => array()),
    'Direct mode: delete a completely downloaded file from the server', null, $opts);
  $service->addMethod('pwg.backup.cancel', 'pwgbackup_ws_cancel',
    array('pwg_token' => array()),
    'Cancels the running backup', null, $opts);
  $service->addMethod('pwg.backup.delete', 'pwgbackup_ws_delete',
    array('pwg_token' => array(), 'id' => array()),
    'Deletes a backup set', null, $opts);
}

function pwgbackup_ws_guard($params)
{
  $token = isset($params['pwg_token']) ? (string) $params['pwg_token'] : '';
  if (!hash_equals(get_pwg_token(), $token))
  {
    return new PwgError(403, l10n('pwgb_err_token'));
  }
  require_once(dirname(__FILE__).'/include/backup.class.php');
  return null;
}

function pwgbackup_ws_start($params, &$service)
{
  if ($e = pwgbackup_ws_guard($params)) return $e;
  try { return PwgBackup::start($params['type'], !empty($params['direct']) && $params['direct'] !== '0'); }
  catch (Exception $ex) { return new PwgError(500, $ex->getMessage()); }
}

function pwgbackup_ws_step($params, &$service)
{
  if ($e = pwgbackup_ws_guard($params)) return $e;
  try { return PwgBackup::step(); }
  catch (Exception $ex) { return new PwgError(500, $ex->getMessage()); }
}

function pwgbackup_ws_cancel($params, &$service)
{
  if ($e = pwgbackup_ws_guard($params)) return $e;
  try { return PwgBackup::cancel(); }
  catch (Exception $ex) { return new PwgError(500, $ex->getMessage()); }
}

function pwgbackup_ws_delete($params, &$service)
{
  if ($e = pwgbackup_ws_guard($params)) return $e;
  try { PwgBackup::deleteSet($params['id']); return array('deleted' => true); }
  catch (Exception $ex) { return new PwgError(500, $ex->getMessage()); }
}

function pwgbackup_ws_release($params, &$service)
{
  if ($e = pwgbackup_ws_guard($params)) return $e;
  try { return PwgBackup::release($params['file']); }
  catch (Exception $ex) { return new PwgError(500, $ex->getMessage()); }
}
