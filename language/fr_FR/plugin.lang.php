<?php
// Piwigo Backup - fr_FR

$lang['pwgb_menu'] = 'Sauvegarde';
$lang['pwgb_dir_upload'] = 'upload/ - photos et vidéos envoyées';
$lang['pwgb_dir_galleries'] = 'galleries/ - dossiers intégrés par « Synchroniser »';
$lang['pwgb_dir_local'] = 'local/ - configuration personnelle (contient notamment les identifiants de la base de données !)';
$lang['pwgb_dir_plugins'] = 'plugins/ - extensions installées';
$lang['pwgb_dir_themes'] = 'themes/ - thèmes installés';
$lang['pwgb_err_token'] = 'Jeton de sécurité invalide (rechargez la page).';
$lang['pwgb_err_mkdir'] = 'Le dossier de sauvegarde ne peut pas être créé : %s';
$lang['pwgb_err_notwritable'] = 'Le dossier de sauvegarde n\'est pas accessible en écriture : %s';
$lang['pwgb_err_bad_id'] = 'Identifiant de sauvegarde invalide.';
$lang['pwgb_err_job_json'] = 'L\'état de la tâche n\'a pas pu être enregistré (erreur JSON).';
$lang['pwgb_err_job_write'] = 'L\'état de la tâche n\'a pas pu être écrit (espace disque ?).';
$lang['pwgb_err_bad_type'] = 'Type de sauvegarde inconnu.';
$lang['pwgb_err_already_running'] = 'Une sauvegarde est déjà en cours. Veuillez la reprendre ou l\'annuler.';
$lang['pwgb_err_no_zip'] = 'L\'extension PHP « zip » est absente - la sauvegarde des albums est impossible.';
$lang['pwgb_err_no_dirs'] = 'Aucun dossier sélectionné pour la sauvegarde (voir les réglages).';
$lang['pwgb_err_mkdir_set'] = 'Le dossier de la sauvegarde ne peut pas être créé.';
$lang['pwgb_err_busy_cancel'] = 'Une étape est encore en cours - veuillez réessayer d\'annuler dans quelques secondes.';
$lang['pwgb_err_unknown_phase'] = 'Phase inconnue : %s';
$lang['pwgb_err_db_write'] = 'La sauvegarde de la base de données ne peut pas être écrite (espace disque ?).';
$lang['pwgb_err_list_write'] = 'La liste des fichiers ne peut pas être écrite.';
$lang['pwgb_err_list_missing'] = 'La liste des fichiers est introuvable.';
$lang['pwgb_err_zip_open'] = 'Le fichier ZIP ne peut pas être créé : %s';
$lang['pwgb_err_zip_close'] = 'La partie ZIP %d n\'a pas pu être écrite (disque plein ?).';
$lang['pwgb_err_bad_file'] = 'Nom de fichier invalide.';
$lang['pwgb_err_busy_release'] = 'Le serveur est occupé - veuillez réessayer.';
$lang['pwgb_err_not_ready'] = 'Ce fichier n\'est pas prévu pour la libération.';
$lang['pwgb_err_not_found'] = 'Sauvegarde introuvable.';
$lang['pwgb_err_set_running'] = 'Cette sauvegarde est en cours.';
$lang['pwgb_err_install_zip'] = 'L\'extension PHP « zip » (ZipArchive) est absente. La sauvegarde de la base fonctionne, pas celle des albums.';
$lang['pwgb_err_store_invalid'] = 'Le dossier de sauvegarde indiqué n\'existe pas ou n\'est pas accessible en écriture.';
$lang['pwgb_settings_saved'] = 'Réglages enregistrés.';
$lang['pwgb_msg_cancelled'] = 'Annulé.';
$lang['pwgb_msg_busy'] = 'Une autre étape est en cours - patience ...';
$lang['pwgb_msg_nothing'] = 'Rien à faire.';
$lang['pwgb_msg_done'] = 'Sauvegarde terminée.';
$lang['pwgb_msg_db'] = 'Sauvegarde de la base de données ... table %d sur %d';
$lang['pwgb_msg_db_named'] = 'Sauvegarde de la base de données ... table %d sur %d (%s)';
$lang['pwgb_msg_scan'] = 'Recherche des fichiers ... %d jusqu\'ici (%s)';
$lang['pwgb_msg_files'] = 'Compression des fichiers ... %d sur %d (%s sur %s)';
$lang['pwgb_msg_finish'] = 'Finalisation ...';
$lang['pwgb_msg_error'] = 'Erreur : %s';
$lang['pwgb_log_started'] = 'Sauvegarde %s démarrée (%s).';
$lang['pwgb_log_started_direct'] = 'Sauvegarde %s démarrée (%s, téléchargement direct).';
$lang['pwgb_log_tables'] = '%d tables trouvées.';
$lang['pwgb_log_db_done'] = 'Base de données sauvegardée (%s).';
$lang['pwgb_log_unreadable'] = 'Illisible : %s';
$lang['pwgb_log_skip_utf8'] = 'Ignoré (nom non UTF-8) : %s';
$lang['pwgb_log_scan_done'] = '%d fichiers trouvés (%s).';
$lang['pwgb_log_skip_file'] = 'Ignoré (illisible/supprimé) : %s';
$lang['pwgb_log_error'] = 'ERREUR : %s';
$lang['pwgb_log_finished'] = 'Sauvegarde terminée.';
$lang['pwgb_log_finished_skipped'] = 'Sauvegarde terminée (%d fichiers ignorés).';
$lang['pwgb_log_direct_done'] = 'Téléchargement direct terminé, le serveur est de nouveau vide.';
$lang['pwgb_units'] = 'o,Ko,Mo,Go,To';
$lang['pwgb_dec_point'] = ',';
$lang['pwgb_readme_head'] = 'Sauvegarde Piwigo %s

