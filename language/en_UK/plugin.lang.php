<?php
// Piwigo Backup - en_UK

$lang['pwgb_menu'] = 'Backup';
$lang['pwgb_dir_upload'] = 'upload/ - uploaded photos and videos';
$lang['pwgb_dir_galleries'] = 'galleries/ - folders added via "Synchronize"';
$lang['pwgb_dir_local'] = 'local/ - your own configuration (also contains the database credentials!)';
$lang['pwgb_dir_plugins'] = 'plugins/ - installed plugins';
$lang['pwgb_dir_themes'] = 'themes/ - installed themes';
$lang['pwgb_err_token'] = 'Invalid security token (reload the page).';
$lang['pwgb_err_mkdir'] = 'Backup directory cannot be created: %s';
$lang['pwgb_err_notwritable'] = 'Backup directory is not writable: %s';
$lang['pwgb_err_bad_id'] = 'Invalid backup ID.';
$lang['pwgb_err_job_json'] = 'Job state could not be saved (JSON error).';
$lang['pwgb_err_job_write'] = 'Job state could not be written (disk space?).';
$lang['pwgb_err_bad_type'] = 'Unknown backup type.';
$lang['pwgb_err_already_running'] = 'A backup is already running. Please resume or cancel it.';
$lang['pwgb_err_no_zip'] = 'PHP extension "zip" is missing - album backup is not possible.';
$lang['pwgb_err_no_dirs'] = 'No directories selected for backup (see settings).';
$lang['pwgb_err_mkdir_set'] = 'Backup set directory cannot be created.';
$lang['pwgb_err_busy_cancel'] = 'A work step is still running - please try cancelling again in a few seconds.';
$lang['pwgb_err_unknown_phase'] = 'Unknown phase: %s';
$lang['pwgb_err_db_write'] = 'Database backup cannot be written (disk space?).';
$lang['pwgb_err_list_write'] = 'File list cannot be written.';
$lang['pwgb_err_list_missing'] = 'File list is missing.';
$lang['pwgb_err_zip_open'] = 'ZIP file cannot be created: %s';
$lang['pwgb_err_zip_close'] = 'ZIP part %d could not be written (disk full?).';
$lang['pwgb_err_bad_file'] = 'Invalid file name.';
$lang['pwgb_err_busy_release'] = 'Server is busy - please try again.';
$lang['pwgb_err_not_ready'] = 'File is not marked for release.';
$lang['pwgb_err_not_found'] = 'Backup not found.';
$lang['pwgb_err_set_running'] = 'This backup is currently running.';
$lang['pwgb_err_install_zip'] = 'The PHP extension "zip" (ZipArchive) is missing. Database backup works, album backup does not.';
$lang['pwgb_err_store_invalid'] = 'The specified backup directory does not exist or is not writable.';
$lang['pwgb_settings_saved'] = 'Settings saved.';
$lang['pwgb_msg_cancelled'] = 'Cancelled.';
$lang['pwgb_msg_busy'] = 'Another work step is running - waiting ...';
$lang['pwgb_msg_nothing'] = 'Nothing to do.';
$lang['pwgb_msg_done'] = 'Backup completed.';
$lang['pwgb_msg_db'] = 'Backing up database ... table %d of %d';
$lang['pwgb_msg_db_named'] = 'Backing up database ... table %d of %d (%s)';
$lang['pwgb_msg_scan'] = 'Searching for files ... %d so far (%s)';
$lang['pwgb_msg_files'] = 'Packing files ... %d of %d (%s of %s)';
$lang['pwgb_msg_finish'] = 'Finishing ...';
$lang['pwgb_msg_error'] = 'Error: %s';
$lang['pwgb_log_started'] = 'Backup %s started (%s).';
$lang['pwgb_log_started_direct'] = 'Backup %s started (%s, direct download).';
$lang['pwgb_log_tables'] = '%d tables found.';
$lang['pwgb_log_db_done'] = 'Database backed up (%s).';
$lang['pwgb_log_unreadable'] = 'Not readable: %s';
$lang['pwgb_log_skip_utf8'] = 'Skipped (name is not UTF-8): %s';
$lang['pwgb_log_scan_done'] = '%d files found (%s).';
$lang['pwgb_log_skip_file'] = 'Skipped (unreadable/deleted): %s';
$lang['pwgb_log_error'] = 'ERROR: %s';
$lang['pwgb_log_finished'] = 'Backup completed.';
$lang['pwgb_log_finished_skipped'] = 'Backup completed (%d files skipped).';
$lang['pwgb_log_direct_done'] = 'Direct download completed, the server is empty again.';
$lang['pwgb_units'] = 'B,KB,MB,GB,TB';
$lang['pwgb_dec_point'] = '.';
$lang['pwgb_readme_head'] = 'Piwigo backup %s

RESTORE

';
$lang['pwgb_readme_db'] = '1) Database: import %s, e.g. with phpMyAdmin ("Import" tab; .gz is read directly).
   Existing Piwigo tables are dropped and recreated. Table prefix: %s
   If the file is too large for phpMyAdmin, the "BigDump" tool (staggered import) can help.

';
$lang['pwgb_readme_files'] = '2) Files: extract all files-XXXX.zip into the Piwigo root directory.
   Paths inside the ZIP are relative to it (e.g. upload/2024/05/01/...).
   Afterwards, if needed, run "Maintenance > Purge caches" in the Piwigo admin.
