<?php
/** Halaman layanan (info + link GForm Co-Membership). */

require_once __DIR__ . '/includes/functions.php';

$layanan = [
    [
        'tipe'  => 'info',
        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12,6 12,12 16,14"/></svg>',
        'judul' => 'Jasa War',
        'teks'  => 'Kamu tidak perlu berebut di hari penjualan. Kami yang war tiket konser pilihanmu sesuai kategori yang kamu minta',
    ],
    [
        'tipe'  => 'info',
        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
        'judul' => 'Titip Tiket',
        'teks'  => 'Titip pembelian tiket konser. Cocok kalau kamu tidak bisa membeli sendiri atau butuh bantuan untuk konser tertentu',
    ],
    [
        'tipe'  => 'member',
        'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'judul' => 'Co-Membership',
        'teks'  => 'Bantuan keanggotaan atau membership untuk akses penjualan khusus anggota, bila konser yang kamu incar membutuhkannya',
    ],
];

// Tujuan pendaftaran Co-Membership: link Google Form di config/app.php (GFORM_MEMBERSHIP).
$linkMember = GFORM_MEMBERSHIP;

$pageTitle       = 'Layanan Kami';
$activePage      = 'layanan';
$metaDescription = 'Layanan dreamlink_tix: jasa war, titip tiket, dan co-membership konser.';
require __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= url('assets/css/home.css') ?>?v=4">
<link rel="stylesheet" href="<?= url('assets/css/pages.css') ?>?v=17">

<div class="home">
    <section class="ticket-hero" aria-labelledby="layanan-title">
        <div class="ticket-hero__photo" aria-hidden="true">
            <img src="<?= url('assets/img/Konser.jpg') ?>" alt="" width="735" height="492">
        </div>
        <div class="container ticket-hero__grid ticket-hero__grid--single">
            <div>
                <h1 id="layanan-title">Layanan <span class="mark">Kami</span></h1>
                <p class="ticket-hero__sub">
                    Pilih layanan yang paling sesuai dengan kebutuhanmu dari war tiket
                    sampai bantuan membership.
                </p>
                <ul class="hero-facts">
                    <li>Jasa War</li>
                    <li>Titip Tiket</li>
                    <li>Co-Membership</li>
                </ul>
            </div>
        </div>
    </section>

<section class="section">
    <div class="container">
        <div class="service-grid">
            <?php foreach ($layanan as $l): ?>
                <article class="service-card<?= $l['tipe'] === 'member' ? ' is-member' : '' ?>">
                    <h3>
                        <?= $l['icon'] ?>
                        <?= e($l['judul']) ?>
                    </h3>
                    <p><?= e($l['teks']) ?></p>

                    <?php if ($l['tipe'] === 'member'): ?>
                        <?php if ($linkMember !== ''): ?>
                            <a class="btn btn-primary" href="<?= e($linkMember) ?>" target="_blank" rel="noopener noreferrer">
                                Daftar Sekarang
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12,5 19,12 12,19"/>
                                </svg>
                            </a>
                        <?php else: ?>
                            <p class="card-more-hint">Link pendaftaran belum dipasang admin.</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="card-more-hint">Pendaftaran dilakukan lewat halaman konser.</p>
                        <a class="card-more" href="<?= url('katalog.php') ?>">
                            Lihat konser yang dibuka
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"/>
                                <polyline points="12,5 19,12 12,19"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section steps-block" aria-labelledby="steps-title">
    <div class="container">
        <div class="flow-head">
            <h2 id="steps-title">Dari war sampai tiket di tangan.</h2>
        </div>
        <ol class="flow">
            <li class="flow-step">
                <span class="flow-art" aria-hidden="true">
                    <svg viewBox="0 0 96 96" fill="none">
                        <rect x="22" y="12" width="52" height="72" rx="9" fill="#fff" stroke="currentColor" stroke-width="2.5"/>
                        <path d="M41 18h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                        <rect x="31" y="30" width="34" height="16" rx="3" fill="#f8c8d8" stroke="currentColor" stroke-width="2"/>
                        <path d="M37 36h14M37 41h9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <rect x="31" y="52" width="34" height="14" rx="3" fill="#fff" stroke="currentColor" stroke-width="2"/>
                        <path d="M37 58h14M37 62h9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="68" cy="70" r="11" fill="#e8f5e9" stroke="#2f6b3c" stroke-width="2.5"/>
                        <path d="M63 70l3.5 3.5L73 66" stroke="#2f6b3c" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <h3>Pilih konser &amp; kategori</h3>
                <p>Buka katalog, pilih konser yang sedang open, lalu isi pendaftaran sesuai kategori tiket.</p>
            </li>
            <li class="flow-step">
                <span class="flow-art" aria-hidden="true">
                    <svg viewBox="0 0 96 96" fill="none">
                        <path d="M16 20h46a8 8 0 0 1 8 8v16a8 8 0 0 1-8 8H42L30 62V52H16a8 8 0 0 1-8-8V28a8 8 0 0 1 8-8z" fill="#fff" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                        <path d="M26 32h26M26 40h17" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M50 50h26a6 6 0 0 1 6 6v10a6 6 0 0 1-6 6h-6v9l-10-9H50a6 6 0 0 1-6-6V56a6 6 0 0 1 6-6z" fill="#f8c8d8" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                    </svg>
                </span>
                <h3>Konfirmasi via WhatsApp</h3>
                <p>Admin cek detail pesanan, fee jastip, dan pilihan full payment atau DP 50%.</p>
            </li>
            <li class="flow-step">
                <span class="flow-art" aria-hidden="true">
                    <svg viewBox="0 0 96 96" fill="none">
                        <path d="M14 30h52a4 4 0 0 1 4 4v6a6 6 0 0 0 0 12v6a4 4 0 0 1-4 4H14a4 4 0 0 1-4-4v-6a6 6 0 0 0 0-12v-6a4 4 0 0 1 4-4z" fill="#fff" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
                        <path d="M56 30v36" stroke="currentColor" stroke-width="2.5" stroke-dasharray="5 5"/>
                        <path d="M22 42h20M22 50h13" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="72" cy="64" r="13" fill="#e8f5e9" stroke="#2f6b3c" stroke-width="2.5"/>
                        <path d="M66 64l4.5 4.5L77 60" stroke="#2f6b3c" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <h3>Kami war, kamu pantau</h3>
                <p>Tim kami war di periode penjualan. Progres dikabari sampai tiket aman di tanganmu.</p>
            </li>
        </ol>
    </div>
</section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
