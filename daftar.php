<?php
/** Halaman pendaftaran: form pendaftaran langsung di website per konser. */

require_once __DIR__ . '/includes/components.php';

$idKonser = (int) ($_GET['id'] ?? 0);

// ---------- Mode daftar: pilih konser (dihapus; gunakan katalog.php) ----------
if ($idKonser === 0) {
    redirect('katalog.php');
}

// ---------- Mode form: pendaftaran langsung untuk 1 konser ----------
$pdo = db();
$stmt = $pdo->prepare("SELECT * FROM daftar_konser WHERE id_konser = ? AND status_jastip = 'Open'");
$stmt->execute([$idKonser]);
$konser = $stmt->fetch();

if (!$konser) {
    flash_set('error', 'Konser tidak ditemukan atau jastipnya sudah ditutup.');
    redirect('katalog.php');
}

$cfg        = konser_form_config($konser);
$sysBayar   = ['FULL PAYMENT', 'CICILAN DP 50%'];
$errors     = [];
$suksesData = null;

// Data ringkasan booking yang baru selesai (PRG).
if (isset($_SESSION['booking_sukses']) && ($_GET['sukses'] ?? '') === '1') {
    $suksesData = $_SESSION['booking_sukses'];
    unset($_SESSION['booking_sukses']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $namaLengkap = post_text('nama_lengkap');
    $email       = post_text('email');
    $waNormalized = normalize_wa(post_text('no_wa'));
    $sys         = post_text('sistem_pembayaran');
    $day         = post_text('day_konser');
    $prioritas   = post_text('section_prioritas');
    $cadangan    = post_text('section_cadangan');
    $jumlah      = (int) post_text('jumlah_tiket');
    $nominal     = post_text('nominal_booking');
    $socmed      = post_text('socmed');
    $tnc         = post_text('setuju_tnc') === 'sudah';
    $note        = post_text('note');

    if ($namaLengkap === '' || mb_strlen($namaLengkap) > 100) {
        $errors['nama_lengkap'] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
    }
    if (!is_valid_wa($waNormalized)) {
        $errors['no_wa'] = 'Nomor WhatsApp tidak valid, contoh: 081234567890.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors['email'] = 'Email tidak valid.';
    }
    if (!in_array($sys, $sysBayar, true)) {
        $errors['sistem_pembayaran'] = 'Pilih sistem pembayaran.';
    }
    if (!in_array($day, $cfg['days'], true)) {
        $errors['day_konser'] = 'Pilih Day Konser yang tersedia.';
    }
    if (!in_array($prioritas, $cfg['prioritas'], true)) {
        $errors['section_prioritas'] = 'Pilih Section Prioritas yang tersedia.';
    }
    if (!in_array($cadangan, $cfg['cadangan'], true)) {
        $errors['section_cadangan'] = 'Pilih Section Cadangan yang tersedia.';
    }
    if ($jumlah < 1 || $jumlah > $cfg['max_tiket']) {
        $errors['jumlah_tiket'] = 'Jumlah tiket harus 1 sampai ' . $cfg['max_tiket'] . '.';
    }
    if ($nominal === '' || mb_strlen($nominal) > 150) {
        $errors['nominal_booking'] = 'Isi nominal booking slot dan nama pemilik rekening.';
    }
    if ($socmed === '' || mb_strlen($socmed) > 150) {
        $errors['socmed'] = 'Twitter/IG wajib diisi.';
    }
    if (!$tnc) {
        $errors['setuju_tnc'] = 'Kamu harus memilih "Sudah" untuk lanjut.';
    }
    if (mb_strlen($note) > 500) {
        $errors['note'] = 'Note maksimal 500 karakter.';
    }

    $buktiPath = null;
    if (!$errors) {
        $up = upload_bukti($_FILES['bukti'] ?? []);
        if ($up['error'] !== null) {
            $errors['bukti'] = $up['error'];
        } else {
            $buktiPath = $up['path'];
        }
    }

    if (!$errors && $buktiPath) {
        $stmtIns = $pdo->prepare(
            'INSERT INTO pendaftaran_tiket
                (id_konser, nama_lengkap, no_wa, email, sistem_pembayaran, day_konser,
                 section_prioritas, section_cadangan, jumlah_tiket, bukti_path,
                 nominal_booking, socmed, setuju_tnc, note, status_bayar)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, "Belum Bayar")'
        );
        $stmtIns->execute([
            $idKonser, $namaLengkap, $waNormalized, $email, $sys, $day,
            $prioritas, $cadangan, $jumlah, $buktiPath,
            $nominal, $socmed, $note !== '' ? $note : null,
        ]);

        $idBaru = (int) $pdo->lastInsertId();
        $_SESSION['booking_sukses'] = [
            'id_booking'   => $idBaru,
            'id_konser'    => $idKonser,
            'konser'       => $konser['nama_artis'],
            'nama'         => $namaLengkap,
            'sistem'       => $sys,
            'day'          => $day,
            'prioritas'    => $prioritas,
            'cadangan'     => $cadangan,
            'jumlah'       => $jumlah,
            'nominal'      => $nominal,
        ];
        redirect('daftar.php?id=' . $idKonser . '&sukses=1');
    }
}

