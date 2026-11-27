<?php
/** Autentikasi pelanggan (tabel pelanggan) berbasis $_SESSION. */

require_once __DIR__ . '/functions.php';

function pelanggan_logged_in(): bool
{
    return !empty($_SESSION['pelanggan_id']);
}

function pelanggan_id(): int
{
    return (int) ($_SESSION['pelanggan_id'] ?? 0);
}

function pelanggan_nama(): string
{
    return (string) ($_SESSION['pelanggan_nama'] ?? '');
}

/** Simpan sesi login setelah verifikasi password berhasil. */
function pelanggan_set_session(array $u): void
{
    session_regenerate_id(true); // cegah session fixation
    $_SESSION['pelanggan_id']   = (int) $u['id_pelanggan'];
    $_SESSION['pelanggan_nama'] = (string) $u['nama'];
}

/** Coba login pakai email. true jika berhasil. */
function pelanggan_login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id_pelanggan, nama, email, password FROM pelanggan WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if ($u && password_verify($password, $u['password'])) {
        pelanggan_set_session($u);
        return true;
    }
    return false;
}

/** Login pakai email ATAU nama; ditolak jika nama terpakai lebih dari satu akun. */
function pelanggan_login_identifier(string $identitas, string $password): bool
{
    if ($identitas === '') {
        return false;
    }

    $stmt = db()->prepare('SELECT id_pelanggan, nama, email, password FROM pelanggan WHERE email = ? OR nama = ?');
    $stmt->execute([$identitas, $identitas]);

    $hit = null;
    $jumlah_cocok = 0;
    foreach ($stmt->fetchAll() as $u) {
        if (password_verify($password, $u['password'])) {
            $hit = $u;
            $jumlah_cocok++;
        }
    }

    if ($hit && $jumlah_cocok === 1) {
        pelanggan_set_session($hit);
        return true;
    }
    return false;
}

/** Daftar akun baru; sukses = akun tersimpan + langsung login. */
function pelanggan_register(string $nama, string $email, string $whatsapp, string $password, string $confirm): array
{
    $errors = [];

    if (mb_strlen($nama) < 3) {
        $errors['nama'] = 'Nama minimal 3 karakter.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }
    if (!is_valid_wa($whatsapp)) {
        $errors['whatsapp'] = 'Nomor WhatsApp tidak valid. Contoh: 0812xxxxxxxx';
    }
    if (strlen($password) < 8) {
        $errors['password'] = 'Password minimal 8 karakter.';
    }
    if (!isset($errors['password']) && $password !== $confirm) {
        $errors['password'] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        // Cek duplikat (email & whatsapp unik di database).
        $stmt = db()->prepare('SELECT email, whatsapp FROM pelanggan WHERE email = ? OR whatsapp = ? LIMIT 2');
        $stmt->execute([$email, $whatsapp]);
        foreach ($stmt->fetchAll() as $row) {
            if (strcasecmp($row['email'], $email) === 0) {
                $errors['email'] = 'Email ini sudah terdaftar.';
            }
            if ($row['whatsapp'] === $whatsapp) {
                $errors['whatsapp'] = 'Nomor WhatsApp ini sudah terdaftar.';
            }
        }
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO pelanggan (nama, email, whatsapp, password) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$nama, $email, $whatsapp, password_hash($password, PASSWORD_DEFAULT)]);

        pelanggan_set_session([
            'id_pelanggan' => (int) db()->lastInsertId(),
            'nama'         => $nama,
        ]);
    }

    return $errors;
}

function pelanggan_logout(): void
{
    unset($_SESSION['pelanggan_id'], $_SESSION['pelanggan_nama']);
}
