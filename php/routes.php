<?php

declare(strict_types=1);

route('GET', '/', function () {
    view('track-hours', [
        'title' => 'Track hours',
    ]);
});

route('GET', '/invoices', function () {
    view('invoices', [
        'title' => 'Create invoices',
    ]);
});

route('GET', '/settings', function () {
    view('settings', [
        'title' => 'Settings',
        'appName' => env('APP_NAME', 'Track Hours'),
        'appUrl' => env('APP_URL', 'http://localhost'),
        'logoUrl' => env('LOGO_URL', 'http://localhost/logo.png'),
    ]);
});
