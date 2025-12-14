<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Config\AppConfig;
use App\Repository\ProjectsRepository;
use App\Service\ProjectService;
use App\Service\SystemVhostManager;

// Vérifier et créer config.php si nécessaire
$configPath = __DIR__ . '/../config.php';
$configSamplePath = __DIR__ . '/../config-sample.php';

if (!file_exists($configPath)) {
    if (!file_exists($configSamplePath)) {
        die('<h1>Erreur de configuration</h1><p>Le fichier <code>config-sample.php</code> est introuvable. Veuillez restaurer ce fichier depuis le dépôt.</p>');
    }
    
    // Copier config-sample.php vers config.php
    if (!copy($configSamplePath, $configPath)) {
        die('<h1>Erreur de configuration</h1><p>Impossible de créer le fichier <code>config.php</code>. Vérifiez les permissions du dossier.</p>');
    }
}

$config = AppConfig::fromFile($configPath);
if (!defined('INSTALLATION_FLAG_FILE')) {
	define('INSTALLATION_FLAG_FILE', __DIR__ . '/../storage/.db_initialized');
}

if (!defined('PROJECT_EXPORT_PATH')) {
	define('PROJECT_EXPORT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'exports');
}

$repository = null;
$service = null;

$isSetupMode = defined('APP_SETUP_MODE') && APP_SETUP_MODE === true;
$isInstalled = $config->get('installation.is_installed', false);

// Rediriger vers welcome.php si l'installation n'est pas terminée
if (!$isSetupMode && !$isInstalled) {
    $currentScript = basename($_SERVER['PHP_SELF']);
    if ($currentScript !== 'welcome.php') {
        header('Location: welcome.php');
        exit;
    }
}

if (!$isSetupMode && $isInstalled) {
	$repository = new ProjectsRepository($config);
	$systemVhostManager = new SystemVhostManager($config);
	$service = new ProjectService($repository, $config, $systemVhostManager);
}
