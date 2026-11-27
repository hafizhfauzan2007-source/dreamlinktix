<?php
/** Login satu pintu: email/nama -> pelanggan, username -> admin. */

require_once __DIR__ . '/includes/auth_user.php';
require_once __DIR__ . '/includes/auth.php'; // login admin

if (pelanggan_logged_in()) {
    redirect('index.php');
}
if (admin_logged_in()) {
    redirect('admin/index.php');
}

$errors     = [];
$identifier = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $identifier = post_text('identifier');
    $password   = is_string($_POST['password'] ?? '') ? $_POST['password'] : '';

    if ($identifier === '') {
        $errors['identifier'] = 'Isi email atau nama dulu.';
    }
    if ($password === '') {
        $errors['password'] = 'Password wajib diisi.';
    }

    if (!$errors) {
        if (str_contains($identifier, '@')) {
            // Pelanggan via email
            if (pelanggan_login($identifier, $password)) {
                flash_set('success', 'Berhasil masuk. Selamat datang kembali, ' . pelanggan_nama() . '!');
                redirect('index.php');
            }
        } else {
            // Admin via username
            if (admin_login($identifier, $password)) {
                flash_set('success', 'Berhasil masuk sebagai admin: ' . admin_username() . '.');
                redirect('admin/index.php');
            }
            if (admin_login_locked_seconds() > 0) {
                $errors['password'] = 'Akun admin terkunci sementara (percobaan login terlalu banyak). Cek beberapa menit.';
            } elseif (pelanggan_login_identifier($identifier, $password)) {
                // Pelanggan via nama
                flash_set('success', 'Berhasil masuk. Selamat datang kembali, ' . pelanggan_nama() . '!');
                redirect('index.php');
            }
        }
    }

    // Gagal umum, kecuali pesan admin terkunci di atas.
    if (!$errors) {
        $errors['password'] = 'Email/Nama/Username atau password salah.';
    }
}

$pageTitle  = 'Masuk';
$activePage = '';
require __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="<?= url('assets/css/home.css') ?>?v=4">
<link rel="stylesheet" href="<?= url('assets/css/pages.css') ?>?v=20">

<div class="home">
    <section class="daftar-glass">
        <div class="daftar-glass__bg" aria-hidden="true">
            <img src="<?= url('assets/img/image-6.jpg') ?>" alt="" width="735" height="492">
        </div>
        <div class="daftar-glass__overlay" aria-hidden="true"></div>
        <div class="container daftar-glass__content">
            <h1 id="login-title">Masuk</h1>
            <p class="ticket-hero__sub" style="color:rgba(255,255,255,.85)">
                Masuk dengan email atau username untuk lanjut
            </p>

            <?= flash_render() ?>

            <div class="form-card" style="max-width:520px;text-align:left;margin-top:1.5rem">
                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="identifier">Email / Username</label>
                        <input type="text" id="identifier" name="identifier" value="<?= old('identifier', $identifier) ?>"
                            required autofocus autocomplete="username">
                        <?php if (isset($errors['identifier'])): ?><p class="form-error"><?= e($errors['identifier']) ?></p><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <?php if (isset($errors['password'])): ?><p class="form-error"><?= e($errors['password']) ?></p><?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Masuk Sekarang</button>
                </form>

                <p class="auth-switch">Belum punya akun? <a href="<?= url('register.php') ?>">Daftar</a></p>
            </div>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
