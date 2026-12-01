<?php
declare(strict_types=1);

require_once __DIR__ . '/_core.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? null)) {
    Auth::logout();
    set_flash('success', 'Anda telah berhasil keluar dari sesi akun.');
    redirect_to('/auth.php');
}

if (isset($_GET['token']) && verify_csrf((string) $_GET['token'])) {
    Auth::logout();
    set_flash('success', 'Anda telah berhasil keluar dari sesi akun.');
}

redirect_to('/auth.php');
