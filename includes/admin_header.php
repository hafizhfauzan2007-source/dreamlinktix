<?php
/**
 * Layout admin dengan sidebar.
 */

require_once __DIR__ . '/auth.php';
require_admin();

$pageTitle   = $pageTitle ?? 'Dashboard';
$activeAdmin = $activeAdmin ?? '';

$adminMenu = [
    'dashboard' => ['Dashboard', 'admin/index.php', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>'],
    'konser'    => ['Kelola Konser', 'admin/konser.php', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>'],
    'pendaftar' => ['Data Pendaftar', 'admin/pendaftar.php', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>'],
    'galeri'    => ['Kelola Galeri', 'admin/galeri.php', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>'],
];

$adminGroups = [
    'Utama' => ['dashboard'],
    'Konten' => ['konser', 'pendaftar', 'galeri'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin: <?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Pacifico&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= url('assets/img/favicon.png') ?>?v=5">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=2">
    <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>?v=7">
</head>
<body class="admin">
    <div class="admin-layout">
        <aside class="sidebar">
            <p class="sidebar-brand">
                <img class="sidebar-logo" src="<?= url('assets/img/logo.png') ?>" alt="Logo <?= e(SITE_NAME) ?>">
                <?= e(SITE_NAME) ?>
            </p>

            <nav aria-label="Menu admin">
                <ul class="sidebar-nav">
                    <li class="sidebar-user-item">
                        <span class="side-link is-user">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <?= e(admin_username()) ?>
                        </span>
                    </li>
                    <?php foreach ($adminGroups as $groupLabel => $keys): ?>
                        <li class="sidebar-label"><?= e($groupLabel) ?></li>
                        <?php foreach ($keys as $key): ?>
                            <?php [$label, $file, $icon] = $adminMenu[$key]; ?>
                            <li>
                                <a href="<?= url($file) ?>"
                                   class="side-link<?= $activeAdmin === $key ? ' is-active' : '' ?>"
                                   <?= $activeAdmin === $key ? 'aria-current="page"' : '' ?>>
                                    <?= $icon ?>
                                    <?= e($label) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="sidebar-bottom">
                <a class="side-link" href="<?= url('index.php') ?>" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        <polyline points="15,3 21,3 21,9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    Lihat Website
                </a>
                <form method="post" action="<?= url('admin/logout.php') ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="side-link side-logout">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16,17 21,12 16,7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <main id="main" class="admin-main">
            <h1 class="admin-title"><?= e($pageTitle) ?></h1>
            <?= flash_render() ?>
