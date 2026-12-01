<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('virtual_office', 'service', 'visit_virtual_office', 'Membuka halaman Virtual Office & Sewa Ruangan Kantor', 'virtual_office.php', $currentUser);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Virtual Office 1 Tahun (Rp 3,5 Jt) &amp; Sewa Ruangan Kantor | Manda Grup Nusantara</title>
  <meta name="description" content="Layanan Virtual Office 1 Tahun Rp 3.500.000 sudah RDTR, ruang meeting 8 jam/bulan, penerimaan dokumen, survey, dokumen sewa &amp; OSS. Tersedia juga Sewa Ruangan Kantor Rp 4.500.000/bulan.">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>
<body data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="virtual_office.php">
  <a class="skip-link" href="#konten-utama">Lewati ke paket Virtual Office</a>

  <?php render_site_header('virtual_office', $currentUser); ?>

  <main id="konten-utama">
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Domisili &amp; Ruang Kantor</span>
        <h1>Virtual Office &amp; <span>Sewa Ruangan Kantor</span></h1>
        <p>Solusi alamat bisnis strategis yang sudah sesuai zonasi RDTR serta ruang kantor fisik profesional lengkap dengan dokumen sewa untuk kelancaran perizinan OSS perusahaan Anda.</p>
        <div class="page-hero-links">
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('persyaratan.php')) ?>?tab=virtual-office">Syarat Virtual Office &amp; Kantor</a>
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('pendirian.php')) ?>">Lihat Paket Pendirian PT / CV</a>
        </div>
      </div>
    </section>

    <section class="section section-white" id="virtual-office">
      <div class="container">
        <div class="grid-2">
          <!-- Virtual Office 1 Tahun -->
          <article class="package-card is-featured" id="card-virtual-office">
            <span class="package-badge">Kontrak 1 Tahun</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                  <circle cx="12" cy="10" r="3"/>
                </svg>
              </div>
              <span class="package-category">Layanan Alamat Bisnis</span>
              <h3>Virtual Office (1 Tahun)</h3>
              <p class="package-desc">Alamat bisnis resmi berzonasi RDTR lengkap dengan penerimaan dokumen, dan kelengkapan berkas OSS.</p>
              <div class="package-price">
                <span>Rp</span><strong>3.500.000</strong><small style="font-size:13px; color:var(--text-muted); font-weight:600;">/ tahun</small>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Penggunaan Alamat Bisnis</li>
                <li>Layanan Penerimaan Dokumen</li>
                <li>Layanan Survey</li>
                <li>Lokasi Sudah RDTR</li>
                <li>Dapat Dokumen Sewa</li>
                <li>Dapat Dokumen untuk Pengurusan OSS</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20layanan%20Virtual%20Office%201%20Tahun%20(Rp%203.500.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket Virtual Office" data-service-name="Virtual Office (1 Tahun)">
                Hubungi Kami
              </a>
            </div>
          </article>

          <!-- Sewa Office / Ruangan Kantor -->
          <article class="package-card" id="card-sewa-kantor">
            <span class="package-badge">Ruang Fisik</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="4" y="2" width="16" height="20" rx="2"/>
                  <path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>
                </svg>
              </div>
              <span class="package-category">Kantor Operasional</span>
              <h3>Sewa Office / Ruangan Kantor</h3>
              <p class="package-desc">Ruangan kantor fisik eksklusif siap pakai untuk aktivitas operasional harian tim Anda di lokasi strategis sesuai RDTR.</p>
              <div class="package-price">
                <span>Rp</span><strong>4.500.000</strong><small style="font-size:13px; color:var(--text-muted); font-weight:600;">/ bulan</small>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Ruangan Kantor Fisik Siap Pakai</li>
                <li>Penggunaan Alamat Bisnis Resmi</li>
                <li>Layanan Ruang Meeting 8 Jam / Bulan</li>
                <li>Layanan Penerimaan Dokumen &amp; Surat</li>
                <li>Layanan Survey Lokasi</li>
                <li>Layanan Ruang Meeting 8 Jam / Bulan</li>
                <li>Lokasi Sudah RDTR</li>
                <li>Dapat Dokumen Sewa</li>
                <li>Dapat Dokumen untuk Pengurusan OSS</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20Sewa%20Office%20Ruangan%20Kantor%20(Rp%204.500.000%20per%20bulan)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket Sewa Ruangan Kantor" data-service-name="Sewa Office / Ruangan Kantor">
                Hubungi Kami
              </a>
            </div>
          </article>
        </div>
      </div>
    </section>
  </main>

  <?php render_site_footer(); ?>

  <script src="<?= e(asset_url('main.js')) ?>" defer></script>
</body>
</html>
