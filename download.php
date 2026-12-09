<?php
// Geschuetzter Download einer Sicherungsdatei (nur Administratoren).
define('PHPWG_ROOT_PATH', '../../');
include_once(PHPWG_ROOT_PATH.'include/common.inc.php');
check_status(ACCESS_ADMINISTRATOR);
include_once(dirname(__FILE__).'/include/backup.class.php');

$token = isset($_GET['pwg_token']) ? (string) $_GET['pwg_token'] : '';
if (!hash_equals(get_pwg_token(), $token))
{
  header('HTTP/1.1 403 Forbidden');
  die(l10n('pwgb_err_token'));
}

$id   = isset($_GET['id'])   ? (string) $_GET['id']   : '';
$file = isset($_GET['file']) ? (string) $_GET['file'] : '';

try { $path = PwgBackup::filePath($id, $file); }
catch (Exception $e) { $path = null; }

if (!$path)
{
  header('HTTP/1.1 404 Not Found');
  die(l10n('pwgb_err_not_found'));
}

$types = array('zip' => 'application/zip', 'gz' => 'application/gzip', 'sql' => 'text/plain', 'txt' => 'text/plain');
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

session_write_close();
@set_time_limit(0);
while (ob_get_level()) ob_end_clean();

header('Content-Type: '.(isset($types[$ext]) ? $types[$ext] : 'application/octet-stream'));
header('Content-Disposition: attachment; filename="piwigo-'.$id.'_'.$file.'"');
header('Content-Length: '.filesize($path));
header('Cache-Control: private, no-store');

$h = fopen($path, 'rb');
while (!feof($h))
{
  echo fread($h, 1048576);
  flush();
}
fclose($h);
exit;
