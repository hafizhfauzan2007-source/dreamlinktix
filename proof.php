<?php
/** Halaman proof & testimoni: CRUD testi via AJAX (JSON). */

require_once __DIR__ . '/includes/auth_user.php';

$tabs = [
    'semua'     => ['Semua', null],
    'ticket'    => ['Ticket Proof', 'Ticket Proof'],
    'testimoni' => ['Testimoni', 'Testimoni'],
];

$tab = $_GET['kategori'] ?? 'semua';
if (!is_string($tab) || !isset($tabs[$tab])) {
    $tab = 'semua';
}
$kategori = $tabs[$tab][1];

/** '2026-11-10 08:30:00' -> '10 Nov 2026, 08:30'. */
function testi_waktu(string $dt): string
{
    $ts = strtotime($dt);
    if ($ts === false) {
        return '';
    }
    static $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y, G:i', $ts);
}

/** Jawab request AJAX dengan JSON lalu berhenti. */
function testi_json(array $payload, int $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Peta baris testi_chat -> array JSON/tampilan. */
function testi_item(array $row): array
{
    return [
        'id'    => (int) $row['id_testi'],
        'nama'  => $row['nama'],
        'isi'   => $row['isi'],
        'waktu' => testi_waktu($row['created_at']),
        // Baris dari response kirim belum bawa id_pelanggan; pengirim pasti pemiliknya.
        'saya'  => isset($row['id_pelanggan'])
            ? (pelanggan_logged_in() && (int) $row['id_pelanggan'] === pelanggan_id())
            : true,
    ];
}

/** Validasi isi testi (3-500 karakter); null = valid. */
function testi_error_isi(string $isi): ?string
{
    $panjang = mb_strlen($isi);
    return ($panjang >= 3 && $panjang <= 500) ? null : 'Testimoni harus antara 3 sampai 500 karakter.';
}

function testi_butuh_login(bool $ajax): void
{
    if (pelanggan_logged_in()) {
        return;
    }
    if ($ajax) {
        testi_json(['ok' => false, 'error' => 'Masuk dulu ke akun kamu ya.'], 401);
    }
    flash_set('error', 'Masuk dulu ke akun kamu buat itu.');
    redirect('login.php');
}

/** Testi milik pelanggan yang login, atau false. */
function testi_milik_sendiri(int $id): array|false
{
    $stmt = db()->prepare('SELECT * FROM testi_chat WHERE id_testi = ? AND id_pelanggan = ? LIMIT 1');
    $stmt->execute([$id, pelanggan_id()]);
    return $stmt->fetch() ?: false;
}

// ---------- CRUD (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array(post_text('action'), ['testi', 'testi_edit', 'testi_delete'], true)) {
    csrf_verify();

    $ajax = post_text('ajax') === '1';
    testi_butuh_login($ajax);

    $fallback = static function (string $type, string $msg) use ($ajax) {
        if ($ajax) {
            testi_json(['ok' => false, 'error' => $msg]);
        }
        flash_set($type, $msg);
        redirect('proof.php');
    };

    switch (post_text('action')) {

        case 'testi':
            $isi = post_text('isi');
            if ($err = testi_error_isi($isi)) {
                $fallback('error', $err);
            }
            $stmt = db()->prepare('INSERT INTO testi_chat (id_pelanggan, nama, isi) VALUES (?, ?, ?)');
            $stmt->execute([pelanggan_id(), pelanggan_nama(), $isi]);
            $id = (int) db()->lastInsertId();

            if (!$ajax) {
                flash_set('success', 'Testimoni terkirim, terima kasih!');
                redirect('proof.php');
            }
            testi_json([
                'ok'   => true,
                'item' => testi_item([
                    'id_testi'   => $id,
                    'nama'       => pelanggan_nama(),
                    'isi'        => $isi,
                    'created_at' => date('Y-m-d H:i:s'),
                ]),
            ]);
            break;

        case 'testi_edit':
            $id  = (int) ($_POST['id'] ?? 0);
            $isi = post_text('isi');

            $row = testi_milik_sendiri($id);
            if (!$row) {
                $fallback('error', 'Pesan tidak ditemukan atau bukan milikmu.');
            }
            if ($err = testi_error_isi($isi)) {
                $fallback('error', $err);
            }

            $stmt = db()->prepare('UPDATE testi_chat SET isi = ? WHERE id_testi = ?');
            $stmt->execute([$isi, $id]);
            $row['isi'] = $isi;

            if (!$ajax) {
                redirect('proof.php');
            }
            testi_json(['ok' => true, 'item' => testi_item($row)]);
            break;

        case 'testi_delete':
            $id  = (int) ($_POST['id'] ?? 0);
            $row = testi_milik_sendiri($id);

            if (!$row) {
                $fallback('error', 'Pesan tidak ditemukan atau bukan milikmu.');
            }
            $stmt = db()->prepare('DELETE FROM testi_chat WHERE id_testi = ?');
            $stmt->execute([$id]);

            if (!$ajax) {
                flash_set('success', 'Testimoni sudah dihapus.');
                redirect('proof.php');
            }
            testi_json(['ok' => true]);
            break;
    }

    exit;
}

