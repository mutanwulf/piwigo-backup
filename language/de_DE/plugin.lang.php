<?php
// Piwigo Backup - de_DE

$lang['pwgb_menu'] = 'Backup';
$lang['pwgb_dir_upload'] = 'upload/ - hochgeladene Fotos und Videos';
$lang['pwgb_dir_galleries'] = 'galleries/ - per "Synchronisieren" eingebundene Ordner';
$lang['pwgb_dir_local'] = 'local/ - eigene Konfiguration (enthält u. a. die Datenbank-Zugangsdaten!)';
$lang['pwgb_dir_plugins'] = 'plugins/ - installierte Plugins';
$lang['pwgb_dir_themes'] = 'themes/ - installierte Themes';
$lang['pwgb_err_token'] = 'Ungültiges Sicherheits-Token (Seite neu laden).';
$lang['pwgb_err_mkdir'] = 'Backup-Verzeichnis kann nicht angelegt werden: %s';
$lang['pwgb_err_notwritable'] = 'Backup-Verzeichnis ist nicht beschreibbar: %s';
$lang['pwgb_err_bad_id'] = 'Ungültige Sicherungs-ID.';
$lang['pwgb_err_job_json'] = 'Job-Zustand konnte nicht gespeichert werden (JSON-Fehler).';
$lang['pwgb_err_job_write'] = 'Job-Zustand konnte nicht geschrieben werden (Speicherplatz?).';
$lang['pwgb_err_bad_type'] = 'Unbekannter Sicherungstyp.';
$lang['pwgb_err_already_running'] = 'Es läuft bereits eine Sicherung. Bitte fortsetzen oder abbrechen.';
$lang['pwgb_err_no_zip'] = 'PHP-Erweiterung "zip" fehlt - Album-Sicherung nicht möglich.';
$lang['pwgb_err_no_dirs'] = 'Keine Verzeichnisse zur Sicherung ausgewählt (siehe Einstellungen).';
$lang['pwgb_err_mkdir_set'] = 'Sicherungs-Verzeichnis kann nicht angelegt werden.';
$lang['pwgb_err_busy_cancel'] = 'Gerade läuft noch ein Arbeitsschritt - bitte in ein paar Sekunden erneut abbrechen.';
$lang['pwgb_err_unknown_phase'] = 'Unbekannte Phase: %s';
$lang['pwgb_err_db_write'] = 'Datenbank-Sicherung kann nicht geschrieben werden (Speicherplatz?).';
$lang['pwgb_err_list_write'] = 'Dateiliste kann nicht geschrieben werden.';
$lang['pwgb_err_list_missing'] = 'Dateiliste fehlt.';
$lang['pwgb_err_zip_open'] = 'ZIP-Datei kann nicht angelegt werden: %s';
$lang['pwgb_err_zip_close'] = 'ZIP-Teil %d konnte nicht geschrieben werden (Speicherplatz voll?).';
$lang['pwgb_err_bad_file'] = 'Ungültiger Dateiname.';
$lang['pwgb_err_busy_release'] = 'Server ist gerade beschäftigt - bitte erneut versuchen.';
$lang['pwgb_err_not_ready'] = 'Datei ist nicht zur Freigabe vorgemerkt.';
$lang['pwgb_err_not_found'] = 'Sicherung nicht gefunden.';
$lang['pwgb_err_set_running'] = 'Diese Sicherung läuft gerade.';
$lang['pwgb_err_install_zip'] = 'Die PHP-Erweiterung "zip" (ZipArchive) fehlt. Die Datenbanksicherung funktioniert, die Album-Sicherung nicht.';
$lang['pwgb_err_store_invalid'] = 'Das angegebene Backup-Verzeichnis existiert nicht oder ist nicht beschreibbar.';
$lang['pwgb_settings_saved'] = 'Einstellungen gespeichert.';
$lang['pwgb_msg_cancelled'] = 'Abgebrochen.';
$lang['pwgb_msg_busy'] = 'Ein anderer Arbeitsschritt läuft gerade - warte ...';
$lang['pwgb_msg_nothing'] = 'Nichts zu tun.';
$lang['pwgb_msg_done'] = 'Sicherung abgeschlossen.';
$lang['pwgb_msg_db'] = 'Datenbank wird gesichert ... Tabelle %d von %d';
$lang['pwgb_msg_db_named'] = 'Datenbank wird gesichert ... Tabelle %d von %d (%s)';
$lang['pwgb_msg_scan'] = 'Dateien werden gesucht ... %d bisher (%s)';
$lang['pwgb_msg_files'] = 'Dateien werden gepackt ... %d von %d (%s von %s)';
$lang['pwgb_msg_finish'] = 'Abschluss ...';
$lang['pwgb_msg_error'] = 'Fehler: %s';
$lang['pwgb_log_started'] = 'Sicherung %s gestartet (%s).';
$lang['pwgb_log_started_direct'] = 'Sicherung %s gestartet (%s, Direkt-Download).';
$lang['pwgb_log_tables'] = '%d Tabellen gefunden.';
$lang['pwgb_log_db_done'] = 'Datenbank gesichert (%s).';
$lang['pwgb_log_unreadable'] = 'Nicht lesbar: %s';
$lang['pwgb_log_skip_utf8'] = 'Übersprungen (kein UTF-8-Name): %s';
$lang['pwgb_log_scan_done'] = '%d Dateien gefunden (%s).';
$lang['pwgb_log_skip_file'] = 'Übersprungen (nicht lesbar/gelöscht): %s';
$lang['pwgb_log_error'] = 'FEHLER: %s';
$lang['pwgb_log_finished'] = 'Sicherung abgeschlossen.';
$lang['pwgb_log_finished_skipped'] = 'Sicherung abgeschlossen (%d Dateien übersprungen).';
$lang['pwgb_log_direct_done'] = 'Direkt-Download abgeschlossen, Server ist wieder leer.';
$lang['pwgb_units'] = 'B,KB,MB,GB,TB';
$lang['pwgb_dec_point'] = ',';
$lang['pwgb_readme_head'] = 'Piwigo-Backup %s

