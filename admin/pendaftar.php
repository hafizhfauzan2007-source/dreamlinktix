<?php
/** Kelola pendaftar dari form website: pantau status bayar, detail, hapus. */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/components.php';
require_admin();

$pdo    = db();
$statusList = ['Belum Bayar', 'Lunas'];

$aksi  = $_GET['aksi'] ?? '';
$id    = (int) ($_GET['id'] ?? 0);
$fKonser = (int) ($_GET['id_konser'] ?? 0);
$fStatus = (string) ($_GET['status'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fStatus = (string) post_text('status');
}

// ---------- Proses POST ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $do = post_text('do');

    if ($do === 'status') {
        $idBooking = (int) post_text('id_booking');
        $kembali   = (string) post_text('kembali');
        $stmt = $pdo->prepare("SELECT id_booking, status_bayar FROM pendaftaran_tiket WHERE id_booking = ?");
        $stmt->execute([$idBooking]);
        $row = $stmt->fetch();

        if ($row) {
            $statusBaru = $row['status_bayar'] === 'Lunas' ? 'Belum Bayar' : 'Lunas';
            $pdo->prepare('UPDATE pendaftaran_tiket SET status_bayar = ? WHERE id_booking = ?')->execute([$statusBaru, $idBooking]);
            flash_set('success', 'Status booking #' . $idBooking . ' diubah menjadi ' . $statusBaru . '.');
        } else {
            flash_set('error', 'Pendaftar tidak ditemukan.');
        }

        // Kembali ke filter/konteks asal.
        $kembali = (base64_decode($kembali, true) ?: '') ;
        if (str_starts_with($kembali, '/')) {
            header('Location: ' . $kembali);
            exit;
        }
        redirect('admin/pendaftar.php');
    }

    if ($do === 'hapus') {
        $idBooking = (int) post_text('id_booking');
        $stmt = $pdo->prepare('SELECT bukti_path FROM pendaftaran_tiket WHERE id_booking = ?');
        $stmt->execute([$idBooking]);
        $row = $stmt->fetch();

        if ($row) {
            $pdo->prepare('DELETE FROM pendaftaran_tiket WHERE id_booking = ?')->execute([$idBooking]);
            delete_upload($row['bukti_path']);
            flash_set('success', 'Data pendaftar #' . $idBooking . ' berhasil dihapus.');
        } else {
            flash_set('error', 'Pendaftar tidak ditemukan.');
        }
        redirect('admin/pendaftar.php');
    }
}

// ---------- Query daftar ----------
$firstConcert = $pdo->query('SELECT id_konser, nama_artis FROM daftar_konser ORDER BY tanggal_konser ASC')->fetchAll();

$sql = 'SELECT p.*, k.nama_artis, k.venue, k.tanggal_konser, k.tanggal_konser_akhir
        FROM pendaftaran_tiket p
        JOIN daftar_konser k ON k.id_konser = p.id_konser
        WHERE 1 = 1';
$params = [];
if ($fKonser > 0) {
    $sql .= ' AND p.id_konser = ' . $fKonser;
    $params = [];
}
if (in_array($fStatus, $statusList, true)) {
    $sql .= ' AND p.status_bayar = ?';
    $params[] = $fStatus;
}

// ---------- Detail satu pendaftar ----------
$detail = null;
if ($aksi === 'detail' && $id > 0) {
    $stmt = $pdo->prepare(
        'SELECT p.*, k.nama_artis, k.venue, k.tanggal_konser, k.tanggal_konser_akhir
         FROM pendaftaran_tiket p
         JOIN daftar_konser k ON k.id_konser = p.id_konser
         WHERE p.id_booking = ?'
    );
    $stmt->execute([$id]);
    $detail = $stmt->fetch();
    if (!$detail) {
        flash_set('error', 'Data pendaftar tidak ditemukan.');
        redirect('admin/pendaftar.php');
    }

    $sql = 'SELECT p.*, k.nama_artis FROM pendaftaran_tiket p JOIN daftar_konser k ON k.id_konser = p.id_konser WHERE p.id_konser = ?';
    $params = [$detail['id_konser']];
    $fKonser = (int) $detail['id_konser'];
}

$sql .= ' ORDER BY p.created_at DESC, p.id_booking DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$daftar = $stmt->fetchAll();

// Rekap tidak lagi ditampilkan di list (hanya inti). Dihitung aman tanpa query kompleks.
$rekap = ['total' => 0, 'belum' => 0, 'lunas' => 0];

/** Badge status bayar. */
function status_bayar_badge(string $status): string
{
    $icons = [
        'Lunas'       => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>',
        'Belum Bayar' => '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
    ];
    $class = $status === 'Lunas' ? 'badge-lunas' : 'badge-belum';
    return '<span class="badge ' . $class . '">' . ($icons[$status] ?? '') . e($status) . '</span>';
}

/** Kembali = base64 dari path konteks (aman dari open redirect). */
function kembali_token(): string
{
    $r = $_SERVER['REQUEST_URI'] ?? '';
    return base64_encode($r);
}

$pageTitle   = 'Data Pendaftar';
$activeAdmin = 'pendaftar';
require __DIR__ . '/../includes/admin_header.php';
?>

