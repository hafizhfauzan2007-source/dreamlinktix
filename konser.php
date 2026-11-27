<?php
require_once __DIR__ . '/includes/components.php';

$id = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM daftar_konser WHERE id_konser = ?');
$stmt->execute([$id]);
$k = $stmt->fetch();

$pageTitle  = $k ? 'Detail Konser ' . $k['nama_artis'] : 'Konser tidak ditemukan';
$activePage = 'katalog';
require __DIR__ . '/includes/header.php';
echo '<link rel="stylesheet" href="' . url('assets/css/konser.css') . '?v=4">';
if (!$k):
?>
    <div class="page-header">
        <div class="container">
            <h1>Konser tidak ditemukan</h1>
            <p>Konser yang kamu cari mungkin sudah dihapus atau tautannya salah</p>
        </div>
    </div>

    <section class="section">
        <div class="container text-center">
            <a class="btn btn-primary" href="<?= url('katalog.php') ?>">Lihat Katalog Konser</a>
        </div>
    </section>
<?php else:
    $isOpen = $k['status_jastip'] === 'Open';
    $feeMax = $k['fee_max'] !== null ? (int) $k['fee_max'] : null;
    $adaFee = (int) $k['fee'] > 0 || $feeMax;

    // Deskripsi: pakai isi admin; jika kosong, susun otomatis dari data konser.
    $deskripsi = trim((string) ($k['deskripsi'] ?? ''));
    if ($deskripsi === '') {
        $paragraf   = [];
        $paragraf[] = 'dreamlink_tix membuka jasa war & jastip untuk konser ' . $k['nama_artis']
            . (!empty($k['venue']) ? ' yang akan digelar di ' . $k['venue'] : '') . '.';
        $paragraf[] = 'Periode war ticketing kami ' . format_tanggal_rentang($k['tanggal_war'], $k['tanggal_war_akhir'] ?? null)
            . ' — booking slot sekarang biar peluang QN/SN terdepan makin besar.';
        if ($adaFee) {
            $paragraf[] = 'Fee jastip ' . format_fee_rentang((int) $k['fee'], $feeMax)
                . ' per tiket (belum termasuk harga tiket), tergantung section yang dipilih.';
        }
        $paragraf[] = 'Sistem pembayaran bisa full payment atau cicilan DP 50% '
            . 'Detail lengkap mekanisme booking ada di halaman T&C & FAQ';
        $deskripsi = implode("\n\n", $paragraf);
    }

    // Gambar Setplan dan Pricelist
    $stmtGbr = db()->prepare('SELECT * FROM konser_gambar WHERE id_konser = ? ORDER BY id_gambar ASC');
    $stmtGbr->execute([$id]);
    $gambarKonser = $stmtGbr->fetchAll();
?>
    <section class="section">
        <div class="container">
            <a class="konser-back" href="<?= url('katalog.php') ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="19" y1="12" x2="5" y2="12"/>
                    <polyline points="12,19 5,12 12,5"/>
                </svg>
                Kembali ke Katalog
            </a>

            <div class="konser-detail">
                <img class="konser-poster" src="<?= url($k['poster_path']) ?>"
                     alt="Poster konser <?= e($k['nama_artis']) ?>">

                <div class="konser-info">
                    <?= status_badge($k['status_jastip']) ?>
                    <h1><?= e($k['nama_artis']) ?></h1>

                    <ul class="konser-meta">
                        <?php if (!empty($k['venue'])): ?>
                            <li>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <?= e($k['venue']) ?>
                            </li>
                        <?php endif; ?>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            Konser: <?= e(format_tanggal_rentang($k['tanggal_konser'], $k['tanggal_konser_akhir'] ?? null)) ?>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12,6 12,12 16,14"/>
                            </svg>
                            Periode war: <?= e(format_tanggal_rentang($k['tanggal_war'], $k['tanggal_war_akhir'] ?? null)) ?>
                        </li>
                        <li>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="12" y1="1" x2="12" y2="23"/>
                            </svg>
                            Fee jastip: <?= $adaFee ? e(format_fee_rentang((int) $k['fee'], $feeMax)) : 'tanya admin' ?> per tiket
                        </li>
                    </ul>

                    <div class="konser-desc"><?= e($deskripsi) ?></div>

                    <?php if ($gambarKonser): ?>
                        <h2 class="konser-galeri-label">Informasi Seatplan & Estimasi Pricelist</h2>
                        <div class="konser-galeri">
                            <?php foreach ($gambarKonser as $g): ?>
                                <a href="<?= url($g['path_gambar']) ?>" target="_blank" rel="noopener">
                                    <img src="<?= url($g['path_gambar']) ?>"
                                        alt="Gambar konser <?= e($k['nama_artis']) ?>" loading="lazy">
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="konser-actions">
                        <?php if ($isOpen): ?>
                                <a class="btn btn-primary btn-lg" href="<?= e(url('daftar.php?id=' . (int) $k['id_konser'])) ?>">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M9 11l3 3L22 4"/>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                    </svg>
                                    Daftar Sekarang
                                </a>
                        <?php else: ?>
                            <span class="btn btn-outline btn-lg is-disabled" aria-disabled="true">
                                <?= $k['status_jastip'] === 'Full' ? 'Slot Penuh' : 'Jastip Ditutup' ?>
                            </span>
                        <?php endif; ?>

                        <a class="btn btn-outline btn-lg" href="<?= url('tnc-faq.php') ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                                <line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                            Baca T&amp;C &amp; FAQ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
