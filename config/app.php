<?php
/** Pengaturan umum website dreamlink_tix. */

date_default_timezone_set('Asia/Jakarta');

// ---------- Identitas ----------
const SITE_NAME = 'dreamlink_tix';

// ---------- URL & Path ----------
define('ROOT_PATH', dirname(__DIR__));

// BASE_URL dideteksi otomatis dari lokasi folder terhadap document root.
// Jika deteksi gagal, ganti nilai cadangan di bawah secara manual.
(function (): void {
    $docRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: ''), '/');
    $root    = rtrim(str_replace('\\', '/', realpath(ROOT_PATH) ?: ROOT_PATH), '/');

    $detected = ($docRoot !== '' && strncasecmp($root, $docRoot, strlen($docRoot)) === 0)
        ? substr($root, strlen($docRoot))
        : '/dreamlink_tix';

    define('BASE_URL', $detected);
})();

// ---------- Kontak (format internasional tanpa + dan spasi) ----------
const WA_NUMBER   = '6282110810147';
const WA_DISPLAY  = '0821-1081-0147';
const WA_GREETING = 'Halo dreamlink_tix, aku mau tanya soal jastip.';

// ---------- Sosial Media ----------
const SOCIAL_INSTAGRAM = 'https://www.instagram.com/dreamlink_tix/';
const SOCIAL_X         = 'https://x.com/dreamlink_tix';

// ---------- Google Form pendaftaran Co-Membership ----------
const GFORM_MEMBERSHIP = 'https://docs.google.com/forms/d/e/1FAIpQLSe2Ma_xnx47VlclhVJ3SYvVNCK6J25_52isZ29h7nxqFVVAAw/viewform';

// ---------- Upload ----------
const UPLOAD_DIR_POSTER = ROOT_PATH . '/uploads/posters';
const UPLOAD_DIR_GALERI = ROOT_PATH . '/uploads/galeri';
const UPLOAD_DIR_KONSER = ROOT_PATH . '/uploads/konser';
const UPLOAD_DIR_BUKTI  = ROOT_PATH . '/uploads/bukti';
const UPLOAD_MAX_BYTES  = 3 * 1024 * 1024; // 3 MB
const UPLOAD_ALLOWED    = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

// Bukti payment booking slot: ukuran lebih longgar +boleh PDF.
const BUKTI_MAX_BYTES = 10 * 1024 * 1024; // 10 MB
const BUKTI_ALLOWED   = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'application/pdf' => 'pdf',
];

// ---------- Mode error ----------
const APP_DEBUG = true; // false saat sudah online

if (APP_DEBUG) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// ---------- Session ----------
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
