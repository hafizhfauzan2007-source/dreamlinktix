<?php
/** Header + navbar halaman publik. */

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth_user.php';

$pageTitle       = $pageTitle ?? 'Beranda';
$activePage      = $activePage ?? '';
$metaDescription = $metaDescription ?? 'dreamlink_tix: jasa titip (jastip) dan war tiket konser yang tepercaya.';

$navItems = [
    'beranda' => ['Beranda', 'index.php'],
    'katalog' => ['Konser', 'katalog.php'],
    'layanan' => ['Layanan', 'layanan.php'],
    'proof'   => ['Proof', 'proof.php'],
    'tnc-faq' => ['FAQ', 'tnc-faq.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Pacifico&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= url('assets/img/favicon.png') ?>?v=5">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=2">
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    
    <header class="site-header">
        <nav class="navbar container" aria-label="Navigasi utama">
            <a class="brand" href="<?= url('index.php') ?>">
                <img class="brand-logo" src="<?= url('assets/img/logo.png') ?>" alt="Logo <?= e(SITE_NAME) ?>">
                <span class="brand-text"><?= e(SITE_NAME) ?></span>
            </a>
            
            <button class="nav-toggle" id="nav-toggle" type="button"
                    aria-label="Buka menu" aria-expanded="false" aria-controls="nav-menu">
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>
            
            <ul class="nav-menu" id="nav-menu">
                <?php foreach ($navItems as $key => [$label, $file]): ?>
                    <li>
                        <a href="<?= url($file) ?>"
                        class="nav-link<?= $activePage === $key ? ' is-active' : '' ?>"
                        <?= $activePage === $key ? 'aria-current="page"' : '' ?>>
                            <?= e($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                
                <li class="nav-actions">
                    <?php if (pelanggan_logged_in()): ?>
                        <span class="user-chip">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Halo, <?= e(pelanggan_nama()) ?>
                        </span>
                        <a class="btn btn-soft btn-sm" href="<?= url('logout.php') ?>">Keluar</a>
                    <?php else: ?>
                        <a class="btn btn-ghost btn-sm" href="<?= url('login.php') ?>">Masuk</a>
                        <a class="btn btn-primary btn-sm" href="<?= url('register.php') ?>">Daftar</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>
    </header>
    
    <main id="main">
    <?= flash_render() ?>
