<?php

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = rawurldecode($requestPath ?: '/');

if (strpos($requestPath, "\0") !== false || strpos($requestPath, '..') !== false) {
    http_response_code(400);
    exit('Invalid request path.');
}

$scriptPath = $requestPath === '/' ? '/index.php' : $requestPath;
if (substr($scriptPath, -4) !== '.php') {
    http_response_code(404);
    exit('Not found.');
}

$projectRoot = realpath(__DIR__ . '/..');
$scriptFile = realpath($projectRoot . '/' . ltrim($scriptPath, '/'));

if ($scriptFile === false || strpos($scriptFile, $projectRoot . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(404);
    exit('Not found.');
}

$_SERVER['SCRIPT_FILENAME'] = $scriptFile;
$_SERVER['SCRIPT_NAME'] = $scriptPath;
chdir(dirname($scriptFile));
require $scriptFile;