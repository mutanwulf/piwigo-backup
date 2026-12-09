<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

class piwigo_backup_maintain extends PluginMaintain
{
  function install($plugin_version, &$errors = array())
  {
    load_language('plugin.lang', dirname(__FILE__).'/');
    if (!class_exists('ZipArchive'))
    {
      $errors[] = l10n('pwgb_err_install_zip');
    }
    // Konfiguration (inkl. Zufalls-Schluessel) wird beim ersten Aufruf angelegt.
  }

  function update($old_version, $new_version, &$errors = array())
  {
  }

  function uninstall()
  {
    conf_delete_param('piwigo_backup');
    // Bereits erstellte Sicherungen werden bewusst NICHT geloescht.
  }
}
