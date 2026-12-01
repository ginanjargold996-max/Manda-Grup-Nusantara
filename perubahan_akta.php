<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('perubahan_akta', 'service', 'visit_perubahan_akta', 'Membuka halaman Perubahan Akta & RUPS', 'perubahan_akta.php', $currentUser);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perubahan Akta CV/PT, RUPS Luar Biasa &amp; RUPS Laporan Tahunan AHU | Manda Grup Nusantara</title>
  <meta name="description" content="Layanan Perubahan Akta CV Rp 4.500.000, Perubahan Akta PT, RUPS Luar Biasa, dan RUPS Laporan Tahunan AHU mulai Rp 4.500.000. Hubungi Kami: 0812-2256-8883.">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>
<body data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="perubahan_akta.php">
  <a class="skip-link" href="#konten-utama">Lewati ke layanan Perubahan Akta &amp; RUPS</a>

  <?php render_site_header('perubahan_akta', $currentUser); ?>

  <main id="konten-utama">
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Layanan Korporasi Lanjutan</span>
        <h1>Perubahan Akta, RUPS Luar Biasa &amp; <span>RUPS Laporan Tahunan AHU</span></h1>
        <p>Pendampingan pembaruan anggaran dasar, perubahan data perseroan maupun CV, serta pelaporan keputusan rapat resmi pada sistem AHU Kemenkumham RI.</p>
        <div class="page-hero-links">
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('persyaratan.php')) ?>?tab=akta-rups">Lihat Syarat Perubahan Akta &amp; RUPS</a>
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('kbli.php')) ?>">Cek Perubahan KBLI OSS</a>
        </div>
      </div>
    </section>

    <section class="section section-white" id="perubahan-akta">
      <div class="container">
        <div class="corporate-banner">
          <div class="corporate-banner-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2"/>
              <rect x="8" y="2" width="8" height="4" rx="1"/>
              <path d="M9 14l2 2 4-4"/>
            </svg>
          </div>
          <div>
            <span class="corporate-banner-label">Start From Rp 4.500.000</span>
            <h3>Perubahan Akta, RUPS Luar Biasa, dan RUPS Laporan Tahunan AHU</h3>
            <p>Konsultasikan agenda perubahan anggaran dasar CV/PT maupun pengesahan RUPS bersama tim kami.</p>
          </div>
          <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20mengenai%20Perubahan%20Akta%20%2F%20RUPS." target="_blank" rel="noopener noreferrer" data-track-wa="Banner Perubahan Akta">
            Hubungi Kami
          </a>
        </div>

        <div class="grid-2">
          <article class="package-card" id="card-perubahan-cv">
            <span class="package-badge">Perubahan CV</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 20h9"/>
                  <path d="M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/>
                </svg>
              </div>
              <span class="package-category">Layanan Perubahan</span>
              <h3>Akta Perubahan CV</h3>
              <p class="package-desc">Pembaruan Akta CV melalui Notaris dan pencatatan perubahan resmi pada sistem SABU / AHU Kemenkumham RI.</p>
              <div class="package-price">
                <span>Rp</span><strong>4.500.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Cakupan</h4>
              <ul class="check-list">
                <li>Perubahan susunan Sekutu Aktif / Sekutu Pasif</li>
                <li>Perubahan modal usaha atau ketentuan persekutuan</li>
                <li>Penambahan atau penyesuaian kode KBLI bidang usaha</li>
                <li>Perubahan nama atau kedudukan alamat CV</li>
                <li>Akta Perubahan Notaris &amp; SKT AHU Kemenkumham</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20mengurus%20Akta%20Perubahan%20CV%20(Rp%204.500.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Kartu Akta Perubahan CV" data-service-name="Akta Perubahan CV">
                Hubungi Kami
              </a>
            </div>
          </article>

          <article class="package-card is-featured" id="card-rups-pt">
            <span class="package-badge">Korporasi PT</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
              </div>
              <span class="package-category">Start From Rp 4.500.000</span>
              <h3>Perubahan Akta &amp; RUPS PT</h3>
              <p class="package-desc">Pengurusan Perubahan Akta PT, RUPS Luar Biasa, serta RUPS Laporan Tahunan AHU agar keputusan pemegang saham sah secara hukum.</p>
              <div class="package-price">
                <span>Mulai Rp</span><strong>4.500.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Cakupan</h4>
              <ul class="check-list">
                <li>RUPS Laporan Tahunan AHU &amp; pengesahan kinerja tahunan</li>
                <li>RUPS Luar Biasa (keputusan strategis di luar jadwal tahunan)</li>
                <li>Pergantian Direksi, Komisaris, atau peralihan/jual-beli saham</li>
                <li>Peningkatan modal perseroan, perubahan KBLI, nama, atau alamat</li>
                <li>Akta Pernyataan Keputusan Rapat (PKR) &amp; SK/SP AHU Kemenkumham</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20Perubahan%20Akta%20%2F%20RUPS%20PT." target="_blank" rel="noopener noreferrer" data-track-wa="Kartu RUPS PT" data-service-name="Perubahan Akta & RUPS PT">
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
