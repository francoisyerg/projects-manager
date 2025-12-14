<?php

/**
 * Configuration Sample - Projects Manager
 * 
 * Copiez ce fichier en config.php et ajustez les valeurs selon votre environnement.
 * Le fichier config.php ne sera pas versionné (voir .gitignore).
 */

return [
    // Chemins des fichiers système
    'vhosts_file' => 'C:/wamp64/bin/apache/apache2.4.62.1/conf/extra/httpd-vhosts.conf',
    'projects_file' => 'C:/Users/VotreNom/Projets/projects.json',
    'hosts_file' => 'C:/Windows/System32/drivers/etc/hosts',
    'base_projects_path' => 'C:/Users/VotreNom/Projets',
    'project_details_filename' => 'project-details.json',
    
    // Configuration de la base de données
    'database' => [
        'host' => 'localhost',
        'port' => '3306',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
        'schema' => 'projects_manager',
        'auto_create_databases' => true,
    ],
    
    // Outils MySQL (ajustez les versions selon votre installation WAMP)
    'mysql_tools' => [
        'mysql' => 'C:/wamp64/bin/mysql/mysql9.1.0/bin/mysql.exe',
        'mysqldump' => 'C:/wamp64/bin/mysql/mysql9.1.0/bin/mysqldump.exe',
    ],
    
    // Statut de l'installation (sera mis à jour automatiquement)
    'installation' => [
        'is_installed' => false,
    ],
    
    // URLs et services
    'phpmyadmin_url' => '/phpmyadmin/',
    
    // Éditeur de texte enrichi
    'editor_type' => 'tinymce', // 'tinymce' ou 'textarea'
    'editor_placeholder' => 'Ajoutez vos notes de projet ici...',
    'tinymce_api_key' => 'your-tinymce-api-key-here', // Obtenez une clé gratuite sur https://www.tiny.cloud/
    'tinymce_cdn_url' => 'https://cdn.tiny.cloud/1/',
    
    // Versions PHP disponibles (ajustez selon vos installations WAMP)
    'php_versions' => [
        '8.3' => '983',
        '8.2' => '982',
        '8.1' => '981',
        '8.0' => '980',
        '7.4' => '974',
        '7.3' => '973',
        '7.2' => '972',
        '7.1' => '971',
        '7.0' => '970',
    ],
    'default_php_version' => '8.3',
    
    // Configuration des Virtual Hosts
    'vhost_settings' => [
        'listen_address' => '*:80',
        'directory_permissions' => [
            'AllowOverride' => 'All',
            'Require' => 'local',
        ],
        'auto_create_folders' => true,
        'create_index_file' => true,
    ],
    
    // Apparence de l'application
    'app_title' => 'Gestionnaire de Projets - WAMP',
    'app_icon' => '🖥️',
    'footer_message' => 'Keep working hard to get success!',
    'date_format' => 'd/m/Y H:i',
    'language' => 'fr',
    'timezone' => 'Europe/Paris',
    
    // Statuts des tâches
    'tasks' => [
        'later' => [
            'label' => 'Plus tard',
            'color' => '#6c757d',
        ],
        'todo' => [
            'label' => 'A faire',
            'color' => '#ffc107',
        ],
        'pending' => [
            'label' => 'En attente',
            'color' => '#ffc107',
        ],
        'in_progress' => [
            'label' => 'En cours',
            'color' => '#007bff',
        ],
        'waiting_for_deployment' => [
            'label' => 'Attente de déploiement',
            'color' => '#ff9800',
        ],
        'on_hold' => [
            'label' => 'En pause',
            'color' => '#6c757d',
        ],
        'done' => [
            'label' => 'Terminé',
            'color' => '#28a745',
        ],
    ],
    
    // Priorités des tâches
    'task_priorities' => [
        'critical' => [
            'label' => 'Critique',
            'color' => '#dc3545',
        ],
        'high' => [
            'label' => 'Haute',
            'color' => '#fd7e14',
        ],
        'medium' => [
            'label' => 'Moyenne',
            'color' => '#ffc107',
        ],
        'low' => [
            'label' => 'Faible',
            'color' => '#17a2b8',
        ],
        'none' => [
            'label' => 'Sans priorité',
            'color' => '#adb5bd',
        ],
    ],
    
    // Valeurs par défaut
    'default_task_status' => 'later',
    'default_task_priority' => 'none',
    
    // Permissions des fichiers et dossiers
    'directory_permissions' => 0755,
    'file_permissions' => 0644,
    
    // Debug et logs
    'debug_mode' => false,
    'enable_logging' => false,
    'log_file' => __DIR__ . '/logs/projects_manager.log',
    
    // Sauvegardes
    'enable_backups' => true,
    'backup_directory' => __DIR__ . '/backups',
    'max_backups' => 10,
    
    // Extensions de fichiers autorisées
    'allowed_extensions' => [
        'php',
        'html',
        'css',
        'js',
        'txt',
        'md',
    ],
    
    // Limites
    'max_project_name_length' => 50,
    'max_description_length' => 255,
    'project_name_pattern' => '/^[a-zA-Z0-9_-]+$/',
];