';
$lang['pwgb_title'] = 'Backup';
$lang['pwgb_start_legend'] = 'Start backup';
$lang['pwgb_direct_label'] = 'Download directly - keep nothing on the server';
$lang['pwgb_direct_note'] = '(for limited disk space: each file is saved in your browser right away and then deleted from the server; use small ZIP parts, e.g. 50 MB. The browser may ask once whether to allow multiple downloads.)';
$lang['pwgb_btn_db'] = 'Database only';
$lang['pwgb_btn_full'] = 'Database + albums';
$lang['pwgb_btn_files'] = 'Albums only';
$lang['pwgb_no_zip_warn'] = 'The PHP extension "zip" is not active on this server - album backup is not possible.';
$lang['pwgb_btn_resume'] = 'Resume';
$lang['pwgb_btn_cancel'] = 'Cancel';
$lang['pwgb_keep_open'] = 'Please keep this window open until the backup is finished. If interrupted, it can be resumed later.';
$lang['pwgb_sets_legend'] = 'Existing backups';
$lang['pwgb_no_sets'] = 'No backup available yet.';
$lang['pwgb_th_date'] = 'Date';
$lang['pwgb_th_content'] = 'Content';
$lang['pwgb_th_size'] = 'Size';
$lang['pwgb_th_files'] = 'Files (download)';
$lang['pwgb_incomplete'] = 'incomplete';
$lang['pwgb_content_db'] = 'Database';
$lang['pwgb_content_albums'] = 'Albums';
$lang['pwgb_btn_delete'] = 'Delete';
$lang['pwgb_storage'] = 'Storage location';
$lang['pwgb_free'] = 'Free space on the web space: %s.';
$lang['pwgb_unknown'] = 'unknown';
$lang['pwgb_same_host_note'] = 'Note: a backup on the same web space does not protect against a hosting failure - please download the files regularly.';
$lang['pwgb_settings_legend'] = 'Settings';
$lang['pwgb_dirs_question'] = 'Which directories should be included in the album backup?';
$lang['pwgb_more_options'] = 'More options';
$lang['pwgb_part_pre'] = 'Size of one ZIP part:';
$lang['pwgb_part_note'] = '(smaller = safer with tight time limits; currently max_execution_time = %s s)';
$lang['pwgb_keep_pre'] = 'Keep the last';
$lang['pwgb_keep_post'] = 'backups of each kind';
$lang['pwgb_keep_note'] = '(0 = never delete automatically)';
$lang['pwgb_skip_history'] = 'Do not back up visitor statistics (table "history")';
$lang['pwgb_skip_history_note'] = '(recommended - can be very large)';
$lang['pwgb_store_label'] = 'Custom backup directory (optional, absolute server path, ideally outside the web root):';
$lang['pwgb_store_placeholder'] = 'empty = default inside the _data folder';
$lang['pwgb_cron_head'] = 'Automation via cron service';
$lang['pwgb_auto_db_pre'] = 'Back up the database automatically every';
$lang['pwgb_auto_db_post'] = 'hours';
$lang['pwgb_auto_files_pre'] = 'Back up database + albums automatically every';
$lang['pwgb_auto_files_post'] = 'hours';
$lang['pwgb_off_note'] = '(0 = off)';
$lang['pwgb_cron_help'] = 'Piwigo has no built-in scheduler. Enter this URL in your host\'s cron section (or in a web cron service such as cron-job.org) and have it called every 5-15 minutes. It only starts a backup when one is due, and resumes a running backup.';
$lang['pwgb_new_key'] = 'Generate a new secret key for the URL';
$lang['pwgb_btn_save'] = 'Save settings';
$lang['pwgb_tech_gz'] = 'Technical: database gzip-compressed; albums as ZIP parts. Restore: see README.txt in each backup.';
$lang['pwgb_tech_nogz'] = 'Technical: database uncompressed (zlib missing); albums as ZIP parts. Restore: see README.txt in each backup.';
$lang['pwgb_js_bad_response'] = 'Invalid server response (possibly a timeout).';
$lang['pwgb_js_unknown_error'] = 'Unknown error';
$lang['pwgb_js_done_reload'] = 'Done - reloading the page ...';
$lang['pwgb_js_dl_http'] = 'Download failed (HTTP %s)';
$lang['pwgb_js_dl_incomplete'] = 'Download incomplete (%s of %s bytes)';
$lang['pwgb_js_retry'] = '%s - retrying ...';
$lang['pwgb_js_downloading'] = 'Downloading: %s (%s MB) ...';
$lang['pwgb_js_starting'] = 'Starting ...';
$lang['pwgb_js_error'] = 'Error: %s';
$lang['pwgb_js_error_resume'] = 'Error: %s ("Resume" tries again)';
$lang['pwgb_js_download_error_resume'] = 'Download error: %s ("Resume" tries again)';
$lang['pwgb_js_abort_many'] = 'Aborted after several errors: %s';
$lang['pwgb_js_confirm_cancel'] = 'Really cancel the backup? The part created so far will be deleted.';
$lang['pwgb_js_confirm_delete'] = 'Delete this backup permanently?';
$lang['pwgb_js_unfinished'] = 'A backup has not finished yet: %s';
$lang['pwgb_js_attempt'] = '(attempt %s)';
