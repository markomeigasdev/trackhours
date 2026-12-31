<?php

declare(strict_types=1);

// Router for the PHP built-in server:
// php -S localhost:80 php/server.php
// Static files come from /public. .env stays outside the web root.

$public = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public';
$uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($uri, PHP_URL_PATH);
$path = is_string($path) ? rawurldecode($path) : '/';

if ($path !== '/' && strpos($path, '..') === false) {
    $file = $public . str_replace('/', DIRECTORY_SEPARATOR, $path);
    if (is_file($file)) {
        $types = [
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            'ico' => 'image/x-icon',
        ];
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (isset($types[$extension])) {
            header('Content-Type: ' . $types[$extension]);
        }
        readfile($file);
        return;
    }
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
require $public . DIRECTORY_SEPARATOR . 'index.php';
