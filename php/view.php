<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function nav_items(): array
{
    return [
        [
            'href' => url('/'),
            'label' => 'Track hours',
            'icon' => 'clock',
            'path' => '/',
        ],
        [
            'href' => url('/invoices'),
            'label' => 'Create invoices',
            'icon' => 'invoice',
            'path' => '/invoices',
        ],
        [
            'href' => url('/settings'),
            'label' => 'Settings',
            'icon' => 'settings',
            'path' => '/settings',
        ],
    ];
}

function view(string $name, array $data = []): void
{
    $views = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'views';
    $page = $views . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . $name . '.php';

    if (!is_file($page)) {
        http_response_code(500);
        echo 'View not found.';
        return;
    }

    $currentPath = request_path();
    extract($data, EXTR_SKIP);

    ob_start();
    require $page;
    $content = ob_get_clean();

    require $views . DIRECTORY_SEPARATOR . 'layout.php';
}
