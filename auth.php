<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

if (defined('AUTH_MAINTENANCE_MODE') && AUTH_MAINTENANCE_MODE) {
    $maintenanceMessage = 'Fitur Ini sedang dalam pemeliharaan jika ingin melakukan order silahkan langsung menuju menu di bagian layanan HUBUNGI KAMI';
    header('Cache-Control: no-store, no-cache, must-revalidate');
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fitur Login Dalam Pemeliharaan | Manda Grup Nusantara</title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('portal.css')) ?>">
</head>
<body class="portal-body" data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="auth.php">
  <?php render_site_header('', null); ?>

  <main class="auth-section auth-maintenance-main">
    <div class="lg-ambient-bg" aria-hidden="true">
      <span class="lg-wave lg-wave-1"></span>
      <span class="lg-wave lg-wave-2"></span>
      <span class="lg-wave lg-wave-3"></span>
      <span class="lg-ring lg-ring-1"></span>
      <span class="lg-ring lg-ring-2"></span>
    </div>

    <div class="container auth-maintenance-wrap">
      <section class="auth-maintenance-card" id="lg-glass-card" role="status" aria-live="polite">
        <span class="lg-gloss-sheen" aria-hidden="true"></span>
        <div class="auth-maintenance-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
          </svg>
        </div>

        <div class="lg-status-pill">
          <span class="lg-status-dot" aria-hidden="true"></span>
          <span>Pemberitahuan Pemeliharaan</span>
        </div>

        <h1>Akses Login <span>Sementara Ditutup</span></h1>

        <div class="auth-maintenance-box" role="alert">
          <p><?= e($maintenanceMessage) ?></p>
        </div>

        <div class="auth-maintenance-actions">
          <a
            class="btn lg-btn-primary-glass"
            href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20melakukan%20order%20dan%20konsultasi%20layanan."
            target="_blank"
            rel="noopener noreferrer"
            data-track-wa="Maintenance Login Hubungi Kami"
          >
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12.03 2C6.51 2 2.04 6.47 2.04 11.99c0 1.76.46 3.48 1.33 5L2 22l5.15-1.35a9.94 9.94 0 004.88 1.28h.01c5.51 0 9.99-4.47 9.99-9.99A9.96 9.96 0 0012.03 2zm5.82 14.12c-.24.68-1.41 1.31-1.95 1.39-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.66-.62-2.92-1.26-4.83-4.21-4.98-4.4-.14-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
            </svg>
            <span>HUBUNGI KAMI (<?= e(WA_ADMIN_DISPLAY) ?>)</span>
          </a>
          <a class="btn lg-btn-glass" href="<?= e(app_url('pendirian.php')) ?>">Lihat Menu Layanan</a>
          <a class="btn lg-btn-glass" href="<?= e(app_url('index.php')) ?>">&larr; Kembali ke Beranda</a>
        </div>

        <div class="auth-maintenance-links" aria-label="Pintasan Menu Layanan">
          <span>Atau pilih kategori layanan langsung:</span>
          <div class="auth-maintenance-chips">
            <a href="<?= e(app_url('pendirian.php')) ?>">Pendirian Badan Usaha</a>
            <a href="<?= e(app_url('virtual_office.php')) ?>">Virtual Office</a>
            <a href="<?= e(app_url('perubahan_akta.php')) ?>">Perubahan Akta</a>
            <a href="<?= e(app_url('sertifikasi.php')) ?>">Sertifikasi &amp; Izin Edar</a>
            <a href="<?= e(app_url('kbli.php')) ?>">Cek KBLI OSS</a>
          </div>
        </div>
      </section>
    </div>
  </main>

  <?php render_portal_footer(); ?>

  <script src="<?= e(asset_url('main.js')) ?>" defer></script>
  <script>
    (function () {
      var card = document.getElementById('lg-glass-card');
      if (!card || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--lg-x', ((e.clientX - r.left) / r.width * 100).toFixed(2) + '%');
        card.style.setProperty('--lg-y', ((e.clientY - r.top) / r.height * 100).toFixed(2) + '%');
      });
      card.addEventListener('pointerleave', function () {
        card.style.removeProperty('--lg-x');
        card.style.removeProperty('--lg-y');
      });
    })();
  </script>
</body>
</html>
    <?php
    exit;
}

$currentUser = Auth::currentUser();
if ($currentUser) {
    redirect_to(($currentUser['role'] ?? '') === 'admin' ? '/admin.php' : '/member.php');
}

$activeTab = (($_GET['mode'] ?? '') === 'register') ? 'register' : 'login';
$preselectedService = trim((string) ($_GET['service'] ?? ''));

