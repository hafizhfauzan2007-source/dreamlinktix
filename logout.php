<?php
/** Keluar dari sesi pelanggan. */

require_once __DIR__ . '/includes/auth_user.php';

pelanggan_logout();
flash_set('success', 'Kamu sudah keluar dari akun.');
redirect('index.php');