RESTAURATION

';
$lang['pwgb_readme_db'] = '1) Base de données : importez %s, par ex. avec phpMyAdmin (onglet « Importer » ; le .gz est lu directement).
   Les tables Piwigo existantes sont supprimées puis recréées. Préfixe des tables : %s
   Si le fichier est trop volumineux pour phpMyAdmin, l\'outil « BigDump » (import par étapes) peut aider.

';
$lang['pwgb_readme_files'] = '2) Fichiers : décompressez tous les files-XXXX.zip dans le répertoire principal de Piwigo.
   Les chemins dans le ZIP sont relatifs à celui-ci (par ex. upload/2024/05/01/...).
   Ensuite, au besoin, exécutez « Maintenance > Vider les caches » dans l\'administration de Piwigo.
';
$lang['pwgb_title'] = 'Sauvegarde';
$lang['pwgb_start_legend'] = 'Lancer une sauvegarde';
$lang['pwgb_direct_label'] = 'Téléchargement direct - ne rien conserver sur le serveur';
$lang['pwgb_direct_note'] = '(pour un espace disque limité : chaque fichier est enregistré aussitôt dans votre navigateur puis supprimé du serveur ; utilisez de petites parties ZIP, par ex. 50 Mo. Le navigateur peut demander une fois s\'il autorise plusieurs téléchargements.)';
$lang['pwgb_btn_db'] = 'Base de données seule';
$lang['pwgb_btn_full'] = 'Base de données + albums';
$lang['pwgb_btn_files'] = 'Albums seuls';
$lang['pwgb_no_zip_warn'] = 'L\'extension PHP « zip » n\'est pas active sur ce serveur - la sauvegarde des albums est impossible.';
$lang['pwgb_btn_resume'] = 'Reprendre';
$lang['pwgb_btn_cancel'] = 'Annuler';
$lang['pwgb_keep_open'] = 'Laissez cette fenêtre ouverte jusqu\'à la fin de la sauvegarde. En cas d\'interruption, elle pourra être reprise plus tard.';
$lang['pwgb_sets_legend'] = 'Sauvegardes existantes';
$lang['pwgb_no_sets'] = 'Aucune sauvegarde pour le moment.';
$lang['pwgb_th_date'] = 'Date';
$lang['pwgb_th_content'] = 'Contenu';
$lang['pwgb_th_size'] = 'Taille';
$lang['pwgb_th_files'] = 'Fichiers (téléchargement)';
$lang['pwgb_incomplete'] = 'incomplète';
$lang['pwgb_content_db'] = 'Base de données';
$lang['pwgb_content_albums'] = 'Albums';
$lang['pwgb_btn_delete'] = 'Supprimer';
$lang['pwgb_storage'] = 'Emplacement';
$lang['pwgb_free'] = 'Espace libre sur l\'hébergement : %s.';
$lang['pwgb_unknown'] = 'inconnu';
$lang['pwgb_same_host_note'] = 'Remarque : une sauvegarde sur le même hébergement ne protège pas d\'une panne de l\'hébergeur - téléchargez régulièrement les fichiers.';
$lang['pwgb_settings_legend'] = 'Réglages';
$lang['pwgb_dirs_question'] = 'Quels dossiers inclure dans la sauvegarde des albums ?';
$lang['pwgb_more_options'] = 'Autres options';
$lang['pwgb_part_pre'] = 'Taille d\'une partie ZIP :';
$lang['pwgb_part_note'] = '(plus petit = plus sûr avec des limites de temps serrées ; actuellement max_execution_time = %s s)';
$lang['pwgb_keep_pre'] = 'Conserver : les';
$lang['pwgb_keep_post'] = 'dernières sauvegardes de chaque type';
$lang['pwgb_keep_note'] = '(0 = ne jamais supprimer automatiquement)';
$lang['pwgb_skip_history'] = 'Ne pas sauvegarder les statistiques de visites (table « history »)';
$lang['pwgb_skip_history_note'] = '(recommandé - peut être très volumineuse)';
$lang['pwgb_store_label'] = 'Dossier de sauvegarde personnalisé (facultatif, chemin absolu du serveur, de préférence hors de la racine web) :';
$lang['pwgb_store_placeholder'] = 'vide = par défaut dans le dossier _data';
$lang['pwgb_cron_head'] = 'Automatisation par tâche cron';
$lang['pwgb_auto_db_pre'] = 'Sauvegarder automatiquement la base de données toutes les';
$lang['pwgb_auto_db_post'] = 'heures';
$lang['pwgb_auto_files_pre'] = 'Sauvegarder automatiquement base de données + albums toutes les';
$lang['pwgb_auto_files_post'] = 'heures';
$lang['pwgb_off_note'] = '(0 = désactivé)';
$lang['pwgb_cron_help'] = 'Piwigo n\'a pas de planificateur intégré. Saisissez cette URL dans l\'espace cron de votre hébergeur (ou dans un service de cron web, par ex. cron-job.org) et faites-la appeler toutes les 5 à 15 minutes. Elle ne lance une sauvegarde que si une est due, et reprend une sauvegarde en cours.';
$lang['pwgb_new_key'] = 'Générer une nouvelle clé secrète pour l\'URL';
$lang['pwgb_btn_save'] = 'Enregistrer les réglages';
$lang['pwgb_tech_gz'] = 'Technique : base de données compressée en gzip ; albums en parties ZIP. Restauration : voir README.txt dans chaque sauvegarde.';
$lang['pwgb_tech_nogz'] = 'Technique : base de données non compressée (zlib absent) ; albums en parties ZIP. Restauration : voir README.txt dans chaque sauvegarde.';
$lang['pwgb_js_bad_response'] = 'Réponse du serveur invalide (délai dépassé ?).';
$lang['pwgb_js_unknown_error'] = 'Erreur inconnue';
$lang['pwgb_js_done_reload'] = 'Terminé - actualisation de la page ...';
$lang['pwgb_js_dl_http'] = 'Échec du téléchargement (HTTP %s)';
$lang['pwgb_js_dl_incomplete'] = 'Téléchargement incomplet (%s sur %s octets)';
$lang['pwgb_js_retry'] = '%s - nouvelle tentative ...';
$lang['pwgb_js_downloading'] = 'Téléchargement : %s (%s Mo) ...';
$lang['pwgb_js_starting'] = 'Démarrage ...';
$lang['pwgb_js_error'] = 'Erreur : %s';
$lang['pwgb_js_error_resume'] = 'Erreur : %s (« Reprendre » réessaie)';
$lang['pwgb_js_download_error_resume'] = 'Erreur de téléchargement : %s (« Reprendre » réessaie)';
$lang['pwgb_js_abort_many'] = 'Abandon après plusieurs erreurs : %s';
$lang['pwgb_js_confirm_cancel'] = 'Vraiment annuler la sauvegarde ? La partie déjà créée sera supprimée.';
$lang['pwgb_js_confirm_delete'] = 'Supprimer définitivement cette sauvegarde ?';
$lang['pwgb_js_unfinished'] = 'Une sauvegarde n\'est pas terminée : %s';
$lang['pwgb_js_attempt'] = '(tentative %s)';
