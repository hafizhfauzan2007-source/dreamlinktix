<?php
/** Katalog konser. */

require_once __DIR__ . '/includes/components.php';

// Closed tidak ditampilkan; Full tetap tampil sebagai info.
$konser = db()
    ->query("SELECT * FROM daftar_konser
             WHERE status_jastip IN ('Open', 'Full')
             ORDER BY status_jastip = 'Open' DESC, tanggal_konser ASC")
    ->fetchAll();

$pageTitle       = 'Katalog Konser';
$activePage      = 'katalog';
$metaDescription = 'Daftar konser yang jastipnya sedang dibuka di dreamlink_tix';
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= url('assets/css/home.css') ?>?v=4">
<link rel="stylesheet" href="<?= url('assets/css/pages.css') ?>?v=17">
<link rel="stylesheet" href="<?= url('assets/css/konser.css') ?>?v=4">
<div class="home">
    <section class="ticket-hero" aria-labelledby="katalog-title">
        <div class="ticket-hero__photo" aria-hidden="true">
            <img src="<?= url('assets/img/image-2.jpg') ?>" alt="" width="735" height="492">
        </div>
        <div class="container ticket-hero__grid ticket-hero__grid--single">
            <div>
                <h1 id="katalog-title">Konser <span class="mark">Impianmu</span></h1>
                <p class="ticket-hero__sub">
                    Pilih konser yang kamu mau, lalu daftar jastip sekarang.
                </p>
                <ul class="hero-facts">
                    <li>Open Jastip</li>
                    <li>Booking Slot</li>
                </ul>
            </div>
        </div>
    </section>

<section class="section">
    <div class="container">
        <?= flash_render() ?>
        
        <?php if ($konser): ?>
            <div class="card-grid" id="konser-list">
                <?php foreach ($konser as $k): ?>
                    <?= render_concert_card($k) ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                </svg>
                <p>Belum ada konser yang dibuka.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
