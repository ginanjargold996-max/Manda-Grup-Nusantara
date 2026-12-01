<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli' && isset($_SERVER['SCRIPT_FILENAME']) && realpath((string) $_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/_core.php';

function log_page_visit_once(string $cookieKey, string $category, string $eventName, string $description, string $pagePath, ?array $user = null): void
{
    $pvCookie = get_signed_cookie('MANDA_PV') ?? [];
    $now = time();
    if (($now - (int) ($pvCookie[$cookieKey] ?? 0)) > 60) {
        $pvCookie[$cookieKey] = $now;
        set_signed_cookie('MANDA_PV', $pvCookie, 1800);
        Database::logBehavior($category, $eventName, $description, null, $pagePath, $user);
    }
}

function render_site_header(string $activePage, ?array $currentUser = null): void
{
    $navItems = [
        'index' => ['label' => 'Beranda', 'href' => app_url('index.php')],
        'pendirian' => ['label' => 'Pendirian', 'href' => app_url('pendirian.php')],
        'virtual_office' => ['label' => 'Virtual Office', 'href' => app_url('virtual_office.php')],
        'perubahan_akta' => ['label' => 'Perubahan Akta', 'href' => app_url('perubahan_akta.php')],
        'sertifikasi' => ['label' => 'Sertifikasi', 'href' => app_url('sertifikasi.php')],
        'persyaratan' => ['label' => 'Syarat', 'href' => app_url('persyaratan.php')],
        'kbli' => ['label' => 'Cek KBLI', 'href' => app_url('kbli.php')],
        'faq' => ['label' => 'FAQ', 'href' => app_url('faq.php')],
    ];
    ?>
  <header class="site-header" id="site-header">
    <div class="container header-inner">
      <a class="brand-logo" href="<?= e(app_url('index.php')) ?>" aria-label="Manda Grup Nusantara - Beranda">
        <img src="<?= e(asset_url('logo-manda.svg')) ?>" alt="Logo Manda Grup Nusantara" width="185" height="48">
      </a>

      <nav class="main-nav" id="main-nav" aria-label="Navigasi Utama">
        <?php foreach ($navItems as $key => $item): ?>
          <a
            href="<?= e($item['href']) ?>"
            class="<?= $activePage === $key ? 'is-active' : '' ?>"
            <?= $activePage === $key ? 'aria-current="page"' : '' ?>
          ><?= e($item['label']) ?></a>
        <?php endforeach; ?>
      </nav>

      <div class="header-actions">
        <?php if ($currentUser): ?>
          <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
            <a class="btn btn-gold header-cta" href="<?= e(app_url('admin.php')) ?>" aria-label="Buka Panel Admin">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              </svg>
              <span>Panel Admin</span>
            </a>
          <?php else: ?>
            <a class="btn btn-outline header-cta" href="<?= e(app_url('member.php')) ?>" aria-label="Buka Dashboard Member">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
              <span>Dashboard (<?= e(explode(' ', trim((string) $currentUser['name']))[0]) ?>)</span>
            </a>
          <?php endif; ?>
          <a class="btn btn-primary header-cta" href="<?= e(app_url('logout.php')) ?>?token=<?= rawurlencode(csrf_token()) ?>" aria-label="Keluar dari akun">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>
            </svg>
            <span>Keluar</span>
          </a>
        <?php else: ?>
          <a class="btn btn-outline header-cta" href="<?= e(app_url('auth.php')) ?>" aria-label="Masuk atau Daftar Akun">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
              <path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
            </svg>
            <span>Masuk / Daftar</span>
          </a>
          <a class="btn btn-primary header-cta" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20mengenai%20Jasa%20Legalitas%20Perusahaan." target="_blank" rel="noopener noreferrer" data-track-wa="Header Hubungi Kami" aria-label="Hubungi Kami via WhatsApp">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M12.03 2C6.51 2 2.04 6.47 2.04 11.99c0 1.76.46 3.48 1.33 5L2 22l5.15-1.35a9.94 9.94 0 004.88 1.28h.01c5.51 0 9.99-4.47 9.99-9.99A9.96 9.96 0 0012.03 2zm5.82 14.12c-.24.68-1.41 1.31-1.95 1.39-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.66-.62-2.92-1.26-4.83-4.21-4.98-4.4-.14-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
            </svg>
            <span>Hubungi Kami</span>
          </a>
        <?php endif; ?>

        <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="main-nav">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16"/>
          </svg>
        </button>
      </div>
    </div>
  </header>
    <?php
}

