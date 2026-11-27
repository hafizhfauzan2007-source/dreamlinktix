<?php
/** Kelola galeri proof: upload & hapus gambar. */

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$pdo          = db();
$kategoriList = ['Ticket Proof', 'Testimoni'];

// ---------- Proses POST: tambah & hapus ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $do = post_text('do');

    if ($do === 'tambah') {
        $kategori   = post_text('kategori');
        $keterangan = post_text('keterangan');
        $grup       = post_text('grup');

        if (!in_array($kategori, $kategoriList, true)) {
            flash_set('error', 'Kategori tidak valid.');
        } elseif (mb_strlen($keterangan) > 150) {
            flash_set('error', 'Keterangan maksimal 150 karakter.');
        } elseif (mb_strlen($grup) > 80) {
            flash_set('error', 'Grup maksimal 80 karakter.');
        } else {
            $up = upload_image($_FILES['gambar'] ?? [], 'galeri');
            if ($up['error'] !== null) {
                flash_set('error', $up['error']);
            } else {
                $pdo->prepare('INSERT INTO galeri_proof (kategori, grup, path_gambar, keterangan) VALUES (?, ?, ?, ?)')
                    ->execute([$kategori, $grup !== '' ? $grup : null, $up['path'], $keterangan !== '' ? $keterangan : null]);
                flash_set('success', 'Gambar berhasil ditambahkan ke galeri.');
            }
        }
    } elseif ($do === 'hapus') {
        $idGambar = (int) post_text('id_gambar');
        $stmt = $pdo->prepare('SELECT path_gambar FROM galeri_proof WHERE id_gambar = ?');
        $stmt->execute([$idGambar]);
        $row = $stmt->fetch();

        if ($row) {
            $pdo->prepare('DELETE FROM galeri_proof WHERE id_gambar = ?')->execute([$idGambar]);
            delete_upload($row['path_gambar']);
            flash_set('success', 'Gambar dihapus.');
        } else {
            flash_set('error', 'Gambar tidak ditemukan.');
        }
    } elseif ($do === 'ubah_grup') {
        $idGambar = (int) post_text('id_gambar');
        $grup     = post_text('grup');
        if (mb_strlen($grup) > 80) {
            flash_set('error', 'Grup maksimal 80 karakter.');
        } else {
            $pdo->prepare('UPDATE galeri_proof SET grup = ? WHERE id_gambar = ?')
                ->execute([$grup !== '' ? $grup : null, $idGambar]);
            flash_set('success', 'Grup gambar diperbarui.');
        }
    }

    redirect('admin/galeri.php');
}

$gambar = $pdo->query('SELECT * FROM galeri_proof ORDER BY id_gambar DESC LIMIT 100')->fetchAll();

$pageTitle   = 'Kelola Galeri';
$activeAdmin = 'galeri';
require __DIR__ . '/../includes/admin_header.php';
?>

<section class="panel admin-form">
    <h2 class="panel-title" style="font-family:var(--font-body);color:var(--text)">Tambah Gambar</h2>
    <form method="post" action="<?= url('admin/galeri.php') ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="do" value="tambah">

        <div class="form-row">
            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= e($k) ?>"><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="grup">Grup / konser (opsional)</label>
                <input type="text" id="grup" name="grup" maxlength="80" placeholder="Contoh: NCT 127">
            </div>
        </div>
        <div class="form-group">
            <label for="keterangan">Keterangan (opsional)</label>
            <input type="text" id="keterangan" name="keterangan" maxlength="150" placeholder="Contoh: Proof konser Baekhyun">
        </div>

        <div class="form-group">
            <label for="gambar">Gambar</label>
            <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp" data-preview="#gambar-preview" required>
            <img id="gambar-preview" class="image-preview" alt="Pratinjau gambar">
            <p class="form-hint">JPG, PNG, atau WEBP, maksimal 3 MB.</p>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</section>

<section class="panel">
    <h2 class="panel-title" style="font-family:var(--font-body);color:var(--text)">Galeri Saat Ini (<?= count($gambar) ?>)</h2>

    <?php if ($gambar): ?>
        <div class="admin-gallery">
            <?php foreach ($gambar as $g): ?>
                <figure>
                    <img src="<?= url($g['path_gambar']) ?>" alt="<?= e($g['keterangan'] ?: $g['kategori']) ?>" loading="lazy">
                    <figcaption>
                        <strong><?= e($g['kategori']) ?></strong>
                        <?php if (!empty($g['keterangan'])): ?><br><?= e($g['keterangan']) ?><?php endif; ?>
                        <?php if (!empty($g['grup'])): ?><br>Grup: <?= e($g['grup']) ?><?php endif; ?>
                    </figcaption>
                    <form method="post" action="<?= url('admin/galeri.php') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="do" value="ubah_grup">
                        <input type="hidden" name="id_gambar" value="<?= (int) $g['id_gambar'] ?>">
                        <input type="text" name="grup" maxlength="80" value="<?= e($g['grup'] ?? '') ?>" placeholder="Grup / konser" aria-label="Grup gambar">
                        <button type="submit" class="btn btn-sm btn-block">Simpan grup</button>
                    </form>
                    <form method="post" action="<?= url('admin/galeri.php') ?>" data-confirm="Hapus gambar ini dari galeri?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="do" value="hapus">
                        <input type="hidden" name="id_gambar" value="<?= (int) $g['id_gambar'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm btn-block">Hapus</button>
                    </form>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted" style="margin:0">Galeri masih kosong.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