// ---------- Endpoint AJAX: daftar testi ----------
if (($_GET['data'] ?? '') === 'testi') {
    $url = db()->query('SELECT * FROM testi_chat ORDER BY id_testi DESC LIMIT 100');
    testi_json(['pesan' => array_map('testi_item', array_reverse($url->fetchAll()))]);
}

// ---------- Data galeri ----------
if ($kategori === null) {
    $stmt = db()->query('SELECT * FROM galeri_proof ORDER BY id_gambar DESC LIMIT 60');
} else {
    $stmt = db()->prepare('SELECT * FROM galeri_proof WHERE kategori = ? ORDER BY id_gambar DESC LIMIT 60');
    $stmt->execute([$kategori]);
}
$gambar = $stmt->fetchAll();

// Satu kartu = satu grup Ticket Proof; gambar tanpa grup jadi kartu sendiri.
$proofGroups = [];
foreach ($gambar as $i => $g) {
    $grup = $g['kategori'] === 'Ticket Proof' ? trim((string) ($g['grup'] ?? '')) : '';
    $key  = $grup !== '' ? 'grup-' . $grup : 'single-' . $i;
    $proofGroups[$key]['label']    = $grup !== '' ? $grup : ($g['keterangan'] ?: ($g['kategori'] ?: 'Ticket Proof'));
    $proofGroups[$key]['images'][] = $g;
}

// ---------- Data testi awal ----------
$stmt  = db()->query('SELECT * FROM testi_chat ORDER BY id_testi DESC LIMIT 100');
$testi = array_reverse($stmt->fetchAll());

$pageTitle       = 'Proof & Testi';
$activePage      = 'proof';
$metaDescription = 'Bukti tiket dan testimoni pelanggan dreamlink_tix.';
require __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= url('assets/css/home.css') ?>?v=4">
<link rel="stylesheet" href="<?= url('assets/css/pages.css') ?>?v=21">
<div class="home">
    <section class="ticket-hero" aria-labelledby="proof-title">
        <div class="ticket-hero__photo" aria-hidden="true">
            <img src="<?= url('assets/img/image-3.jpg') ?>" alt="" width="735" height="492">
        </div>
        <div class="container ticket-hero__grid ticket-hero__grid--single">
            <div>
                <h1 id="proof-title">Proof <span class="mark">&amp; Testi</span></h1>
                <p class="ticket-hero__sub">
                    Bukti tiket dan testimoni dari pelanggan kami.
                </p>
                <ul class="hero-facts">
                    <li>Ticket Proof</li>
                    <li>Testimoni</li>
                </ul>
            </div>
        </div>
    </section>

