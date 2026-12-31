<?php
$currentPath = isset($currentPath) ? (string) $currentPath : '/';
$pageTitle = isset($title) ? (string) $title : env('APP_NAME', 'Track Hours');
$logoUrl = env('LOGO_URL', 'http://localhost/logo.png');
$copyright = env('COPYRIGHT', 'Copyright by Meloworks OÜ');
$appName = env('APP_NAME', 'Track Hours');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e($appName) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body>
    <div class="app" id="app">
        <header class="topbar">
            <img class="logo" src="<?= e($logoUrl) ?>" alt="<?= e($appName) ?>">
        </header>

        <nav class="sidebar" aria-label="Main">
            <button class="nav-toggle" id="nav-toggle" type="button" aria-expanded="true" aria-controls="nav-menu" aria-label="Collapse menu">
                <svg class="icon icon-collapse" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14.5 6.5 9 12l5.5 5.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <svg class="icon icon-expand" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9.5 6.5 15 12l-5.5 5.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <div class="nav-menu" id="nav-menu">
                <?php foreach (nav_items() as $item): ?>
                    <?php $active = $currentPath === $item['path']; ?>
                    <a class="nav-link<?= $active ? ' is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= $active ? ' aria-current="page"' : '' ?> title="<?= e($item['label']) ?>">
                        <?php if ($item['icon'] === 'clock'): ?>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="8" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M12 8v4.5l3 2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        <?php elseif ($item['icon'] === 'invoice'): ?>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7 3.5h7.5L19 8v12.5H7z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M14.5 3.5V8H19M9.5 12h5M9.5 15.5h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        <?php else: ?>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/>
                                <path d="M12 3.5v2.2M12 18.3v2.2M3.5 12h2.2M18.3 12h2.2M5.8 5.8l1.6 1.6M16.6 16.6l1.6 1.6M18.2 5.8l-1.6 1.6M7.4 16.6l-1.6 1.6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        <?php endif; ?>
                        <span class="nav-label"><?= e($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>

        <main class="main">
            <?= $content ?>
        </main>

        <footer class="footer"><?= e($copyright) ?></footer>
    </div>
    <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