function render_cert_and_why_section(bool $showDetailLink = true): void
{
    ?>
    <section class="section section-soft" id="sertifikasi-keunggulan">
      <div class="container">
        <div class="section-heading center">
          <span class="eyebrow">Layanan Sertifikasi &amp; Keunggulan</span>
          <h2>Standar Terjaga, <span>Bisnis Berkembang</span>, Kepercayaan Meningkat</h2>
          <p>Selain pendirian badan usaha dan domisili kantor, Manda Grup Nusantara siap mendampingi standar mutu, keamanan pangan, dan sertifikasi usaha Anda.</p>
          <div class="gold-divider" aria-hidden="true"><span></span></div>
        </div>

        <div class="cert-showcase-grid">
          <!-- KOLOM KIRI: LAYANAN KAMI + KAMI SIAP MENDAMPINGI -->
          <div class="cert-left-col">
            <!-- 1. LAYANAN KAMI -->
            <div class="cert-panel-card">
              <div class="cert-pill-head cert-pill-maroon">
                <span class="cert-pill-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2"/>
                    <rect x="8" y="2" width="8" height="4" rx="1"/>
                    <path d="M9 12h6M9 16h4"/>
                  </svg>
                </span>
                <h3>LAYANAN KAMI</h3>
              </div>

              <ul class="cert-checklist-grid">
                <li>Izin Edar (P-IRT, MD/ML)</li>
                <li>Sertifikasi Halal</li>
                <li>HACCP &amp; ISO 22000</li>
                <li>SMKPO / CPerPOB</li>
                <li>GMP &amp; CPPOB</li>
                <li>Sertifikasi NKV</li>
                <li>Sertifikasi SLHS</li>
              </ul>

              <?php if ($showDetailLink): ?>
                <div class="cert-card-cta">
                  <a class="btn btn-primary btn-sm" href="<?= e(app_url('sertifikasi.php')) ?>">Lihat Detail Sertifikasi &rarr;</a>
                  <a class="btn btn-outline btn-sm" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20layanan%20Izin%20Edar%20%26%20Sertifikasi." target="_blank" rel="noopener noreferrer" data-track-wa="Layanan Sertifikasi Hubungi Kami" data-service-name="Sertifikasi & Izin Edar">Hubungi Kami</a>
                </div>
              <?php endif; ?>
            </div>

            <!-- 2. KAMI SIAP MENDAMPINGI -->
            <div class="cert-panel-card">
              <div class="cert-pill-head cert-pill-gold">
                <span class="cert-pill-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                  </svg>
                </span>
                <h3>KAMI SIAP MENDAMPINGI</h3>
              </div>

              <div class="sector-icons-grid">
                <div class="sector-item">
                  <div class="sector-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M3 9l1.5-5h15L21 9"/>
                      <path d="M3 9a3 3 0 006 0 3 3 0 006 0 3 3 0 006 0"/>
                      <path d="M5 12v8h14v-8M10 20v-5h4v5"/>
                    </svg>
                  </div>
                  <span>UMKM</span>
                </div>

                <div class="sector-item">
                  <div class="sector-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M6 8h12l-1.5 12h-9L6 8z"/>
                      <path d="M5 8h14M10 8l1-4h4"/>
                      <path d="M9 13h6"/>
                    </svg>
                  </div>
                  <span>Industri Makanan / Minuman</span>
                </div>

                <div class="sector-item">
                  <div class="sector-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M14 4l6 6-7.5 7.5a2 2 0 01-2.8 0L7 14.8 14 4z"/>
                      <path d="M7 14.8L3.5 18.3a1.5 1.5 0 002.1 2.1L9.1 17"/>
                      <circle cx="15" cy="9" r="1"/>
                    </svg>
                  </div>
                  <span>Rumah Potong</span>
                </div>

                <div class="sector-item">
                  <div class="sector-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M3 18h18M4 18a8 8 0 0116 0"/>
                      <path d="M12 10V7M10 7h4"/>
                    </svg>
                  </div>
                  <span>Catering, Hotel, Resto &amp; Cafe</span>
                </div>

                <div class="sector-item">
                  <div class="sector-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M3 10l9-6 9 6v10H3V10z"/>
                      <path d="M8 20v-7h8v7M8 16h8"/>
                    </svg>
                  </div>
                  <span>Gudang Distributor</span>
                </div>

                <div class="sector-item">
                  <div class="sector-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="12" cy="12" r="9"/>
                      <path d="M3 12h18M12 3a14 14 0 014 9 14 14 0 01-4 9 14 14 0 01-4-9 14 14 0 014-9z"/>
                    </svg>
                  </div>
                  <span>Importir &amp; Eksportir</span>
                </div>

                <div class="sector-item">
                  <div class="sector-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M12 21V11"/>
                      <path d="M12 13C7 13 4 9.5 4 5c4.5 0 8 2.5 8 8z"/>
                      <path d="M12 11c5 0 8-3 8-7-4.5 0-8 2.5-8 7z"/>
                    </svg>
                  </div>
                  <span>Industri Herbal</span>
                </div>
              </div>
            </div>
          </div>

          <!-- KOLOM KANAN: KENAPA MEMILIH KAMI -->
          <div class="why-choose-card">
            <h3 class="why-choose-title">KENAPA MEMILIH KAMI?</h3>
            <ul class="why-choose-list">
              <li>
                <span class="why-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                  </svg>
                </span>
                <div>
                  <strong>Tim Profesional</strong>
                  <span>Berpengalaman &amp; kompeten di bidangnya</span>
                </div>
              </li>

              <li>
                <span class="why-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <circle cx="12" cy="12" r="5"/>
                    <circle cx="12" cy="12" r="1.5"/>
                    <path d="M16 8l4-4"/>
                  </svg>
                </span>
                <div>
                  <strong>Laporan Akurat &amp; Tepat Waktu</strong>
                  <span>Data valid, keputusan lebih tepat</span>
                </div>
              </li>

              <li>
                <span class="why-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                  </svg>
                </span>
                <div>
                  <strong>Sistem Modern &amp; Aman</strong>
                  <span>Proses efisien, hasil terpercaya</span>
                </div>
              </li>

              <li>
                <span class="why-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
                  </svg>
                </span>
                <div>
                  <strong>Pelayanan Ramah &amp; Responsif</strong>
                  <span>Kami siap membantu setiap langkah Anda</span>
                </div>
              </li>

              <li>
                <span class="why-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="11" width="16" height="10" rx="2"/>
                    <path d="M8 11V7a4 4 0 018 0v4"/>
                    <circle cx="12" cy="16" r="1"/>
                  </svg>
                </span>
                <div>
                  <strong>Menjaga Kerahasiaan Data Klien</strong>
                  <span>Kepercayaan Anda adalah prioritas kami</span>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>
    <?php
}