WIEDERHERSTELLUNG

';
$lang['pwgb_readme_db'] = '1) Datenbank: %s z. B. in phpMyAdmin importieren (Reiter "Importieren"; .gz wird direkt gelesen).
   Vorhandene Piwigo-Tabellen werden dabei gelöscht und neu angelegt. Tabellenpräfix: %s
   Ist die Datei für phpMyAdmin zu groß, hilft das Tool "BigDump" (staggered import).

';
$lang['pwgb_readme_files'] = '2) Dateien: alle files-XXXX.zip in das Piwigo-Hauptverzeichnis entpacken.
   Die Pfade im ZIP sind relativ dazu (z. B. upload/2024/05/01/...).
   Danach im Piwigo-Admin ggf. "Wartung > Caches leeren" ausführen.
';
$lang['pwgb_title'] = 'Backup';
$lang['pwgb_start_legend'] = 'Sicherung starten';
$lang['pwgb_direct_label'] = 'Direkt herunterladen - nichts auf dem Server behalten';
$lang['pwgb_direct_note'] = '(für knappen Speicherplatz: jede Datei wird sofort in deinem Browser gespeichert und danach vom Server gelöscht; nutze dafür kleine ZIP-Teile, z. B. 50 MB. Der Browser fragt evtl. einmalig, ob mehrere Downloads erlaubt sind.)';
$lang['pwgb_btn_db'] = 'Nur Datenbank';
$lang['pwgb_btn_full'] = 'Datenbank + Alben';
$lang['pwgb_btn_files'] = 'Nur Alben';
$lang['pwgb_no_zip_warn'] = 'Die PHP-Erweiterung "zip" ist auf diesem Server nicht aktiv - Album-Sicherung nicht möglich.';
$lang['pwgb_btn_resume'] = 'Fortsetzen';
$lang['pwgb_btn_cancel'] = 'Abbrechen';
$lang['pwgb_keep_open'] = 'Dieses Fenster bitte offen lassen, bis die Sicherung fertig ist. Bei Unterbrechung kann sie später fortgesetzt werden.';
$lang['pwgb_sets_legend'] = 'Vorhandene Sicherungen';
$lang['pwgb_no_sets'] = 'Noch keine Sicherung vorhanden.';
$lang['pwgb_th_date'] = 'Datum';
$lang['pwgb_th_content'] = 'Inhalt';
$lang['pwgb_th_size'] = 'Größe';
$lang['pwgb_th_files'] = 'Dateien (Download)';
$lang['pwgb_incomplete'] = 'unvollständig';
$lang['pwgb_content_db'] = 'Datenbank';
$lang['pwgb_content_albums'] = 'Alben';
$lang['pwgb_btn_delete'] = 'Löschen';
$lang['pwgb_storage'] = 'Speicherort';
$lang['pwgb_free'] = 'Freier Speicherplatz auf dem Webspace: %s.';
$lang['pwgb_unknown'] = 'unbekannt';
$lang['pwgb_same_host_note'] = 'Hinweis: Eine Sicherung auf demselben Webspace schützt nicht vor Hoster-Ausfall - Dateien bitte regelmäßig herunterladen.';
$lang['pwgb_settings_legend'] = 'Einstellungen';
$lang['pwgb_dirs_question'] = 'Welche Verzeichnisse sollen in die Album-Sicherung?';
$lang['pwgb_more_options'] = 'Weitere Optionen';
$lang['pwgb_part_pre'] = 'Größe eines ZIP-Teils:';
$lang['pwgb_part_note'] = '(kleiner = sicherer bei knappen Zeitlimits; aktuell max_execution_time = %s s)';
$lang['pwgb_keep_pre'] = 'Aufbewahren: die letzten';
$lang['pwgb_keep_post'] = 'Sicherungen je Art';
$lang['pwgb_keep_note'] = '(0 = nie automatisch löschen)';
$lang['pwgb_skip_history'] = 'Besucher-Statistik (Tabelle "history") nicht mitsichern';
$lang['pwgb_skip_history_note'] = '(empfohlen - kann sehr groß sein)';
$lang['pwgb_store_label'] = 'Eigenes Backup-Verzeichnis (optional, absoluter Serverpfad, am besten außerhalb des Webroots):';
$lang['pwgb_store_placeholder'] = 'leer = Standard im _data-Ordner';
$lang['pwgb_cron_head'] = 'Automatik per Cron-Dienst';
$lang['pwgb_auto_db_pre'] = 'Datenbank automatisch sichern alle';
$lang['pwgb_auto_db_post'] = 'Stunden';
$lang['pwgb_auto_files_pre'] = 'Datenbank + Alben automatisch sichern alle';
$lang['pwgb_auto_files_post'] = 'Stunden';
$lang['pwgb_off_note'] = '(0 = aus)';
$lang['pwgb_cron_help'] = 'Piwigo hat keinen eigenen Zeitplaner. Trage diese URL im Cron-Bereich deines Hosters ein (oder bei einem Web-Cron-Dienst, z. B. cron-job.org) und lass sie alle 5-15 Minuten aufrufen. Sie startet nur dann eine Sicherung, wenn eine fällig ist, und setzt eine laufende Sicherung fort.';
$lang['pwgb_new_key'] = 'Neuen geheimen Schlüssel für die URL erzeugen';
$lang['pwgb_btn_save'] = 'Einstellungen speichern';
$lang['pwgb_tech_gz'] = 'Technik: Datenbank gzip-komprimiert; Alben als ZIP-Teile. Wiederherstellung: siehe README.txt in jeder Sicherung.';
$lang['pwgb_tech_nogz'] = 'Technik: Datenbank unkomprimiert (zlib fehlt); Alben als ZIP-Teile. Wiederherstellung: siehe README.txt in jeder Sicherung.';
$lang['pwgb_js_bad_response'] = 'Ungültige Serverantwort (evtl. Zeitüberschreitung).';
$lang['pwgb_js_unknown_error'] = 'Unbekannter Fehler';
$lang['pwgb_js_done_reload'] = 'Fertig - Seite wird aktualisiert ...';
$lang['pwgb_js_dl_http'] = 'Download fehlgeschlagen (HTTP %s)';
$lang['pwgb_js_dl_incomplete'] = 'Download unvollständig (%s von %s Bytes)';
$lang['pwgb_js_retry'] = '%s - neuer Versuch ...';
$lang['pwgb_js_downloading'] = 'Lade herunter: %s (%s MB) ...';
$lang['pwgb_js_starting'] = 'Starte ...';
$lang['pwgb_js_error'] = 'Fehler: %s';
$lang['pwgb_js_error_resume'] = 'Fehler: %s (Fortsetzen versucht es erneut)';
$lang['pwgb_js_download_error_resume'] = 'Download-Fehler: %s (Fortsetzen versucht es erneut)';
$lang['pwgb_js_abort_many'] = 'Abbruch nach mehreren Fehlern: %s';
$lang['pwgb_js_confirm_cancel'] = 'Sicherung wirklich abbrechen? Der bisherige Teil wird gelöscht.';
$lang['pwgb_js_confirm_delete'] = 'Diese Sicherung endgültig löschen?';
$lang['pwgb_js_unfinished'] = 'Eine Sicherung ist noch nicht abgeschlossen: %s';
$lang['pwgb_js_attempt'] = '(Versuch %s)';
