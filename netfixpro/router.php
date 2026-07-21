<?php
$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);

// Route API calls to the api directory
if (strpos($path, '/api/') === 0) {
    $apiFile = __DIR__ . $path;
    if (file_exists($apiFile)) {
        require $apiFile;
        return true;
    }
    return false;
}

// Serve static files from frontend
$frontendFile = __DIR__ . '/frontend' . $path;
if (file_exists($frontendFile) && !is_dir($frontendFile)) {
    return false; // Let PHP serve it
}

// Fallback to index.html for SPA
require __DIR__ . '/frontend/index.html';
return true;