function render_social_icons(string $extraClass = ''): void
{
    $icons = [
        'whatsapp' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.03 2C6.51 2 2.04 6.47 2.04 11.99c0 1.76.46 3.48 1.33 5L2 22l5.15-1.35a9.94 9.94 0 004.88 1.28h.01c5.51 0 9.99-4.47 9.99-9.99A9.96 9.96 0 0012.03 2zm5.82 14.12c-.24.68-1.41 1.31-1.95 1.39-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.66-.62-2.92-1.26-4.83-4.21-4.98-4.4-.14-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/></svg>',
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'tiktok' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64c.3 0 .59.04.88.13V9.4a6.33 6.33 0 00-1-.08A6.34 6.34 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1.04-.1z"/></svg>',
        'facebook' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
        'youtube' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33zM9.75 15.02V8.48l5.75 3.27-5.75 3.27z"/></svg>',
        'linkedin' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>',
    ];
    $links = social_media_links();
    ?>
    <div class="social-links <?= e($extraClass) ?>" aria-label="Media Sosial Manda Grup Nusantara">
      <?php foreach ($links as $item): ?>
        <?php $key = (string) ($item['key'] ?? ''); ?>
        <?php if (!isset($icons[$key])) { continue; } ?>
        <a
          class="social-link social-<?= e($key) ?>"
          href="<?= e((string) $item['url']) ?>"
          target="_blank"
          rel="noopener noreferrer"
          aria-label="<?= e((string) $item['label']) ?> Manda Grup Nusantara"
          title="<?= e((string) $item['label']) ?>"
          <?= $key === 'whatsapp' ? 'data-track-wa="Footer Icon WhatsApp"' : '' ?>
        >
          <?= $icons[$key] ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php
}

