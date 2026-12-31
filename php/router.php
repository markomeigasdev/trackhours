<?php

declare(strict_types=1);

function base_path(): string
{
    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? (string) $_SERVER['SCRIPT_NAME'] : '';
    $scriptName = str_replace('\\', '/', $scriptName);
    $dir = str_replace('\\', '/', dirname($scriptName));
    $dir = rtrim($dir, '/');

    if ($dir === '' || $dir === '.' || $dir === '/') {
        return '';
    }

    return $dir;
}

function url(string $path = '/'): string
{
    if ($path === '' || $path === '/') {
        $home = base_path();
        return $home === '' ? '/' : $home . '/';
    }

    return base_path() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function request_path(): string
{
    $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
    $path = parse_url($uri, PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        $path = '/';
    }

    $path = str_replace('\\', '/', $path);
    $base = base_path();
    if ($base !== '' && strpos($path, $base) === 0) {
        $path = substr($path, strlen($base));
    }

    if ($path === '' || $path === '/' || $path === '/index.php') {
        return '/';
    }

    return '/' . trim($path, '/');
}

function route(string $method, string $path, callable $handler): void
{
    global $routes;

    if (!isset($routes) || !is_array($routes)) {
        $routes = [];
    }

    $normalized = $path === '/' ? '/' : '/' . trim($path, '/');
    $routes[] = [strtoupper($method), $normalized, $handler];
}

function dispatch(): void
{
    global $routes;

    $method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper((string) $_SERVER['REQUEST_METHOD']) : 'GET';
    $path = request_path();
    $list = isset($routes) && is_array($routes) ? $routes : [];

    foreach ($list as $item) {
        if ($item[0] === $method && $item[1] === $path) {
            call_user_func($item[2]);
            return;
        }
    }

    http_response_code(404);
    view('not-found', ['title' => 'Not found']);
}
