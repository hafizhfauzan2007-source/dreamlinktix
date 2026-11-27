<?php
/** Logout admin. */

require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
}

admin_logout();

flash_set('success', 'Berhasil logout dari admin.');
redirect('login.php');