function render_site_footer(): void
{
    ?>
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-about">
          <div class="footer-brand-box">
            <img src="<?= e(asset_url('logo-manda.svg')) ?>" alt="Manda Grup Nusantara" width="170" height="44">
          </div>
          <p>
            <strong>Manda Grup Nusantara</strong> — Solusi Legalitas &amp; Perizinan Usaha untuk Masa Depan Bisnis Anda. Mudah, Cepat &amp; Profesional!
          </p>
          <div class="footer-social-wrap">
            <span class="footer-social-label">Ikuti Kami:</span>
            <?php render_social_icons(); ?>
          </div>
        </div>

        <div>
          <h4>Pendirian Badan Usaha</h4>
          <ul class="footer-links">
            <li><a href="<?= e(app_url('pendirian.php')) ?>#card-pt-perorangan">PT Perorangan — Rp 500.000</a></li>
            <li><a href="<?= e(app_url('pendirian.php')) ?>#card-pt-badan">PT Badan — Rp 5.000.000</a></li>
            <li><a href="<?= e(app_url('pendirian.php')) ?>#card-cv">CV — Rp 4.000.000</a></li>
            <li><a href="<?= e(app_url('pendirian.php')) ?>#card-koperasi">Koperasi — Rp 7.000.000</a></li>
            <li><a href="<?= e(app_url('pendirian.php')) ?>#card-yayasan">Yayasan — Rp 5.000.000</a></li>
            <li><a href="<?= e(app_url('pendirian.php')) ?>#card-pt-pma">PT PMA — Rp 14.000.000</a></li>
          </ul>
        </div>

        <div>
          <h4>Halaman Layanan</h4>
          <ul class="footer-links">
            <li><a href="<?= e(app_url('virtual_office.php')) ?>">Virtual Office &amp; Ruangan Kantor</a></li>
            <li><a href="<?= e(app_url('perubahan_akta.php')) ?>">Perubahan Akta &amp; RUPS</a></li>
            <li><a href="<?= e(app_url('sertifikasi.php')) ?>">Sertifikasi &amp; Izin Edar</a></li>
            <li><a href="<?= e(app_url('persyaratan.php')) ?>">Syarat Pengurusan</a></li>
            <li><a href="<?= e(app_url('kbli.php')) ?>">Cek KBLI Resmi OSS</a></li>
            <li><a href="<?= e(app_url('faq.php')) ?>">FAQ &amp; Konsultasi</a></li>
            <li><a href="<?= e(app_url('auth.php')) ?>">Login / Daftar Member</a></li>
          </ul>
        </div>

        <div>
          <h4>Hubungi Kami</h4>
          <ul class="footer-contact-list">
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.12.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0122 16.92z"/>
              </svg>
              <a href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20legalitas%20perusahaan." target="_blank" rel="noopener noreferrer" data-track-wa="Footer Hubungi Kami" style="color:#fff; font-weight:700;"><?= e(WA_ADMIN_DISPLAY) ?></a>
            </li>
            <li>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 6v6l4 2"/>
              </svg>
              <span>Proses Cepat &middot; Mudah &amp; Praktis &middot; Gratis Konsultasi</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> Manda Grup Nusantara. Seluruh hak cipta dilindungi.</span>
        <span>Jasa Legalitas Perusahaan — Solusi Tepat, Legalitas Lengkap, Bisnis Makin Mantap!</span>
      </div>
    </div>
  </footer>

  <a class="floating-wa" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20Jasa%20Legalitas%20Perusahaan." target="_blank" rel="noopener noreferrer" data-track-wa="Tombol Floating Hubungi Kami" aria-label="Hubungi Kami via WhatsApp (081222568883)">
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12.03 2C6.51 2 2.04 6.47 2.04 11.99c0 1.76.46 3.48 1.33 5L2 22l5.15-1.35a9.94 9.94 0 004.88 1.28h.01c5.51 0 9.99-4.47 9.99-9.99A9.96 9.96 0 0012.03 2zm5.82 14.12c-.24.68-1.41 1.31-1.95 1.39-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.66-.62-2.92-1.26-4.83-4.21-4.98-4.4-.14-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
    </svg>
    <span>Hubungi Kami</span>
  </a>

  <div class="toast" id="copy-toast" role="status" aria-live="polite"></div>
    <?php
}

function render_portal_footer(): void
{
    ?>
  <footer class="site-footer portal-footer">
    <div class="container">
      <div class="portal-footer-inner">
        <div class="portal-footer-copy">
          <strong>Manda Grup Nusantara</strong>
          <span>&copy; <?= date('Y') ?> Seluruh hak cipta dilindungi &middot; Hubungi Kami: <?= e(WA_ADMIN_DISPLAY) ?></span>
        </div>
        <div class="portal-footer-social">
          <span class="footer-social-label">Media Sosial:</span>
          <?php render_social_icons(); ?>
        </div>
      </div>
    </div>
  </footer>
    <?php
}
