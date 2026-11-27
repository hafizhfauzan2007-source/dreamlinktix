<?php
/** Dashboard admin. */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/components.php';
require_admin();

$pdo = db();

$stat = [
    'konser_total'    => (int) $pdo->query('SELECT COUNT(*) FROM daftar_konser')->fetchColumn(),
    'konser_open'     => (int) $pdo->query("SELECT COUNT(*) FROM daftar_konser WHERE status_jastip = 'Open'")->fetchColumn(),
    'galeri_total'    => (int) $pdo->query('SELECT COUNT(*) FROM galeri_proof')->fetchColumn(),
    'pelanggan_total' => 0,
];


try {
    $stat['pelanggan_total'] = (int) $pdo->query('SELECT COUNT(*) FROM pelanggan')->fetchColumn();
} catch (Exception $e) {
}

// Rekap pendaftaran dari form website.
$rekapBayar = ['total' => 0, 'belum' => 0, 'lunas' => 0];
try {
    $rowBayar = $pdo->query(
        'SELECT COUNT(*) AS total,
                SUM(CASE WHEN status_bayar = "Belum Bayar" THEN 1 ELSE 0 END) AS belum,
                SUM(CASE WHEN status_bayar = "Lunas" THEN 1 ELSE 0 END) AS lunas
         FROM pendaftaran_tiket'
    )->fetch();
    if ($rowBayar) {
        $rekapBayar = ['total' => (int) $rowBayar['total'], 'belum' => (int) $rowBayar['belum'], 'lunas' => (int) $rowBayar['lunas']];
    }
} catch (Exception $e) {
}

// Pendaftar terbaru (maks 5).
$bookingTerbaru = [];
try {
    $bookingTerbaru = $pdo->query(
        'SELECT p.id_booking, p.nama_lengkap, p.no_wa, p.sistem_pembayaran, p.jumlah_tiket, p.status_bayar, p.created_at, k.nama_artis
         FROM pendaftaran_tiket p
         JOIN daftar_konser k ON k.id_konser = p.id_konser
         ORDER BY p.created_at DESC, p.id_booking DESC
         LIMIT 5'
    )->fetchAll();
} catch (Exception $e) {
}

/** Badge status bayar. */
function status_bayar_badge(string $status): string
{
    $icon  = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>';
    if ($status !== 'Lunas') {
        $icon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';
    }
    $class = $status === 'Lunas' ? 'badge-lunas' : 'badge-belum';
    return '<span class="badge ' . $class . '">' . $icon . e($status) . '</span>';
}

$konserTerbaru = $pdo->query('SELECT * FROM daftar_konser ORDER BY id_konser DESC LIMIT 5')->fetchAll();

function dashboard_greeting(): string
{
    $jam = (int) date('H');
    if ($jam < 11) return 'Selamat pagi';
    if ($jam < 15) return 'Selamat siang';
    if ($jam < 19) return 'Selamat sore';
    return 'Selamat malam';
}

$pageTitle   = 'Dashboard';
$activeAdmin = 'dashboard';
require __DIR__ . '/../includes/admin_header.php';
?>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="welcome-text">
        <h2><?= dashboard_greeting() ?>, <?= e(admin_username()) ?>!</h2>
    </div>
    <div class="welcome-icon">
        <img src="<?= url('assets/img/logo.png') ?>" alt="Logo <?= e(SITE_NAME) ?>">
    </div>
</div>

<!-- Stats Cards -->
<div class="stats">
    <a class="stat-card" href="<?= url('admin/konser.php') ?>">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 18V5l12-2v13"/>
                <circle cx="6" cy="18" r="3"/>
                <circle cx="18" cy="16" r="3"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?= $stat['konser_open'] ?> / <?= $stat['konser_total'] ?></span>
            <span class="stat-label">Konser Open</span>
        </div>
    </a>

    <a class="stat-card" href="<?= url('admin/konser.php') ?>">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?= $stat['konser_total'] - $stat['konser_open'] ?></span>
            <span class="stat-label">Jastip Ditutup</span>
        </div>
    </a>

    <a class="stat-card" href="<?= url('admin/konser.php?aksi=tambah') ?>">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?= $stat['pelanggan_total'] ?></span>
            <span class="stat-label">Pelanggan Terdaftar</span>
        </div>
    </a>

    <a class="stat-card" href="<?= url('admin/pendaftar.php') ?>">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?= $rekapBayar['total'] ?></span>
            <span class="stat-label">Pendaftar Booking</span>
        </div>
    </a>

    <a class="stat-card" href="<?= url('admin/pendaftar.php?status=Belum%20Bayar') ?>">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?= $rekapBayar['belum'] ?></span>
            <span class="stat-label">Belum Bayar</span>
        </div>
    </a>

    <a class="stat-card" href="<?= url('admin/pendaftar.php?status=Lunas') ?>">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20,6 9,17 4,12"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?= $rekapBayar['lunas'] ?></span>
            <span class="stat-label">Sudah Lunas</span>
        </div>
    </a>

    <a class="stat-card" href="<?= url('admin/galeri.php') ?>">
        <div class="stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21,15 16,10 5,21"/>
            </svg>
        </div>
        <div class="stat-info">
            <span class="stat-number"><?= $stat['galeri_total'] ?></span>
            <span class="stat-label">Gambar Galeri</span>
        </div>
    </a>
</div>

<!-- Main Content Grid -->
<div class="dashboard-grid">
    <!-- Pendaftar Terbaru -->
    <section class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14,2 14,8 20,8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                Pendaftar Booking Terbaru
            </h2>
            <a class="btn btn-soft btn-sm" href="<?= url('admin/pendaftar.php') ?>">Lihat Semua</a>
        </div>

        <?php if ($bookingTerbaru): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th><th>Konser</th><th>Pembayaran</th><th>Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookingTerbaru as $p): ?>
                            <tr>
                                <td>
                                    <strong><?= e($p['nama_lengkap']) ?></strong><br>
                                    <small class="text-muted"><?= e($p['no_wa']) ?></small>
                                </td>
                                <td><?= e($p['nama_artis']) ?></td>
                                <td>
                                    <?= e($p['sistem_pembayaran']) ?><br>
                                    <small class="text-muted"><?= (int) $p['jumlah_tiket'] ?> tix</small>
                                </td>
                                <td><?= status_bayar_badge($p['status_bayar']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="panel-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14,2 14,8 20,8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                <p>Belum ada pendaftar. Pantau halaman Data Pendaftar.</p>
            </div>
        <?php endif; ?>
    </section>

    <!-- Konser Terbaru -->
    <section class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18V5l12-2v13"/>
                    <circle cx="6" cy="18" r="3"/>
                    <circle cx="18" cy="16" r="3"/>
                </svg>
                Konser Terbaru
            </h2>
            <a class="btn btn-soft btn-sm" href="<?= url('admin/konser.php') ?>">Lihat Semua</a>
        </div>

        <?php if ($konserTerbaru): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Artis</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($konserTerbaru as $k): ?>
                            <tr>
                                <td>
                                    <strong><?= e($k['nama_artis']) ?></strong>
                                    <?php if (!empty($k['venue'])): ?><br><small class="text-muted"><?= e($k['venue']) ?></small><?php endif; ?>
                                </td>
                                <td><?= status_badge($k['status_jastip']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="panel-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M9 18V5l12-2v13"/>
                    <circle cx="6" cy="18" r="3"/>
                    <circle cx="18" cy="16" r="3"/>
                </svg>
                <p>Belum ada konser. Tambahkan lewat menu Konser.</p>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
