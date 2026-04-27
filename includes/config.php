<?php
$projectRoot = realpath(__DIR__ . '/../');
$docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? $projectRoot);
$relative = '';
if ($docRoot && strpos($projectRoot, $docRoot) === 0) {
    $relative = str_replace('\\', '/', substr($projectRoot, strlen($docRoot)));
}
$BASE_URL = $relative === '' ? '' : $relative;

function base_url($path = '')
{
    global $BASE_URL;
    $base = rtrim($BASE_URL, '/');
    if ($path === '') {
        return $base;
    }
    return $base . '/' . ltrim($path, '/');
}
