<?php
require_once __DIR__ . '/includes/components.php';

$konser = db()
    ->query("SELECT * FROM daftar_konser WHERE status_jastip = 'Open' ORDER BY tanggal_war ASC LIMIT 4")
    ->fetchAll();

$featured = $konser[0] ?? null;
$lainnya  = array_slice($konser, 1);

$proofRows = db()
    ->query("SELECT path_gambar, keterangan, grup FROM galeri_proof WHERE kategori = 'Ticket Proof' ORDER BY id_gambar DESC LIMIT 24")
    ->fetchAll();

// Satu kartu = satu grup; gambar tanpa grup jadi kartu sendiri
$proofGroups = [];
foreach ($proofRows as $i => $row) {
    $grup = trim((string) $row['grup']);
    $key  = $grup !== '' ? $grup : 'single-' . $i;
    $proofGroups[$key]['label']  = $grup !== '' ? $grup : 'Ticket Proof';
    $proofGroups[$key]['images'][] = $row;
}
$proofGroups = array_slice($proofGroups, 0, 3);

$adaFee = $featured && ((int) $featured['fee'] > 0 || $featured['fee_max'] !== null);

$pageTitle  = 'Beranda';
$activePage = 'beranda';
require __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= url('assets/css/home.css') ?>?v=4">

