<?php
declare(strict_types=1);

$dir = $_GET['dir'] ?? '';
$file = $_GET['file'] ?? 'index.php';

if (!preg_match('/^tugas_(?:[1-9]|10)$/', $dir)) {
    http_response_code(404);
    exit('Exhibition not found.');
}

if (!preg_match('/^[a-zA-Z0-9_-]+\.php$/', $file)) {
    http_response_code(404);
    exit('Invalid entry file.');
}

$projectRoot = dirname(__DIR__);
$targetDir = $projectRoot . DIRECTORY_SEPARATOR . $dir;
$targetFile = $targetDir . DIRECTORY_SEPARATOR . $file;

if (!is_file($targetFile)) {
    http_response_code(404);
    exit('Target file not found.');
}

chdir($targetDir);
require $targetFile;