$errorMsg = '';
$formOld = [
    'identifier' => '',
    'name' => '',
    'username' => '',
    'email' => '',
    'phone' => '',
    'company_name' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['auth_action'] ?? 'login');

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba lagi.';
    } elseif ($action === 'login') {
        $activeTab = 'login';
        $formOld['identifier'] = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $preselectedService = trim((string) ($_POST['service'] ?? $preselectedService));

        $result = Auth::attemptLogin($formOld['identifier'], $password);
        if (!empty($result['ok'])) {
            $loggedUser = $result['user'];
            set_flash('success', 'Selamat datang kembali, ' . $loggedUser['name'] . '!');
            if (($loggedUser['role'] ?? '') === 'admin') {
                redirect_to('/admin.php');
            }
            $target = '/member.php' . ($preselectedService !== '' ? '?service=' . rawurlencode($preselectedService) : '');
            redirect_to($target);
        } else {
            $errorMsg = (string) ($result['error'] ?? 'Gagal melakukan login.');
        }
    } elseif ($action === 'register') {
        $activeTab = 'register';
        $formOld['name'] = trim((string) ($_POST['name'] ?? ''));
        $formOld['username'] = trim((string) ($_POST['username'] ?? ''));
        $formOld['email'] = trim((string) ($_POST['email'] ?? ''));
        $formOld['phone'] = trim((string) ($_POST['phone'] ?? ''));
        $formOld['company_name'] = trim((string) ($_POST['company_name'] ?? ''));
        $preselectedService = trim((string) ($_POST['service'] ?? $preselectedService));

        $result = Auth::registerMember([
            'name' => $formOld['name'],
            'username' => $formOld['username'],
            'email' => $formOld['email'],
            'phone' => $formOld['phone'],
            'company_name' => $formOld['company_name'],
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirm' => (string) ($_POST['password_confirm'] ?? ''),
        ]);

        if (!empty($result['ok'])) {
            $newUser = $result['user'];
            set_flash('success', 'Registrasi berhasil! Selamat datang, ' . $newUser['name'] . '. Silakan unggah dokumen syarat legalitas Anda.');
            $target = '/member.php' . ($preselectedService !== '' ? '?service=' . rawurlencode($preselectedService) : '');
            redirect_to($target);
        } else {
            $errorMsg = (string) ($result['error'] ?? 'Gagal mendaftarkan akun baru.');
        }
    }
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk &amp; Daftar Akun | Manda Grup Nusantara</title>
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
      <a class="brand-logo" href="<?= e(app_url('index.php')) ?>" aria-label="Kembali ke Beranda Manda Grup Nusantara">
        <img src="<?= e(asset_url('logo-manda.svg')) ?>" alt="Logo Manda Grup Nusantara" width="185" height="48">
      </a>
      <div class="header-actions">
        <a class="btn btn-outline header-cta" href="<?= e(app_url('index.php')) ?>">&larr; Kembali ke Beranda</a>
      </div>
    </div>
  </header>

  <main class="auth-section">
    <div class="container auth-layout">
      <aside class="auth-aside">
        <span class="eyebrow">Portal Resmi Klien &amp; Pengelola</span>
        <h1>Kelola Pengurusan <span>Legalitas Perusahaan</span> Secara Terpadu</h1>
        <p>
          Melalui akun Member Manda Grup Nusantara, Anda dapat memilih layanan pendirian badan usaha maupun perubahan akta, mengunggah seluruh dokumen persyaratan sekaligus dalam 1 form, dan memantau status verifikasi dari tim kami.
        </p>

        <ul class="check-list auth-highlights">
          <li>Unggah KTP, NPWP, &amp; dokumen pendukung sekaligus dalam 1 form (PDF/JPG/PNG/WEBP)</li>
          <li>Pantau status pemeriksaan dokumen &amp; catatan verifikasi Admin secara langsung</li>
          <li>Satu form login otomatis mengenali &amp; mengarahkan hak akses akun Anda</li>
        </ul>

        <div class="auth-contact-note">
          <small>Butuh bantuan langsung?</small>
          <strong>Hubungi Kami: 0812-2256-8883</strong>
        </div>
      </aside>

      <section class="auth-card" aria-label="Formulir Autentikasi">
        <div class="auth-mode-tabs" role="tablist" aria-label="Pilih Masuk atau Daftar Member">
          <button
            type="button"
            class="auth-mode-tab <?= $activeTab === 'login' ? 'is-active' : '' ?>"
            data-auth-tab="login"
            role="tab"
            aria-selected="<?= $activeTab === 'login' ? 'true' : 'false' ?>"
          >
            Masuk Akun (Login)
          </button>
          <button
            type="button"
            class="auth-mode-tab <?= $activeTab === 'register' ? 'is-active' : '' ?>"
            data-auth-tab="register"
            role="tab"
            aria-selected="<?= $activeTab === 'register' ? 'true' : 'false' ?>"
          >
            Daftar Member Baru
          </button>
        </div>

        <?php if ($flash): ?>
          <div class="alert alert-<?= e($flash['type']) ?>" role="status">
            <?= e($flash['message']) ?>
          </div>
        <?php endif; ?>

        <?php if ($errorMsg !== ''): ?>
          <div class="alert alert-danger" role="alert">
            <?= e($errorMsg) ?>
          </div>
        <?php endif; ?>

        <!-- 1 FORM LOGIN BERSIH (OTOMATIS DETEKSI ROLE DI BACKEND) -->
        <div class="auth-panel" id="auth-panel-login" <?= $activeTab === 'login' ? '' : 'hidden' ?>>
          <div class="auth-panel-head">
            <h2>Masuk ke Akun Anda</h2>
            <p>Masukkan email atau username beserta password yang terdaftar.</p>
          </div>

          <form method="post" action="<?= e(app_url('auth.php')) ?>" class="portal-form" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="auth_action" value="login">
            <input type="hidden" name="service" value="<?= e($preselectedService) ?>">

            <div class="form-field">
              <label for="login-identifier">Email atau Username</label>
              <input
                type="text"
                id="login-identifier"
                name="identifier"
                value="<?= e($formOld['identifier']) ?>"
                placeholder="Masukkan email atau username Anda"
                autocomplete="username"
                required
              >
            </div>

            <div class="form-field">
              <label for="login-password">Password</label>
              <div class="password-input-wrap">
                <input
                  type="password"
                  id="login-password"
                  name="password"
                  placeholder="Masukkan password akun"
                  autocomplete="current-password"
                  required
                >
                <button type="button" class="pw-toggle" data-toggle-password="login-password" aria-label="Tampilkan atau sembunyikan password">
                  Lihat
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
              Masuk Sekarang
            </button>

            <p class="auth-switch-hint">
              Belum punya akun?
              <button type="button" class="text-link-btn" data-switch-auth="register">Daftar Akun Baru</button>
            </p>
          </form>
        </div>

        <!-- FORM REGISTRASI MEMBER BARU -->
        <div class="auth-panel" id="auth-panel-register" <?= $activeTab === 'register' ? '' : 'hidden' ?>>
          <div class="auth-panel-head">
            <h2>Registrasi Member Baru</h2>
            <p>Buat akun Member untuk mengunggah dokumen persyaratan &amp; berkonsultasi secara terstruktur.</p>
          </div>

          <form method="post" action="<?= e(app_url('auth.php')) ?>?mode=register" class="portal-form" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="auth_action" value="register">
            <input type="hidden" name="service" value="<?= e($preselectedService) ?>">

            <div class="form-grid-2">
              <div class="form-field">
                <label for="reg-name">Nama Lengkap</label>
                <input
                  type="text"
                  id="reg-name"
                  name="name"
                  value="<?= e($formOld['name']) ?>"
                  placeholder="Contoh: Budi Santoso"
                  required
                >
              </div>

              <div class="form-field">
                <label for="reg-username">Username</label>
                <input
                  type="text"
                  id="reg-username"
                  name="username"
                  value="<?= e($formOld['username']) ?>"
                  placeholder="Contoh: budisantoso"
                  required
                >
              </div>
            </div>

            <div class="form-grid-2">
              <div class="form-field">
                <label for="reg-email">Alamat Email</label>
                <input
                  type="email"
                  id="reg-email"
                  name="email"
                  value="<?= e($formOld['email']) ?>"
                  placeholder="nama@email.com"
                  required
                >
              </div>

              <div class="form-field">
                <label for="reg-phone">Nomor WhatsApp Aktif</label>
                <input
                  type="tel"
                  id="reg-phone"
                  name="phone"
                  value="<?= e($formOld['phone']) ?>"
                  placeholder="0812xxxxxxxx"
                  required
                >
              </div>
            </div>

            <div class="form-field">
              <label for="reg-company">Rencana Nama Usaha / Perusahaan (Opsional)</label>
              <input
                type="text"
                id="reg-company"
                name="company_name"
                value="<?= e($formOld['company_name']) ?>"
                placeholder="Contoh: PT Maju Bersama Nusantara"
              >
            </div>

            <div class="form-grid-2">
              <div class="form-field">
                <label for="reg-password">Password (Min. 6 Karakter)</label>
                <div class="password-input-wrap">
                  <input
                    type="password"
                    id="reg-password"
                    name="password"
                    placeholder="Minimal 6 karakter"
                    autocomplete="new-password"
                    required
                  >
                  <button type="button" class="pw-toggle" data-toggle-password="reg-password">Lihat</button>
                </div>
              </div>

              <div class="form-field">
                <label for="reg-password-confirm">Konfirmasi Password</label>
                <input
                  type="password"
                  id="reg-password-confirm"
                  name="password_confirm"
                  placeholder="Ulangi password"
                  autocomplete="new-password"
                  required
                >
              </div>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
              Daftar Akun Member
            </button>

            <p class="auth-switch-hint">
              Sudah punya akun?
              <button type="button" class="text-link-btn" data-switch-auth="login">Masuk di sini</button>
            </p>
          </form>
        </div>
      </section>
    </div>
  </main>

  <?php render_portal_footer(); ?>

  <script src="<?= e(asset_url('portal.js')) ?>" defer></script>
</body>
</html>
