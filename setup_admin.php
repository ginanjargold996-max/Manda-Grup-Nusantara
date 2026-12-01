<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$settings = Database::getSettings();
$adminCount = Database::countAdmins();
$currentUser = Auth::currentUser();
$isLoggedAdmin = $currentUser && ($currentUser['role'] ?? '') === 'admin';
$requiresSecretCode = ($adminCount > 0 && !empty($settings['setup_admin_locked']) && !$isLoggedAdmin);

$errorMsg = '';
$successAdmin = null;
$formOld = [
    'name' => '',
    'username' => '',
    'email' => '',
    'phone' => '081222568883',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } else {
        $formOld['name'] = trim((string) ($_POST['name'] ?? ''));
        $formOld['username'] = trim((string) ($_POST['username'] ?? ''));
        $formOld['email'] = trim((string) ($_POST['email'] ?? ''));
        $formOld['phone'] = trim((string) ($_POST['phone'] ?? '081222568883'));

        $result = Auth::registerAdminSetup([
            'name' => $formOld['name'],
            'username' => $formOld['username'],
            'email' => $formOld['email'],
            'phone' => $formOld['phone'],
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
            'setup_code' => (string) ($_POST['setup_code'] ?? ''),
        ]);

        if (!empty($result['ok'])) {
            $successAdmin = $result['user'];
            $adminCount = Database::countAdmins();
            $requiresSecretCode = ($adminCount > 0 && !empty($settings['setup_admin_locked']) && !$isLoggedAdmin);
            $formOld = ['name' => '', 'username' => '', 'email' => '', 'phone' => '081222568883'];
        } else {
            $errorMsg = (string) ($result['error'] ?? 'Gagal membuat akun Admin.');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup Registrasi Admin | Manda Grup Nusantara</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('portal.css')) ?>">
</head>
<body class="portal-body">
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand-logo" href="<?= e(app_url('index.php')) ?>">
        <img src="<?= e(asset_url('logo-manda.svg')) ?>" alt="Logo Manda Grup Nusantara" width="185" height="48">
      </a>
      <div class="header-actions">
        <?php if ($isLoggedAdmin): ?>
          <a class="btn btn-primary header-cta" href="<?= e(app_url('admin.php')) ?>">Ke Panel Admin</a>
        <?php else: ?>
          <a class="btn btn-outline header-cta" href="<?= e(app_url('auth.php')) ?>">Halaman Login</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="auth-section">
    <div class="container setup-container">
      <section class="auth-card setup-card">
        <div class="setup-badge-row">
          <span class="eyebrow">File Setup Khusus Administrator</span>
          <span class="status-chip <?= $adminCount > 0 ? 'chip-approved' : 'chip-pending' ?>">
            <?= (int) $adminCount ?> Admin Terdaftar
          </span>
        </div>

        <h1>Setup Registrasi Akun <span>Admin</span></h1>
        <p class="setup-subtitle">
          Halaman <code>setup_admin.php</code> ini dikhususkan untuk mendaftarkan akun ber-role <strong>Admin</strong>. Setelah akun dibuat, silakan masuk melalui halaman login utama dan sistem otomatis mengarahkan Anda ke Panel Admin.
        </p>

        <?php if ($successAdmin): ?>
          <div class="alert alert-success" role="status">
            <strong>Akun Admin berhasil dibuat!</strong><br>
            Username: <strong><?= e($successAdmin['username']) ?></strong> (<?= e($successAdmin['email']) ?>).
            <div style="margin-top: 12px;">
              <a class="btn btn-primary btn-sm" href="<?= e(app_url('auth.php')) ?>">Masuk di Halaman Login &rarr;</a>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($errorMsg !== ''): ?>
          <div class="alert alert-danger" role="alert">
            <?= e($errorMsg) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="<?= e(app_url('setup_admin.php')) ?>" class="portal-form" novalidate>
          <?= csrf_field() ?>

          <?php if ($requiresSecretCode): ?>
            <div class="form-field">
              <label for="setup-code">Kode Otorisasi Setup Admin (Wajib karena Setup Dikunci)</label>
              <input
                type="password"
                id="setup-code"
                name="setup_code"
                placeholder="Masukkan Kode Otorisasi Setup"
                required
              >
            </div>
          <?php endif; ?>

          <div class="form-grid-2">
            <div class="form-field">
              <label for="admin-name">Nama Lengkap Admin</label>
              <input
                type="text"
                id="admin-name"
                name="name"
                value="<?= e($formOld['name']) ?>"
                placeholder="Contoh: Administrator Manda"
                required
              >
            </div>

            <div class="form-field">
              <label for="admin-username">Username Admin</label>
              <input
                type="text"
                id="admin-username"
                name="username"
                value="<?= e($formOld['username']) ?>"
                placeholder="Contoh: admin_manda"
                required
              >
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-field">
              <label for="admin-email">Email Admin</label>
              <input
                type="email"
                id="admin-email"
                name="email"
                value="<?= e($formOld['email']) ?>"
                placeholder="admin@mandagrup.id"
                required
              >
            </div>

            <div class="form-field">
              <label for="admin-phone">Nomor WhatsApp Admin</label>
              <input
                type="tel"
                id="admin-phone"
                name="phone"
                value="<?= e($formOld['phone']) ?>"
                placeholder="081222568883"
              >
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-field">
              <label for="admin-password">Password Admin (Min. 6 Karakter)</label>
              <div class="password-input-wrap">
                <input
                  type="password"
                  id="admin-password"
                  name="password"
                  placeholder="Buat password kuat"
                  autocomplete="new-password"
                  required
                >
                <button type="button" class="pw-toggle" data-toggle-password="admin-password">Lihat</button>
              </div>
            </div>

            <div class="form-field">
              <label for="admin-password-confirm">Konfirmasi Password</label>
              <input
                type="password"
                id="admin-password-confirm"
                name="password_confirm"
                placeholder="Ulangi password"
                autocomplete="new-password"
                required
              >
            </div>
          </div>

          <button type="submit" class="btn btn-primary btn-full">
            Daftarkan Akun Admin Baru
          </button>
        </form>

        <div class="setup-footer-note">
          <span>Keamanan: Anda dapat mengaktifkan penguncian halaman <code>setup_admin.php</code> dari menu <strong>Kelola User</strong> di Panel Admin setelah login.</span>
        </div>
      </section>
    </div>
  </main>

  <?php render_portal_footer(); ?>

  <script src="<?= e(asset_url('portal.js')) ?>" defer></script>
</body>
</html>
