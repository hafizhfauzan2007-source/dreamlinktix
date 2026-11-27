<?php
/** Helper yang dipakai di seluruh website (memuat config + koneksi DB). */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

// ---------- Output & URL ----------

/** Escape teks sebelum ditampilkan di HTML (cegah XSS). */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** Buat URL dari path relatif, contoh: url('assets/css/style.css'). */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Pindah halaman lalu hentikan script. */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/** Isi ulang field form dengan input sebelumnya (sudah di-escape). */
function old(string $key, string $default = ''): string
{
    return e($_POST[$key] ?? $default);
}

// ---------- CSRF ----------

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Letakkan di dalam setiap <form method="post">. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/** Verifikasi token POST. Request AJAX (ajax=1) dijawab JSON saat gagal. */
function csrf_verify(): void
{
    $sent = $_POST['csrf_token'] ?? '';
    if (is_string($sent) && hash_equals($_SESSION['csrf_token'] ?? '', $sent)) {
        return;
    }

    if (($_POST['ajax'] ?? '') === '1') {
        http_response_code(419);
        header('Content-Type: application/json; charset=UTF-8');
        exit(json_encode(
            ['ok' => false, 'error' => 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.'],
            JSON_UNESCAPED_UNICODE
        ));
    }
    http_response_code(419);
    exit('Sesi form kedaluwarsa. Silakan kembali dan muat ulang halaman.');
}

// ---------- Flash message ----------

/** $type: 'success' atau 'error' (dipakai sebagai class CSS alert-*). */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Mengembalikan HTML alert (kosong jika tidak ada pesan), lalu menghapusnya. */
function flash_render(): string
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return '<div class="alert alert-' . e($flash['type']) . '" role="alert">'
        . e($flash['message']) . '</div>';
}

// ---------- Format ----------

function format_rupiah(int|string $angka): string
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

/** '2026-11-09' -> '9 November 2026' */
function format_tanggal(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }
    static $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return '-';
    }
    return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Rentang tanggal: '12 – 14 Juni 2026'. Jika akhir kosong/sama, tampilkan satu tanggal. */
function format_tanggal_rentang(?string $mulai, ?string $akhir): string
{
    if ($akhir && $akhir !== $mulai && strtotime($akhir) !== false && strtotime((string) $mulai) !== false) {
        return format_tanggal($mulai) . ' – ' . format_tanggal($akhir);
    }
    return format_tanggal($mulai);
}

/** Rentang fee: 'Rp 50.000 – Rp 100.000'. Jika fee_max kosong/lebih kecil, tampilkan satu nilai. */
function format_fee_rentang(int $fee, ?int $feeMax): string
{
    if ($feeMax && $feeMax > $fee) {
        return format_rupiah($fee) . ' – ' . format_rupiah($feeMax);
    }
    return format_rupiah($fee);
}

// ---------- WhatsApp ----------

/** Link wa.me. Tanpa argumen = chat ke nomor jastip. */
function wa_link(string $number = WA_NUMBER, string $text = WA_GREETING): string
{
    return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
}

/** '0812-3456-789' / '+62 812...' -> '62812...' */
function normalize_wa(string $raw): string
{
    $digits = preg_replace('/\D+/', '', $raw) ?? '';

    if (str_starts_with($digits, '0')) {
        return '62' . substr($digits, 1);
    }
    if (str_starts_with($digits, '8')) {
        return '62' . $digits;
    }
    return $digits;
}

/** Nomor Indonesia yang masuk akal: 62 + 9 sampai 12 digit. */
function is_valid_wa(string $normalized): bool
{
    return (bool) preg_match('/^62\d{9,12}$/', $normalized);
}

// ---------- Validasi ----------

/** Tanggal format 'YYYY-MM-DD' yang benar-benar ada di kalender. */
function valid_date(string $value): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d !== false && $d->format('Y-m-d') === $value;
}

/** Ambil teks dari POST: dipangkas spasi, kosong jika tidak ada atau bukan string. */
function post_text(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

// ---------- Upload ----------

/** Validasi & simpan gambar upload. Hasil: ['path' => ..., 'error' => ...]. */
function upload_image(array $file, string $folder): array
{
    $fail = static fn (string $msg): array => ['path' => null, 'error' => $msg];

    $dirs = ['posters' => UPLOAD_DIR_POSTER, 'galeri' => UPLOAD_DIR_GALERI, 'konser' => UPLOAD_DIR_KONSER];
    if (!isset($dirs[$folder])) {
        return $fail('Folder upload tidak valid.');
    }

    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if (is_array($code) || $code === UPLOAD_ERR_NO_FILE) {
        return $fail('Pilih file gambar terlebih dahulu.');
    }
    if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
        return $fail('Ukuran file terlalu besar (maksimal ' . (UPLOAD_MAX_BYTES / 1024 / 1024) . ' MB).');
    }
    if ($code !== UPLOAD_ERR_OK) {
        return $fail('Upload gagal, coba lagi.');
    }
    if ($file['size'] > UPLOAD_MAX_BYTES) {
        return $fail('Ukuran file terlalu besar (maksimal ' . (UPLOAD_MAX_BYTES / 1024 / 1024) . ' MB).');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        return $fail('File upload tidak valid.');
    }

    // Cek tipe asli dari isi file, bukan dari ekstensi/nama yang dikirim browser.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(UPLOAD_ALLOWED[$mime]) || @getimagesize($file['tmp_name']) === false) {
        return $fail('Format harus gambar JPG, PNG, atau WEBP.');
    }

    $dir = $dirs[$folder];
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return $fail('Folder upload tidak bisa dibuat.');
    }

    // Nama acak: cegah tabrakan nama dan nama file berbahaya.
    $name = bin2hex(random_bytes(16)) . '.' . UPLOAD_ALLOWED[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        return $fail('Gagal menyimpan file ke server.');
    }

    return ['path' => 'uploads/' . $folder . '/' . $name, 'error' => null];
}