<div class="home">

    <section class="ticket-hero" aria-labelledby="hero-title">
        <div class="ticket-hero__media" aria-hidden="true">
            <img src="<?= url('assets/img/hero-bg.jpg') ?>" alt="" width="735" height="492">
        </div>

        <div class="container ticket-hero__grid">
            <div>
                <h1 id="hero-title">Mau nonton konser? <span class="mark">Serahkan urusan war tiketnya</span> ke kami</h1>
                <p class="ticket-hero__sub">
                    Tinggal santai menunggu, sisanya kami yang urus. Full payment atau DP 50%,
                    dan refund 100% kalau tiketnya gagal didapat.
                </p>

                <div class="ticket-hero__actions">
                    <a class="btn-paper" href="<?= url('katalog.php') ?>">
                        Lihat Daftar Konser
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                    </a>
                </div>

                <ul class="hero-facts">
                    <li>Sejak 2023</li>
                    <li>Follow-up via WhatsApp</li>
                    <li>Refund 100%</li>
                </ul>
            </div>

            <aside class="ticket" aria-label="Jastip yang sedang open">
                <?php if ($featured): ?>
                    <div class="ticket__top">
                        <span class="kicker">Jastip tiket</span>
                        <span class="stamp">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20,6 9,17 4,12"/></svg>
                            Open
                        </span>
                    </div>

                    <div class="ticket__body">
                        <img class="ticket__poster" src="<?= url($featured['poster_path']) ?>"
                             alt="Poster konser <?= e($featured['nama_artis']) ?>" loading="eager">

                        <div>
                            <p class="ticket__artist"><?= e($featured['nama_artis']) ?></p>
                            <ul class="ticket__meta">
                                <li>
                                    <span class="k">Venue</span>
                                    <span class="v"><?= e($featured['venue'] ?: 'TBA') ?></span>
                                </li>
                                <li>
                                    <span class="k">War</span>
                                    <span class="v"><?= e(format_tanggal_rentang($featured['tanggal_war'], $featured['tanggal_war_akhir'] ?? null)) ?></span>
                                </li>
                                <li>
                                    <span class="k">Show</span>
                                    <span class="v"><?= e(format_tanggal_rentang($featured['tanggal_konser'], $featured['tanggal_konser_akhir'] ?? null)) ?></span>
                                </li>
                                <li>
                                    <span class="k">Fee</span>
                                    <span class="v"><?= $adaFee ? e(format_fee_rentang((int) $featured['fee'], $featured['fee_max'] !== null ? (int) $featured['fee_max'] : null)) : 'Tanya admin' ?></span>
                                    <small>per tiket, belum termasuk harga tiket</small>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="ticket__cut" aria-hidden="true"></div>

                    <div class="ticket__foot">
                        <span class="barcode" aria-hidden="true"></span>
                        <span class="ticket__brand">dreamlink_tix</span>
                    </div>

                    <a class="btn-ticket" href="<?= e(url('daftar.php?id=' . (int) $featured['id_konser'])) ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        Daftar Konser Ini
                    </a>
                    <a class="ticket__detail" href="<?= e(url('konser.php?id=' . (int) $featured['id_konser'])) ?>">
                        Detail konser
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                    </a>
                <?php else: ?>
                    <div class="ticket--empty">
                        <div class="ticket__top">
                            <span class="kicker">Jastip tiket</span>
                            <span class="kicker">Belum open</span>
                        </div>
                        <p class="ticket__artist">Konser incaranmu belum dibuka.</p>
                        <p>Chat admin buat request konser atau tanya jadwal war berikutnya.</p>
                        <a class="btn-ticket" href="https://wa.me/<?= e(WA_NUMBER) ?>?text=<?= urlencode(WA_GREETING) ?>" target="_blank" rel="noopener noreferrer">Chat Admin</a>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </section>

    <?php if ($lainnya): ?>
        <section class="section" aria-labelledby="open-title">
            <div class="container">
                <div class="section-head">
                    <h2 id="open-title">Jastip lain yang sedang open</h2>
                    <a class="link-arrow" href="<?= url('katalog.php') ?>">Lihat semua konser
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                    </a>
                </div>
                <div class="card-grid">
                    <?php foreach ($lainnya as $k): ?>
                        <?= render_concert_card($k) ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="section" aria-labelledby="why-title">
        <div class="container">
            <div class="why-grid">
                <div class="why-copy">
                    <h2 id="why-title">War tiket, diurus kayak tiket sendiri.</h2>
                    <p class="lede">
                        Kamu tidak perlu rebutan di jam penjualan atau takut kalah war.
                        Pilih konser dan kategori, sisanya kami pegang sampai tiket aman.
                    </p>
                    <a class="link-arrow" href="<?= url('layanan.php') ?>">Selengkapnya soal layanan
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                    </a>
                </div>

                <div class="why-list">
                    <article class="why-item">
                        <h3>Jasa War</h3>
                        <p>Kami yang war tiket konser pilihanmu di periode penjualan, sesuai kategori yang kamu minta.</p>
                    </article>
                    <article class="why-item">
                        <h3>Titip Tiket</h3>
                        <p>Beli lewat jastip dan diurus sampai jadi tiket fisik. Bisa full payment atau cicilan DP 50%.</p>
                    </article>
                    <article class="why-item">
                        <h3>Co-Membership</h3>
                        <p>Bantuan keanggotaan untuk akses presale khusus member, kalau konser yang kamu incar membutuhkannya.</p>
                    </article>
                </div>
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

    <?php if ($proofGroups): ?>
        <section class="section" aria-labelledby="proof-title">
            <div class="container">
                <div class="section-head">
                    <h2 id="proof-title">Tiket yang sudah aman.</h2>
                    <a class="link-arrow" href="<?= url('proof.php') ?>">Lihat semua proof &amp; testimoni
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
                    </a>
                </div>
                <p class="lede proof-sub">Bukti tiket dari pelanggan yang sudah kami bantu.</p>

                <div class="proof-grid">
                    <?php foreach ($proofGroups as $g): ?>
                        <figure>
                            <div class="proof-slider">
                                <div class="proof-track" tabindex="0" aria-label="Gambar proof <?= e($g['label']) ?>, geser untuk melihat proof lainnya">
                                    <?php foreach ($g['images'] as $img): ?>
                                        <img src="<?= url($img['path_gambar']) ?>"
                                             alt="<?= e($img['keterangan'] ?: 'Bukti tiket ' . $g['label']) ?>" loading="lazy">
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($g['images']) > 1): ?>
                                    <button class="proof-nav proof-nav--prev" type="button" aria-label="Proof sebelumnya">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15,18 9,12 15,6"/></svg>
                                    </button>
                                    <button class="proof-nav proof-nav--next" type="button" aria-label="Proof berikutnya">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9,6 15,12 9,18"/></svg>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <figcaption><?= e($g['label']) ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>

<script src="<?= url('assets/js/home.js') ?>?v=2" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>