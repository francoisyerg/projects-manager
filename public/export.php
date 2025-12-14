<?php

require __DIR__ . '/bootstrap.php';

// Augmenter les limites pour les gros fichiers
ini_set('memory_limit', '512M');
set_time_limit(300);

$file = $_GET['file'] ?? '';
if (trim($file) === '') {
    http_response_code(400);
    exit;
}

$exportsDir = defined('PROJECT_EXPORT_PATH')
    ? PROJECT_EXPORT_PATH
    : dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'exports';

$exportDirReal = realpath($exportsDir);
if ($exportDirReal === false) {
    http_response_code(404);
    exit;
}

$requested = realpath($exportDirReal . DIRECTORY_SEPARATOR . basename($file));
if ($requested === false || str_starts_with($requested, $exportDirReal) === false || !file_exists($requested)) {
    http_response_code(404);
    exit;
}

// Nettoyer le buffer de sortie
if (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: application/zip');
header('Content-Length: ' . filesize($requested));
header('Content-Disposition: attachment; filename="' . basename($requested) . '"');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: public');

// Utiliser un stream pour les gros fichiers au lieu de readfile()
$handle = fopen($requested, 'rb');
if ($handle === false) {
    http_response_code(500);
    exit;
}

while (!feof($handle)) {
    echo fread($handle, 8192);
    flush();
}

fclose($handle);
exit;