/**
 * Validasi & simpan bukti payment booking slot (gambar atau PDF, maks 10 MB).
 * Hasil: ['path' => ..., 'error' => ...].
 */
function upload_bukti(array $file): array
{
    $fail = static fn (string $msg): array => ['path' => null, 'error' => $msg];

    $code = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if (is_array($code) || $code === UPLOAD_ERR_NO_FILE) {
        return $fail('Upload bukti payment terlebih dahulu.');
    }
    if ($code === UPLOAD_ERR_INI_SIZE || $code === UPLOAD_ERR_FORM_SIZE) {
        return $fail('Ukuran bukti payment terlalu besar (maksimal 10 MB).');
    }
    if ($code !== UPLOAD_ERR_OK) {
        return $fail('Upload gagal, coba lagi.');
    }
    if ($file['size'] > BUKTI_MAX_BYTES) {
        return $fail('Ukuran bukti payment terlalu besar (maksimal 10 MB).');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        return $fail('File upload tidak valid.');
    }

    // Cek tipe asli dari isi file, bukan dari ekstensi/nama yang dikirim browser.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(BUKTI_ALLOWED[$mime])) {
        return $fail('Format harus JPG, PNG, WEBP, atau PDF.');
    }
    if ($mime !== 'application/pdf' && @getimagesize($file['tmp_name']) === false) {
        return $fail('File gambar tidak valid.');
    }

    if (!is_dir(UPLOAD_DIR_BUKTI) && !mkdir(UPLOAD_DIR_BUKTI, 0755, true)) {
        return $fail('Folder upload tidak bisa dibuat.');
    }

    // Nama acak: cegah tabrakan nama dan nama file berbahaya.
    $name = bin2hex(random_bytes(16)) . '.' . BUKTI_ALLOWED[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR_BUKTI . '/' . $name)) {
        return $fail('Gagal menyimpan file ke server.');
    }

    return ['path' => 'uploads/bukti/' . $name, 'error' => null];
}

/** Hapus file upload. Hanya file di dalam folder uploads/ yang boleh dihapus. */
function delete_upload(?string $relativePath): bool
{
    if (!$relativePath) {
        return false;
    }

    $base = realpath(ROOT_PATH . '/uploads');
    $file = realpath(ROOT_PATH . '/' . $relativePath);

    if ($base === false || $file === false || !str_starts_with($file, $base . DIRECTORY_SEPARATOR)) {
        return false;
    }
    return is_file($file) && unlink($file);
}

// ---------- Konfigurasi form pendaftaran per konser ----------

/** '21 Nov' (Tanggal indo dipendekkan; 2026-11-21 -> 21 Nov). */
function format_tanggal_pendek(string $tanggal): string
{
    static $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $ts = strtotime($tanggal);
    if ($ts === false) {
        return $tanggal;
    }
    return date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)];
}

/** Bagi isi textarea jadi daftar pilihan (satu baris satu pilihan). */
function form_config_lines(array $cfg, string $key): array
{
    $raw = trim((string) ($cfg[$key] ?? ''));
    if ($raw === '') {
        return [];
    }
    $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
    $lines = array_values(array_filter(array_map('trim', $lines), static fn ($l) => $l !== ''));
    return array_slice($lines, 0, 20);
}

/**
 * Ambil konfigurasi form pendaftaran milik sebuah konser.
 * Setiap konser punya isian form berbeda (Day, Section, jumlah tiket, nominal booking).
 * Jika admin belum mengatur, dipakai aturan bawaan yang diturunkan dari data konser.
 */
function konser_form_config(array $konser): array
{
    $stmt = db()->prepare('SELECT * FROM konser_form_config WHERE id_konser = ?');
    $stmt->execute([(int) $konser['id_konser']]);
    $cfg = $stmt->fetch() ?: null;

    // Day Konser bawaan: DAY 1, DAY 2, ... sesuai rentang tanggal + BEBAS.
    $dayDefault = [];
    if (!empty($konser['tanggal_konser_akhir']) && $konser['tanggal_konser_akhir'] !== $konser['tanggal_konser']) {
        $ts    = strtotime($konser['tanggal_konser']);
        $akhir = strtotime($konser['tanggal_konser_akhir']);
        if ($ts && $akhir && $akhir >= $ts) {
            for ($i = 1; $ts <= $akhir; $i++, $ts = strtotime('+1 day', $ts)) {
                $dayDefault[] = 'DAY ' . $i . ' (' . format_tanggal_pendek(date('Y-m-d', $ts)) . ')';
            }
        }
    } elseif (!empty($konser['tanggal_konser'])) {
        $dayDefault[] = format_tanggal_pendek($konser['tanggal_konser']);
    }
    if ($dayDefault) {
        $dayDefault[] = 'BEBAS';
    }

    $out = [
        'days'        => $cfg !== null ? form_config_lines($cfg, 'day_options') : $dayDefault,
        'prioritas'   => $cfg !== null ? form_config_lines($cfg, 'prioritas_options') : ['Special Package', 'CAT 1', 'CAT 2', 'CAT 3', 'CAT 4'],
        'cadangan'    => $cfg !== null ? form_config_lines($cfg, 'cadangan_options') : ['CAT 1', 'CAT 2', 'CAT 3', 'CAT 4'],
        'max_tiket'   => $cfg !== null ? max(1, (int) $cfg['jumlah_tiket_max']) : 2,
        'nominal'     => $cfg !== null ? trim((string) $cfg['nominal_booking']) : '50.000',
    ];
    if (!$out['days']) {
        $out['days'] = ['BEBAS'];
    }
    return $out;
}
