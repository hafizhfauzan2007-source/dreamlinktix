<?php
/** Autentikasi admin berbasis $_SESSION. */

require_once __DIR__ . '/functions.php';

const LOGIN_MAX_ATTEMPTS = 5;   // percobaan gagal sebelum dikunci
const LOGIN_LOCK_SECONDS = 300; // lama kunci (5 menit)

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function admin_username(): string
{
    return $_SESSION['admin_username'] ?? '';
}

/** Taruh di baris paling atas setiap halaman admin (kecuali login). */
function require_admin(): void
{
    if (!admin_logged_in()) {
        redirect('login.php');
    }
}

/** Sisa detik penguncian login admin (0 = tidak terkunci). */
function admin_login_locked_seconds(): int
{
    $until = $_SESSION['admin_login_locked_until'] ?? 0;
    return max(0, $until - time());
}

/** Coba login admin; gagal berturut-turut memicu penguncian sementara. */
function admin_login(string $username, string $password): bool
{
    if (admin_login_locked_seconds() > 0) {
        return false;
    }

    $stmt = db()->prepare('SELECT id_admin, username, password FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true); // cegah session fixation
        unset($_SESSION['admin_login_attempts'], $_SESSION['admin_login_locked_until']);
        $_SESSION['admin_id']       = (int) $admin['id_admin'];
        $_SESSION['admin_username'] = $admin['username'];
        return true;
    }

    $_SESSION['admin_login_attempts'] = ($_SESSION['admin_login_attempts'] ?? 0) + 1;
    if ($_SESSION['admin_login_attempts'] >= LOGIN_MAX_ATTEMPTS) {
        $_SESSION['admin_login_locked_until'] = time() + LOGIN_LOCK_SECONDS;
        $_SESSION['admin_login_attempts']     = 0;
    }
    return false;
}

function admin_logout(): void
{
    unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_login_attempts'], $_SESSION['admin_login_locked_until']);
}
