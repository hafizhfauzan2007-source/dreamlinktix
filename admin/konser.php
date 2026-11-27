<?php
/** Kelola konser: tambah, edit, hapus. */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/components.php';
require_admin();

$pdo        = db();
$statusList = ['Open', 'Closed', 'Full'];
$errors     = [];

$aksi = $_GET['aksi'] ?? '';
$id   = (int) ($_GET['id'] ?? 0);

$form = [
    'nama_artis'           => '',
    'venue'                => '',
    'tanggal_konser'       => '',
    'tanggal_konser_akhir' => '',
    'tanggal_war'          => '',
    'tanggal_war_akhir'    => '',
    'fee'                  => '0',
    'fee_max'              => '',
    'deskripsi'            => '',
    'status_jastip'        => 'Open',
];
// Konfigurasi form pendaftaran khusus konser ini (tiap konser bisa berbeda).
$cfgForm = [
    'day_options'       => '',
    'prioritas_options' => '',
    'cadangan_options'  => '',
    'jumlah_tiket_max'  => '2',
    'nominal_booking'   => '',
];
$currentPoster = null;

// ---------- Proses POST: hapus & simpan ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $do = post_text('do');

    if ($do === 'hapus') {
        $idHapus = (int) post_text('id_konser');
        $stmt = $pdo->prepare('SELECT poster_path FROM daftar_konser WHERE id_konser = ?');
        $stmt->execute([$idHapus]);
        $row = $stmt->fetch();

        if ($row) {
            // Hapus juga semua gambar detail milik konser ini.
            $gbr = $pdo->prepare('SELECT path_gambar FROM konser_gambar WHERE id_konser = ?');
            $gbr->execute([$idHapus]);
            foreach ($gbr->fetchAll() as $g) {
                delete_upload($g['path_gambar']);
            }
            $pdo->prepare('DELETE FROM konser_gambar WHERE id_konser = ?')->execute([$idHapus]);

            // Hapus juga file bukti payment milik pendaftar konser ini.
            $piutang = $pdo->prepare('SELECT bukti_path FROM pendaftaran_tiket WHERE id_konser = ?');
            $piutang->execute([$idHapus]);
            foreach ($piutang->fetchAll() as $b) {
                delete_upload($b['bukti_path']);
            }

            $pdo->prepare('DELETE FROM daftar_konser WHERE id_konser = ?')->execute([$idHapus]);
            delete_upload($row['poster_path']);
            flash_set('success', 'Konser berhasil dihapus.');
        } else {
            flash_set('error', 'Konser tidak ditemukan.');
        }
        redirect('admin/konser.php');
    }

    if ($do === 'tambah_gambar') {
        $idKonser = (int) post_text('id_konser');
        $stmt = $pdo->prepare('SELECT id_konser FROM daftar_konser WHERE id_konser = ?');
        $stmt->execute([$idKonser]);
        if (!$stmt->fetch()) {
            flash_set('error', 'Konser tidak ditemukan.');
            redirect('admin/konser.php');
        }
        $kembali = 'admin/konser.php?aksi=edit&id=' . $idKonser;

        $files = $_FILES['gambar_baru'] ?? [];
        if (!is_array($files['name'] ?? null)) {
            flash_set('error', 'Pilih gambar terlebih dahulu.');
            redirect($kembali);
        }

        $stmtCek = $pdo->prepare('SELECT COUNT(*) FROM konser_gambar WHERE id_konser = ?');
        $stmtCek->execute([$idKonser]);
        if ((int) $stmtCek->fetchColumn() + count($files['name']) > 20) {
            flash_set('error', 'Maksimal 20 gambar per konser.');
            redirect($kembali);
        }

        $stmtIns = $pdo->prepare('INSERT INTO konser_gambar (id_konser, path_gambar) VALUES (?, ?)');
        $sukses = 0;
        $gagal  = [];
        foreach ($files['name'] as $i => $nama) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE || $nama === '') {
                continue;
            }
            $satu = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
            $up = upload_image($satu, 'konser');
            if ($up['error'] !== null) {
                $gagal[] = $nama;
                continue;
            }
            $stmtIns->execute([$idKonser, $up['path']]);
            $sukses++;
        }

        if ($sukses > 0 && !$gagal) {
            flash_set('success', $sukses . ' gambar berhasil ditambahkan.');
        } elseif ($sukses > 0) {
            flash_set('success', $sukses . ' gambar ditambahkan. Gagal: ' . implode(', ', $gagal));
        } else {
            flash_set('error', 'Tidak ada gambar yang berhasil diupload: ' . implode(', ', $gagal));
        }
        redirect($kembali);
    }

    if ($do === 'hapus_gambar') {
        $idGambar = (int) post_text('id_gambar');
        $idKonser = (int) post_text('id_konser');
        $stmt = $pdo->prepare('SELECT path_gambar FROM konser_gambar WHERE id_gambar = ? AND id_konser = ?');
        $stmt->execute([$idGambar, $idKonser]);
        $row = $stmt->fetch();

        if ($row) {
            $pdo->prepare('DELETE FROM konser_gambar WHERE id_gambar = ?')->execute([$idGambar]);
            delete_upload($row['path_gambar']);
            flash_set('success', 'Gambar dihapus.');
        } else {
            flash_set('error', 'Gambar tidak ditemukan.');
        }
        redirect('admin/konser.php?aksi=edit&id=' . $idKonser);
    }

    if ($do === 'simpan') {
        $id = (int) post_text('id_konser'); // 0 = konser baru
        foreach ($form as $key => $_) {
            $form[$key] = post_text($key);
        }

        $existing = null;
        if ($id > 0) {
            $stmt = $pdo->prepare('SELECT * FROM daftar_konser WHERE id_konser = ?');
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            if (!$existing) {
                flash_set('error', 'Konser tidak ditemukan.');
                redirect('admin/konser.php');
            }
            $currentPoster = $existing['poster_path'];
        }

        if ($form['nama_artis'] === '' || mb_strlen($form['nama_artis']) > 150) {
            $errors['nama_artis'] = 'Nama artis wajib diisi (maksimal 150 karakter).';
        }
        if (mb_strlen($form['venue']) > 150) {
            $errors['venue'] = 'Venue maksimal 150 karakter.';
        }
        if (!valid_date($form['tanggal_konser'])) {
            $errors['tanggal_konser'] = 'Tanggal konser tidak valid.';
        }
        if ($form['tanggal_konser_akhir'] !== '' && !valid_date($form['tanggal_konser_akhir'])) {
            $errors['tanggal_konser_akhir'] = 'Tanggal akhir konser tidak valid.';
        } elseif ($form['tanggal_konser_akhir'] !== '' && !isset($errors['tanggal_konser']) && $form['tanggal_konser_akhir'] < $form['tanggal_konser']) {
            $errors['tanggal_konser_akhir'] = 'Tanggal akhir konser tidak boleh sebelum tanggal mulai.';
        }
        if (!valid_date($form['tanggal_war'])) {
            $errors['tanggal_war'] = 'Tanggal war tidak valid.';
        } elseif (!isset($errors['tanggal_konser']) && $form['tanggal_war'] > $form['tanggal_konser']) {
            $errors['tanggal_war'] = 'Tanggal war tidak boleh setelah tanggal konser.';
        }
        if ($form['tanggal_war_akhir'] !== '' && !valid_date($form['tanggal_war_akhir'])) {
            $errors['tanggal_war_akhir'] = 'Tanggal akhir war tidak valid.';
        } elseif ($form['tanggal_war_akhir'] !== '') {
            if (!isset($errors['tanggal_war']) && $form['tanggal_war_akhir'] < $form['tanggal_war']) {
                $errors['tanggal_war_akhir'] = 'Tanggal akhir war tidak boleh sebelum tanggal mulai war.';
            } elseif (!isset($errors['tanggal_konser']) && $form['tanggal_war_akhir'] > $form['tanggal_konser']) {
                $errors['tanggal_war_akhir'] = 'Tanggal war tidak boleh setelah tanggal konser.';
            }
        }
        $fee = filter_var($form['fee'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99999999]]);
        if ($fee === false) {
            $errors['fee'] = 'Fee harus berupa angka (Rupiah).';
        }
        $feeMax = null;
        if ($form['fee_max'] !== '') {
            $feeMax = filter_var($form['fee_max'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99999999]]);
            if ($feeMax === false) {
                $errors['fee_max'] = 'Fee maksimum harus berupa angka (Rupiah).';
            } elseif ($fee !== false && $feeMax < $fee) {
                $errors['fee_max'] = 'Fee maksimum tidak boleh lebih kecil dari fee awal.';
            }
        }

        // Konfigurasi form pendaftaran khusus konser ini (opsional; kosong = bawaan).
        foreach ($cfgForm as $key => $_) {
            $cfgForm[$key] = post_text($key);
        }
        $tiketMax = filter_var($cfgForm['jumlah_tiket_max'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
        if ($cfgForm['jumlah_tiket_max'] === '') {
            $tiketMax = 2;
        }
        if ($tiketMax === false) {
            $errors['jumlah_tiket_max'] = 'Jumlah tiket maksimal harus angka 1–10.';
        }
        if (mb_strlen($cfgForm['nominal_booking']) > 150) {
            $errors['nominal_booking'] = 'Nominal booking maksimal 150 karakter.';
        }
        if (mb_strlen($cfgForm['day_options']) > 1000
            || mb_strlen($cfgForm['prioritas_options']) > 1000
            || mb_strlen($cfgForm['cadangan_options']) > 1000) {
            $errors['day_options'] = 'Pilihan form terlalu panjang (maksimal 1000 karakter).';
        }

        if (mb_strlen($form['deskripsi']) > 5000) {
            $errors['deskripsi'] = 'Deskripsi maksimal 5000 karakter.';
        }
        if (!in_array($form['status_jastip'], $statusList, true)) {
            $errors['status_jastip'] = 'Status tidak valid.';
        }

        $hasFile = isset($_FILES['poster']) && ($_FILES['poster']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($id === 0 && !$hasFile) {
            $errors['poster'] = 'Poster wajib diupload.';
        }

        $newPoster = null;
        if (!$errors && $hasFile) {
            $up = upload_image($_FILES['poster'], 'posters');
            if ($up['error'] !== null) {
                $errors['poster'] = $up['error'];
            } else {
                $newPoster = $up['path'];
            }
        }

        if (!$errors) {
            $venue          = $form['venue'] !== '' ? $form['venue'] : null;
            $tglKonserAkhir = $form['tanggal_konser_akhir'] !== '' ? $form['tanggal_konser_akhir'] : null;
            $tglWarAkhir    = $form['tanggal_war_akhir'] !== '' ? $form['tanggal_war_akhir'] : null;
            $deskripsi      = $form['deskripsi'] !== '' ? $form['deskripsi'] : null;

            if ($id === 0) {
                $pdo->prepare(
                    'INSERT INTO daftar_konser
                        (nama_artis, venue, tanggal_konser, tanggal_konser_akhir, tanggal_war, tanggal_war_akhir, fee, fee_max, poster_path, deskripsi, status_jastip)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                )->execute([$form['nama_artis'], $venue, $form['tanggal_konser'], $tglKonserAkhir, $form['tanggal_war'], $tglWarAkhir, $fee, $feeMax, $newPoster, $deskripsi, $form['status_jastip']]);
                $id = (int) $pdo->lastInsertId();
                flash_set('success', 'Konser berhasil ditambahkan.');
            } else {
                $pdo->prepare(
                    'UPDATE daftar_konser
                     SET nama_artis = ?, venue = ?, tanggal_konser = ?, tanggal_konser_akhir = ?,
                         tanggal_war = ?, tanggal_war_akhir = ?, fee = ?, fee_max = ?,
                         poster_path = ?, deskripsi = ?, status_jastip = ?
                     WHERE id_konser = ?'
                )->execute([$form['nama_artis'], $venue, $form['tanggal_konser'], $tglKonserAkhir, $form['tanggal_war'], $tglWarAkhir, $fee, $feeMax, $newPoster ?? $existing['poster_path'], $deskripsi, $form['status_jastip'], $id]);

                if ($newPoster !== null) {
                    delete_upload($existing['poster_path']);
                }
                flash_set('success', 'Konser berhasil diperbarui.');
            }

            $adaCfg = $cfgForm['day_options'] !== '' || $cfgForm['prioritas_options'] !== ''
                || $cfgForm['cadangan_options'] !== '' || $cfgForm['nominal_booking'] !== '';
            if ($adaCfg) {
                $pdo->prepare(
                    'INSERT INTO konser_form_config
                        (id_konser, day_options, prioritas_options, cadangan_options, jumlah_tiket_max, nominal_booking)
                     VALUES (?, ?, ?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE
                        day_options = VALUES(day_options), prioritas_options = VALUES(prioritas_options),
                        cadangan_options = VALUES(cadangan_options), jumlah_tiket_max = VALUES(jumlah_tiket_max),
                        nominal_booking = VALUES(nominal_booking)'
                )->execute([$id, $cfgForm['day_options'], $cfgForm['prioritas_options'], $cfgForm['cadangan_options'], $tiketMax, $cfgForm['nominal_booking']]);
            } else {
                $pdo->prepare('DELETE FROM konser_form_config WHERE id_konser = ?')->execute([$id]);
            }

            redirect('admin/konser.php');
        }

        // Ada error: tampilkan form lagi dengan isian sebelumnya.
        $aksi = $id > 0 ? 'edit' : 'tambah';
    }
} elseif ($aksi === 'edit') {
    // Isi form dengan data konser yang akan diedit.
    $stmt = $pdo->prepare('SELECT * FROM daftar_konser WHERE id_konser = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        flash_set('error', 'Konser tidak ditemukan.');
        redirect('admin/konser.php');
    }
    foreach ($form as $key => $_) {
        $form[$key] = (string) ($row[$key] ?? '');
    }
    $stmtCfg = $pdo->prepare('SELECT * FROM konser_form_config WHERE id_konser = ?');
    $stmtCfg->execute([$id]);
    if ($rowCfg = $stmtCfg->fetch()) {
        foreach ($cfgForm as $key => $_) {
            $cfgForm[$key] = (string) ($rowCfg[$key] ?? '');
        }
    }
    $currentPoster = $row['poster_path'];
}

$showForm = in_array($aksi, ['tambah', 'edit'], true);
$daftar   = $showForm ? [] : $pdo->query('SELECT * FROM daftar_konser ORDER BY tanggal_konser DESC')->fetchAll();

// Gambar detail konser (hanya relevan saat edit, karena butuh id konser).
$gambarKonser = [];
if ($showForm && $id > 0) {
    $g = $pdo->prepare('SELECT * FROM konser_gambar WHERE id_konser = ? ORDER BY id_gambar ASC');
    $g->execute([$id]);
    $gambarKonser = $g->fetchAll();
}

$err = static fn (string $k): string => isset($errors[$k]) ? '<p class="form-error">' . e($errors[$k]) . '</p>' : '';
$bad = static fn (string $k): string => isset($errors[$k]) ? ' is-invalid' : '';

$pageTitle   = $showForm ? ($id > 0 ? 'Edit Konser' : 'Tambah Konser') : 'Kelola Konser';
$activeAdmin = 'konser';
require __DIR__ . '/../includes/admin_header.php';
?>

<?php if ($showForm): ?>

    <section class="panel admin-form">
        <form method="post" action="<?= url('admin/konser.php') ?>" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="do" value="simpan">
            <input type="hidden" name="id_konser" value="<?= $id ?>">

            <div class="form-group">
                <label for="nama_artis">Nama Artis / Konser</label>
                <input type="text" id="nama_artis" name="nama_artis" class="<?= $bad('nama_artis') ?>" value="<?= e($form['nama_artis']) ?>" maxlength="150" required>
                <?= $err('nama_artis') ?>
            </div>

            <div class="form-group">
                <label for="venue">Venue (opsional)</label>
                <input type="text" id="venue" name="venue" class="<?= $bad('venue') ?>" value="<?= e($form['venue']) ?>" maxlength="150">
                <?= $err('venue') ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_konser">Tanggal Konser (mulai)</label>
                    <input type="date" id="tanggal_konser" name="tanggal_konser" class="<?= $bad('tanggal_konser') ?>" value="<?= e($form['tanggal_konser']) ?>" required>
                    <?= $err('tanggal_konser') ?>
                </div>
                <div class="form-group">
                    <label for="tanggal_konser_akhir">s/d Tanggal Selesai (rentang)</label>
                    <input type="date" id="tanggal_konser_akhir" name="tanggal_konser_akhir" class="<?= $bad('tanggal_konser_akhir') ?>" value="<?= e($form['tanggal_konser_akhir']) ?>">
                    <p class="form-hint">Untuk konser lebih dari 1 hari, contoh: 12 – 14 Juni 2026. Kosongkan jika hanya 1 hari.</p>
                    <?= $err('tanggal_konser_akhir') ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_war">Tanggal War (mulai)</label>
                    <input type="date" id="tanggal_war" name="tanggal_war" class="<?= $bad('tanggal_war') ?>" value="<?= e($form['tanggal_war']) ?>" required>
                    <?= $err('tanggal_war') ?>
                </div>
                <div class="form-group">
                    <label for="tanggal_war_akhir">s/d Tanggal War Terakhir (rentang)</label>
                    <input type="date" id="tanggal_war_akhir" name="tanggal_war_akhir" class="<?= $bad('tanggal_war_akhir') ?>" value="<?= e($form['tanggal_war_akhir']) ?>">
                    <p class="form-hint">Untuk war lebih dari 1 hari. Kosongkan jika war hanya 1 hari.</p>
                    <?= $err('tanggal_war_akhir') ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fee">Fee Terendah per Tiket (Rp)</label>
                    <input type="number" id="fee" name="fee" class="<?= $bad('fee') ?>" value="<?= e($form['fee']) ?>" min="0" step="1000" required>
                    <?= $err('fee') ?>
                </div>
                <div class="form-group">
                    <label for="fee_max">s/d Fee Tertinggi (rentang)</label>
                    <input type="number" id="fee_max" name="fee_max" class="<?= $bad('fee_max') ?>" value="<?= e($form['fee_max']) ?>" min="0" step="1000">
                    <p class="form-hint">Untuk rentang harga antar kategori tiket, contoh: 350.000 – 500.000. Kosongkan jika fee tunggal.</p>
                    <?= $err('fee_max') ?>
                </div>
            </div>

            <div class="form-sep"></div>
            <p class="form-hint" style="margin:2rem 0 1rem;font-weight:700;color:var(--text)">Konfigurasi Form Pendaftaran</p>
            <p class="form-hint" style="margin:0 0 1rem">Isian khusus untuk form pendaftaran langsung di website konser ini. Kosongkan untuk memakai aturan bawaan (Day otomatis dari tanggal konser + BEBAS, Section Special Package &amp; CAT 1–4, maks 2 tiket).</p>

            <div class="form-group">
                <label for="day_options">Pilihan Day Konser (satu per baris)</label>
                <textarea id="day_options" name="day_options" rows="4" class="<?= $bad('day_options') ?>"
                          placeholder="DAY 1 (21 Nov)&#10;DAY 2 (22 Nov)&#10;BEBAS"><?= e($cfgForm['day_options']) ?></textarea>
                <?= $err('day_options') ?>
            </div>

            <div class="form-group">
                <label for="prioritas_options">Pilihan Section Prioritas (satu per baris)</label>
                <textarea id="prioritas_options" name="prioritas_options" rows="5" class="<?= $bad('prioritas_options') ?>"
                          placeholder="Special Package&#10;CAT 1&#10;CAT 2&#10;CAT 3&#10;CAT 4"><?= e($cfgForm['prioritas_options']) ?></textarea>
                <?= $err('prioritas_options') ?>
            </div>

            <div class="form-group">
                <label for="cadangan_options">Pilihan Section Cadangan (satu per baris)</label>
                <textarea id="cadangan_options" name="cadangan_options" rows="5" class="<?= $bad('cadangan_options') ?>"
                          placeholder="CAT 1&#10;CAT 2&#10;CAT 3&#10;CAT 4"><?= e($cfgForm['cadangan_options']) ?></textarea>
                <?= $err('cadangan_options') ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jumlah_tiket_max">Maksimal Jumlah Tiket per Booking</label>
                    <input type="number" id="jumlah_tiket_max" name="jumlah_tiket_max" class="<?= $bad('jumlah_tiket_max') ?>"
                           value="<?= e($cfgForm['jumlah_tiket_max']) ?>" min="1" max="10">
                    <?= $err('jumlah_tiket_max') ?>
                </div>
                <div class="form-group">
                    <label for="nominal_booking">Nominal Booking Slot (petunjuk di form)</label>
                    <input type="text" id="nominal_booking" name="nominal_booking" class="<?= $bad('nominal_booking') ?>"
                           value="<?= e($cfgForm['nominal_booking']) ?>" maxlength="150" placeholder="contoh: 50.000">
                    <?= $err('nominal_booking') ?>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Konser (opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" class="<?= $bad('deskripsi') ?>"
                          maxlength="5000" placeholder="Ceritakan detail konser ini: line-up, section yang dibuka, ketentuan khusus, dll."><?= e($form['deskripsi']) ?></textarea>
                <p class="form-hint">Tampil di halaman detail konser (saat poster diklik). Kosongkan untuk deskripsi otomatis dari data konser.</p>
                <?= $err('deskripsi') ?>
            </div>

            <div class="form-group">
                <label for="status_jastip">Status Jastip</label>
                <select id="status_jastip" name="status_jastip" class="<?= $bad('status_jastip') ?>">
                    <?php foreach ($statusList as $s): ?>
                        <option value="<?= e($s) ?>" <?= $form['status_jastip'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $err('status_jastip') ?>
            </div>

            <div class="form-group">
                <label for="poster">Poster <?= $id > 0 ? '(kosongkan jika tidak diganti)' : '' ?></label>
                <?php if ($currentPoster): ?>
                    <img class="current-image" src="<?= url($currentPoster) ?>" alt="Poster saat ini">
                <?php endif; ?>
                <input type="file" id="poster" name="poster" class="<?= $bad('poster') ?>" accept="image/jpeg,image/png,image/webp" data-preview="#poster-preview">
                <img id="poster-preview" class="image-preview" alt="Pratinjau poster baru">
                <p class="form-hint">JPG, PNG, atau WEBP, maksimal 3 MB.</p>
                <?= $err('poster') ?>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a class="btn btn-outline" href="<?= url('admin/konser.php') ?>">Batal</a>
            </div>
        </form>
    </section>

    <?php if ($id > 0): ?>
        <section class="panel admin-form">
            <h2 class="panel-title">Gambar Detail Konser</h2>
            <p class="text-muted">Gambar tambahan tampil di halaman detail konser, di bawah deskripsi (maksimal 20 gambar).</p>

            <?php if ($gambarKonser): ?>
                <div class="admin-gallery">
                    <?php foreach ($gambarKonser as $g): ?>
                        <figure>
                            <img src="<?= url($g['path_gambar']) ?>" alt="Gambar detail konser <?= e($form['nama_artis']) ?>" loading="lazy">
                            <form class="inline-form" method="post" action="<?= url('admin/konser.php') ?>"
                                  data-confirm="Hapus gambar ini?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="do" value="hapus_gambar">
                                <input type="hidden" name="id_konser" value="<?= $id ?>">
                                <input type="hidden" name="id_gambar" value="<?= (int) $g['id_gambar'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">Belum ada gambar tambahan.</p>
            <?php endif; ?>

            <form method="post" action="<?= url('admin/konser.php') ?>" enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="do" value="tambah_gambar">
                <input type="hidden" name="id_konser" value="<?= $id ?>">

                <div class="form-group">
                    <label for="gambar_baru">Tambah Gambar (bisa pilih beberapa sekaligus)</label>
                    <input type="file" id="gambar_baru" name="gambar_baru[]" multiple
                           accept="image/jpeg,image/png,image/webp">
                    <p class="form-hint">JPG, PNG, atau WEBP, maksimal 3 MB per gambar.</p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Upload Gambar</button>
                </div>
            </form>
        </section>
    <?php else: ?>
        <section class="panel admin-form">
            <h2 class="panel-title">Gambar Detail Konser</h2>
            <p class="text-muted" style="margin:0">Simpan konser terlebih dahulu, lalu buka Edit untuk menambah gambar detail.</p>
        </section>
    <?php endif; ?>

<?php else: ?>

    <div class="toolbar">
        <p><?= count($daftar) ?> konser</p>
        <a class="btn btn-primary" href="<?= url('admin/konser.php?aksi=tambah') ?>">Tambah Konser</a>
    </div>

    <section class="panel">
        <?php if ($daftar): ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr><th>Poster</th><th>Artis</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar as $k): ?>
                            <tr>
                                <td><img class="thumb" src="<?= url($k['poster_path']) ?>" alt="Poster <?= e($k['nama_artis']) ?>" loading="lazy"></td>
                                <td>
                                    <strong><?= e($k['nama_artis']) ?></strong>
                                    <?php if (!empty($k['venue'])): ?><br><span class="text-muted"><?= e($k['venue']) ?></span><?php endif; ?>
                                </td>
                                <td><?= status_badge($k['status_jastip']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn btn-soft btn-sm" href="<?= url('admin/konser.php?aksi=edit&id=' . (int) $k['id_konser']) ?>">Edit</a>
                                        <form class="inline-form" method="post" action="<?= url('admin/konser.php') ?>"
                                              data-confirm="Hapus konser <?= e($k['nama_artis']) ?>?">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="do" value="hapus">
                                            <input type="hidden" name="id_konser" value="<?= (int) $k['id_konser'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted" style="margin:0">Belum ada konser. Klik "Tambah Konser" untuk mulai.</p>
        <?php endif; ?>
    </section>

<?php endif; ?>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