<?php if ($detail): ?>

    <div class="toolbar">
        <a class="btn btn-soft btn-sm" href="<?= url('admin/pendaftar.php') ?>">&larr; Kembali ke daftar</a>
    </div>

    <section class="panel admin-form">
        <h2 class="panel-title">Booking #<?= (int) $detail['id_booking'] ?></h2>
        <table class="detail-table">
            <tbody>
                <tr><th>Status Bayar</th><td><?= status_bayar_badge($detail['status_bayar']) ?></td></tr>
                <tr><th>Konser</th><td><?= e($detail['nama_artis']) ?></td></tr>
                <tr><th>Waktu Daftar</th><td><?= e(date('d M Y H:i', strtotime($detail['created_at']))) ?></td></tr>
                <tr><th>Nama Lengkap</th><td><?= e($detail['nama_lengkap']) ?></td></tr>
                <tr><th>No. Telepon (WA)</th><td><a href="https://wa.me/<?= e($detail['no_wa']) ?>" target="_blank" rel="noopener"><?= e($detail['no_wa']) ?></a></td></tr>
                <tr><th>Email</th><td><?= e($detail['email']) ?></td></tr>
                <tr><th>Sistem Pembayaran</th><td><?= e($detail['sistem_pembayaran']) ?></td></tr>
                <tr><th>Day Konser</th><td><?= e($detail['day_konser']) ?></td></tr>
                <tr><th>Section Prioritas</th><td><?= e($detail['section_prioritas']) ?></td></tr>
                <tr><th>Section Cadangan</th><td><?= e($detail['section_cadangan']) ?></td></tr>
                <tr><th>Jumlah Tiket</th><td><?= (int) $detail['jumlah_tiket'] ?></td></tr>
                <tr><th>Nominal Booking &amp; Pemilik Rek.</th><td><?= e($detail['nominal_booking']) ?></td></tr>
                <tr><th>Twitter/IG</th><td><?= e($detail['socmed']) ?></td></tr>
                <tr><th>Note</th><td><?= $detail['note'] !== null ? e($detail['note']) : '<span class="text-muted">—</span>' ?></td></tr>
                <tr><th>Setuju TNC</th><td><?= $detail['setuju_tnc'] ? 'Ya' : 'Tidak' ?></td></tr>
                <tr><th>Bukti Payment</th><td>
                    <a href="<?= url($detail['bukti_path']) ?>" target="_blank" rel="noopener">
                        <?php if (str_ends_with(strtolower($detail['bukti_path']), '.pdf')): ?>
                            Lihat file PDF
                        <?php else: ?>
                            <img class="bukti-preview" src="<?= url($detail['bukti_path']) ?>" alt="Bukti payment booking #<?= (int) $detail['id_booking'] ?>">
                        <?php endif; ?>
                    </a>
                </td></tr>
            </tbody>
        </table>

        <div class="form-actions" style="display:flex;gap:.75rem;flex-wrap:wrap">
            <form method="post" action="<?= url('admin/pendaftar.php') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="do" value="status">
                <input type="hidden" name="id_booking" value="<?= (int) $detail['id_booking'] ?>">
                <input type="hidden" name="kembali" value="<?= e(kembali_token()) ?>">
                <button type="submit" class="btn <?= $detail['status_bayar'] === 'Lunas' ? 'btn-outline' : 'btn-primary' ?>">
                    <?= $detail['status_bayar'] === 'Lunas' ? 'Tandai Belum Bayar' : 'Tandai Lunas' ?>
                </button>
            </form>
            <form method="post" action="<?= url('admin/pendaftar.php') ?>" data-confirm="Hapus data pendaftar ini?">
                <?= csrf_field() ?>
                <input type="hidden" name="do" value="hapus">
                <input type="hidden" name="id_booking" value="<?= (int) $detail['id_booking'] ?>">
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
            <a class="btn btn-outline" href="https://wa.me/<?= e($detail['no_wa']) ?>" target="_blank" rel="noopener">Chat WhatsApp Pendaftar</a>
        </div>
    </section>

<?php else: ?>

    <div class="toolbar">
        <p><?= count($daftar) ?> pendaftar<?= $fKonser > 0 ? ' — ' . e($daftar[0]['nama_artis'] ?? '') : '' ?></p>
        <form method="get" action="<?= url('admin/pendaftar.php') ?>" class="filter-inline">
            <select name="id_konser" onchange="this.form.submit()">
                <option value="0">Semua konser</option>
                <?php foreach ($firstConcert as $k): ?>
                    <option value="<?= (int) $k['id_konser'] ?>" <?= $fKonser === (int) $k['id_konser'] ? 'selected' : '' ?>><?= e($k['nama_artis']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <?php foreach ($statusList as $s): ?>
                    <option value="<?= e($s) ?>" <?= $fStatus === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <section class="panel">
        <?php if ($daftar): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th><th>Waktu</th><th>Konser</th><th>Nama</th><th>Status Bayar</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar as $p): ?>
                            <tr>
                                <td><?= (int) $p['id_booking'] ?></td>
                                <td><?= e(date('d/m H:i', strtotime($p['created_at']))) ?></td>
                                <td><strong><?= e($p['nama_artis']) ?></strong></td>
                                <td><?= e($p['nama_lengkap']) ?></td>
                                <td><?= status_bayar_badge($p['status_bayar']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-soft btn-sm" href="<?= url('admin/pendaftar.php?aksi=detail&id=' . (int) $p['id_booking']) ?>">Detail</a>
                                        <form class="inline-form" method="post" action="<?= url('admin/pendaftar.php') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="do" value="status">
                                            <input type="hidden" name="id_booking" value="<?= (int) $p['id_booking'] ?>">
                                            <input type="hidden" name="kembali" value="<?= e(kembali_token()) ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <?= $p['status_bayar'] === 'Lunas' ? 'Belum Bayar' : 'Lunas' ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted" style="margin:0">Belum ada pendaftar sesuai filter.</p>
        <?php endif; ?>
    </section>

<?php endif; ?>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