<section class="section">
    <div class="container">
        <nav class="tabs" aria-label="Filter kategori">
            <?php foreach ($tabs as $key => [$label]): ?>
                <a class="tab<?= $tab === $key ? ' is-active' : '' ?>"
                   href="<?= url('proof.php?kategori=' . $key) ?>"
                   <?= $tab === $key ? 'aria-current="page"' : '' ?>>
                    <?php if ($key === 'ticket'): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14,2 14,8 20,8"/>
                        </svg>
                    <?php elseif ($key === 'testimoni'): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    <?php endif; ?>
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if ($proofGroups): ?>
                <div class="proof-grid">
                    <?php foreach ($proofGroups as $grup): ?>
                        <figure>
                            <div class="proof-slider">
                                <div class="proof-track" tabindex="0" aria-label="Gambar proof <?= e($grup['label']) ?>, geser untuk melihat proof lainnya">
                                    <?php foreach ($grup['images'] as $g): ?>
                                        <img src="<?= url($g['path_gambar']) ?>"
                                             alt="<?= e($g['keterangan'] ?: 'Gambar ' . $grup['label']) ?>" loading="lazy">
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($grup['images']) > 1): ?>
                                    <button class="proof-nav proof-nav--prev" type="button" aria-label="Proof sebelumnya">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15,18 9,12 15,6"/></svg>
                                    </button>
                                    <button class="proof-nav proof-nav--next" type="button" aria-label="Proof berikutnya">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9,6 15,12 9,18"/></svg>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <figcaption><?= e($grup['label']) ?></figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
        <?php else: ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <polyline points="21,15 16,10 5,21"/>
                </svg>
                <p>Belum ada gambar di kategori ini.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section testi-section" aria-labelledby="testi-title">
    <div class="container">
        <div class="section-head section-head--stack">
            <h2 id="testi-title">Testimoni Pelanggan</h2>
            <p>Cerita asli dari pelanggan yang sudah jastip bareng dreamlink_tix.</p>
        </div>

        <div class="testi-board" id="testi-board" data-poll-url="<?= url('proof.php?data=testi') ?>">
            <?php if (!$testi): ?>
                <p class="testi-empty">Belum ada testimoni. Jadilah yang pertama tulis!</p>
            <?php else: ?>
                <?php foreach ($testi as $t):
                    $item = testi_item($t); ?>
                    <article class="testi-card<?= $item['saya'] ? ' is-mine' : '' ?>" data-id="<?= $item['id'] ?>">
                        <span class="testi-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($item['nama'], 0, 1))) ?></span>
                        <div class="testi-main">
                            <div class="testi-top">
                                <h3 class="testi-nama"><?= e($item['nama']) ?></h3>
                                <span class="testi-waktu"><?= e($item['waktu']) ?></span>
                            </div>
                            <p class="testi-text"><?= e($item['isi']) ?></p>
                        </div>
                        <?php if ($item['saya']): ?>
                            <div class="testi-actions">
                                <button class="icon-btn testi-edit" type="button" title="Edit testimoni">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    <span class="visually-hidden">Edit</span>
                                </button>
                                <button class="icon-btn is-danger testi-delete" type="button" title="Hapus testimoni">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                    <span class="visually-hidden">Hapus</span>
                                </button>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (pelanggan_logged_in()): ?>
            <form class="testi-composer" method="post" action="<?= url('proof.php') ?>" id="form-testi">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="testi">
                <input type="hidden" name="ajax" value="1">
                <span class="testi-avatar is-small" aria-hidden="true"><?= e(mb_strtoupper(mb_substr(pelanggan_nama(), 0, 1))) ?></span>
                <textarea name="isi" rows="2" maxlength="500" required
                          placeholder="Bagikan pengalamanmu pakai jastip dreamlink_tix... (max 500 karakter)"></textarea>
                <button type="submit" class="btn btn-primary" title="Kirim testimoni">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                    <span class="visually-hidden">Kirim</span>
                </button>
            </form>
            <p class="testi-err" id="testi-err" hidden></p>
        <?php else: ?>
            <div class="testi-notice">
                <p>Login dulu buat ikut nulis testimoni.</p>
                <div class="notice-actions">
                    <a class="btn btn-soft btn-sm" href="<?= url('login.php') ?>">Masuk</a>
                    <a class="btn btn-outline btn-sm" href="<?= url('register.php') ?>">Daftar Akun</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
</div>

<script src="<?= url('assets/js/home.js') ?>?v=2" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