$pageTitle       = 'Form Pendaftaran: ' . $konser['nama_artis'];
$activePage      = 'katalog';
$metaDescription = 'Form pendaftaran jastip konser ' . $konser['nama_artis'] . '.';
require __DIR__ . '/includes/header.php';

?>
<link rel="stylesheet" href="<?= url('assets/css/home.css') ?>?v=4">
<link rel="stylesheet" href="<?= url('assets/css/pages.css') ?>?v=17">
<?php

$err = static fn (string $k): string => isset($errors[$k]) ? '<p class="form-error">' . e($errors[$k]) . '</p>' : '';
$bad = static fn (string $k): string => isset($errors[$k]) ? ' is-invalid' : '';
?>

<div class="home">
    <section class="daftar-glass">
        <div class="daftar-glass__bg" aria-hidden="true">
            <img src="<?= url('assets/img/image-6.jpg') ?>" alt="" width="735" height="492">
        </div>
        <div class="daftar-glass__overlay" aria-hidden="true"></div>
        <div class="container daftar-glass__content">
            <a class="back-link" href="<?= e(url('katalog.php')) ?>" style="color:rgba(255,255,255,.9);font-weight:600;text-decoration:none">&larr; Kembali ke Katalog</a>
            <h1 id="daftar-title">Form <span class="mark">Pendaftaran</span>.</h1>
            <p class="ticket-hero__sub" style="color:rgba(255,255,255,.85)">
                <?= e($konser['nama_artis']) ?><?= $konser['venue'] ? ' — ' . e($konser['venue']) : '' ?>
                &middot; <?= e(format_tanggal_rentang($konser['tanggal_konser'], $konser['tanggal_konser_akhir'])) ?>
            </p>

    <section class="section" style="padding-top:1.5rem">
        <div class="container">

        <?php if ($suksesData): ?>
            <div class="form-card" style="max-width:720px">
                <div class="alert alert-success" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>
                    Pendaftaran berhasil dikirim!
                </div>

                <h2 style="margin-top:0">Ringkasan Booking #<?= (int) $suksesData['id_booking'] ?></h2>
                <table class="booking-table">
                    <tbody>
                        <tr><th>Konser</th><td><?= e($suksesData['konser']) ?></td></tr>
                        <tr><th>Nama</th><td><?= e($suksesData['nama']) ?></td></tr>
                        <tr><th>Sistem Pembayaran</th><td><?= e($suksesData['sistem']) ?></td></tr>
                        <tr><th>Day Konser</th><td><?= e($suksesData['day']) ?></td></tr>
                        <tr><th>Section Prioritas</th><td><?= e($suksesData['prioritas']) ?></td></tr>
                        <tr><th>Section Cadangan</th><td><?= e($suksesData['cadangan']) ?></td></tr>
                        <tr><th>Jumlah Tiket</th><td><?= (int) $suksesData['jumlah'] ?></td></tr>
                        <tr><th>Bukti Booking Slot</th><td><?= e($suksesData['nominal']) ?></td></tr>
                    </tbody>
                </table>

                <p class="text-muted" style="margin-top:1rem">Status pembayaran saat ini: <strong>Belum Lunas</strong>. Admin akan mengecek bukti pembayaranmu lalu menghubungi via WhatsApp untuk proses selanjutnya.</p>

                <div class="form-actions" style="display:flex;gap:.75rem;flex-wrap:wrap">
                    <a class="btn btn-primary" href="<?= e(wa_link(WA_NUMBER, 'Halo dreamlink_tix, aku sudah submit form booking #' . $suksesData['id_booking'] . ' (' . $suksesData['konser'] . ').')) ?>" target="_blank" rel="noopener noreferrer">
                        Konfirmasi ke Admin via WhatsApp
                    </a>
                    <a class="btn btn-outline" href="<?= e(url('katalog.php')) ?>">Kembali ke Katalog</a>
                </div>
            </div>
        <?php else: ?>

            <?= flash_render() ?>

            <div class="form-card" style="max-width:720px;text-align:left">
                <form method="post" action="<?= e(url('daftar.php?id=' . $idKonser)) ?>" enctype="multipart/form-data" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap *</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="<?= $bad('nama_lengkap') ?>" value="<?= old('nama_lengkap') ?>" maxlength="100" required>
                        <?= $err('nama_lengkap') ?>
                    </div>

                    <div class="form-group">
                        <label for="no_wa">No. Telepon (WA) *</label>
                        <input type="tel" id="no_wa" name="no_wa" class="<?= $bad('no_wa') ?>" value="<?= old('no_wa') ?>" placeholder="081234567890" required>
                        <?= $err('no_wa') ?>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="<?= $bad('email') ?>" value="<?= old('email') ?>" required>
                        <?= $err('email') ?>
                    </div>

                    <div class="form-group">
                        <span class="label-like">Sistem Pembayaran *</span>
                        <div class="option-group">
                            <?php foreach ($sysBayar as $i => $s): ?>
                                <label class="option-card">
                                    <input type="radio" name="sistem_pembayaran" value="<?= e($s) ?>" <?= old('sistem_pembayaran') === $s ? 'checked' : '' ?> <?= ($i === 0 && old('sistem_pembayaran') === '') ? 'checked' : '' ?> required>
                                    <span><?= e($s) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <?= $err('sistem_pembayaran') ?>
                    </div>

                    <div class="form-group">
                        <label for="day_konser">Day Konser *</label>
                        <select id="day_konser" name="day_konser" class="<?= $bad('day_konser') ?>" required>
                            <?php if (old('day_konser') === ''): ?><option value="" disabled selected>Pilih day</option><?php endif; ?>
                            <?php foreach ($cfg['days'] as $d): ?>
                                <option value="<?= e($d) ?>" <?= old('day_konser') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= $err('day_konser') ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="section_prioritas">Section Prioritas *</label>
                            <select id="section_prioritas" name="section_prioritas" class="<?= $bad('section_prioritas') ?>" required>
                                <?php if (old('section_prioritas') === ''): ?><option value="" disabled selected>Pilih section</option><?php endif; ?>
                                <?php foreach ($cfg['prioritas'] as $s): ?>
                                    <option value="<?= e($s) ?>" <?= old('section_prioritas') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $err('section_prioritas') ?>
                        </div>
                        <div class="form-group">
                            <label for="section_cadangan">Section Cadangan *</label>
                            <select id="section_cadangan" name="section_cadangan" class="<?= $bad('section_cadangan') ?>" required>
                                <?php if (old('section_cadangan') === ''): ?><option value="" disabled selected>Pilih section</option><?php endif; ?>
                                <?php foreach ($cfg['cadangan'] as $s): ?>
                                    <option value="<?= e($s) ?>" <?= old('section_cadangan') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $err('section_cadangan') ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_tiket">Jumlah Tiket *</label>
                        <select id="jumlah_tiket" name="jumlah_tiket" class="<?= $bad('jumlah_tiket') ?>" required>
                            <?php for ($t = 1; $t <= $cfg['max_tiket']; $t++): ?>
                                <option value="<?= $t ?>" <?= old('jumlah_tiket', '1') === (string) $t ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>
                        <?= $err('jumlah_tiket') ?>
                    </div>

                    <div class="form-group">
                        <label for="bukti">Bukti payment booking slot *</label>
                        <input type="file" id="bukti" name="bukti" class="<?= $bad('bukti') ?>" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                        <p class="form-hint">Upload 1 file yang didukung. Maks 10 MB. (JPG, PNG, WEBP, atau PDF)</p>
                        <?= $err('bukti') ?>
                    </div>

                    <div class="form-group">
                        <label for="nominal_booking">Nominal booking slot dan nama pemilik rekening *</label>
                        <input type="text" id="nominal_booking" name="nominal_booking" class="<?= $bad('nominal_booking') ?>" value="<?= old('nominal_booking') ?>" maxlength="150" placeholder="Contoh: <?= e($cfg['nominal'] !== '' ? $cfg['nominal'] : '50.000') ?>, Atika" required>
                        <?= $err('nominal_booking') ?>
                    </div>

                    <div class="form-group">
                        <label for="socmed">Twitter/IG *</label>
                        <input type="text" id="socmed" name="socmed" class="<?= $bad('socmed') ?>" value="<?= old('socmed') ?>" maxlength="150" placeholder="@akunmu" required>
                        <?= $err('socmed') ?>
                    </div>

                    <div class="form-group">
                        <span class="label-like">Sudah memahami dan siap menyetujui <a href="<?= e(url('tnc-faq.php')) ?>" target="_blank" rel="noopener">TNC jastip</a>? *</span>
                        <div class="option-group">
                            <label class="option-card">
                                <input type="radio" name="setuju_tnc" value="sudah" <?= old('setuju_tnc') === 'sudah' ? 'checked' : '' ?> required>
                                <span>Sudah</span>
                            </label>
                        </div>
                        <?= $err('setuju_tnc') ?>
                    </div>

                    <div class="form-group">
                        <label for="note">Note (jika ada)</label>
                        <textarea id="note" name="note" rows="3" class="<?= $bad('note') ?>" maxlength="500" placeholder="Tulis catatan tambahan untuk admin (opsional)"><?= old('note') ?></textarea>
                        <?= $err('note') ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-block">Kirim Pendaftaran</button>
                    </div>
                </form>
            </div>

        <?php endif; ?>
    </div>
</section>

</div>
</section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
