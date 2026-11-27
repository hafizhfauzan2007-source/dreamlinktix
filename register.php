<?php
/** Halaman daftar akun pelanggan baru. */

require_once __DIR__ . '/includes/auth_user.php';

if (pelanggan_logged_in()) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $nama      = post_text('nama');
    $email     = post_text('email');
    $whatsapp  = normalize_wa(post_text('whatsapp'));
    $password  = is_string($_POST['password'] ?? '') ? $_POST['password'] : '';
    $confirm   = is_string($_POST['password_confirm'] ?? '') ? $_POST['password_confirm'] : '';

    $errors = pelanggan_register($nama, $email, $whatsapp, $password, $confirm);

    if (!$errors) {
        flash_set('success', 'Akun berhasil dibuat. Selamat datang, ' . pelanggan_nama() . '!');
        redirect('proof.php'); // langsung bisa ikut kirim testimoni
    }
}

$pageTitle  = 'Daftar Akun';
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
            <h1 id="register-title">Daftar Akun.</h1>
            <p class="ticket-hero__sub" style="color:rgba(255,255,255,.85)">
                Buat akun untuk ikut kirim testimoni langsung di halaman Proof.
            </p>

            <?= flash_render() ?>

            <div class="form-card" style="max-width:520px;text-align:left;margin-top:1.5rem">
                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="<?= old('nama') ?>" required autofocus>
                        <?php if (isset($errors['nama'])): ?><p class="form-error"><?= e($errors['nama']) ?></p><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= old('email') ?>" required autocomplete="email">
                        <?php if (isset($errors['email'])): ?><p class="form-error"><?= e($errors['email']) ?></p><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="whatsapp">Nomor WhatsApp</label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="<?= old('whatsapp') ?>" required placeholder="0812xxxxxxxx">
                        <?php if (isset($errors['whatsapp'])): ?><p class="form-error"><?= e($errors['whatsapp']) ?></p><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="password">Password (minimal 8 karakter)</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password">
                        <?php if (isset($errors['password'])): ?><p class="form-error"><?= e($errors['password']) ?></p><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="password_confirm">Konfirmasi Password</label>
                        <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Buat Akun</button>
                </form>

                <p class="auth-switch">Sudah punya akun? <a href="<?= url('login.php') ?>">Masuk</a></p>
            </div>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
