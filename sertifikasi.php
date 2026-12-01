<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('sertifikasi', 'service', 'visit_sertifikasi', 'Membuka halaman Layanan Sertifikasi & Izin Edar', 'sertifikasi.php', $currentUser);

$certServices = [
    [
        'title' => 'Izin Edar (P-IRT, MD/ML)',
        'badge' => 'BPOM & Dinkes',
        'desc' => 'Pendampingan lengkap penerbitan izin edar pangan olahan skala industri rumah tangga (SPP-IRT) maupun BPOM MD (dalam negeri) & ML (impor).',
        'wa' => 'Izin Edar (P-IRT, MD/ML)',
    ],
    [
        'title' => 'Sertifikasi Halal',
        'badge' => 'BPJPH Resmi',
        'desc' => 'Pengurusan sertifikat halal BPJPH (jalur reguler maupun self-declare) meliputi pendampingan SJPH, audit bahan, hingga sertifikat terbit.',
        'wa' => 'Sertifikasi Halal',
    ],
    [
        'title' => 'HACCP & ISO 22000',
        'badge' => 'Keamanan Pangan',
        'desc' => 'Penyusunan dokumen dan sertifikasi sistem manajemen keamanan pangan standar internasional HACCP dan ISO 22000 untuk pasar lokal & ekspor.',
        'wa' => 'HACCP & ISO 22000',
    ],
    [
        'title' => 'SMKPO / CPerPOB',
        'badge' => 'Distribusi Pangan',
        'desc' => 'Pendampingan penerapan Sistem Manajemen Keamanan Pangan Olahan (SMKPO) dan Cara Peredaran Pangan Olahan yang Baik bagi distributor & ritel.',
        'wa' => 'SMKPO / CPerPOB',
    ],
    [
        'title' => 'GMP & CPPOB',
        'badge' => 'Standar Produksi',
        'desc' => 'Penerapan Good Manufacturing Practices (GMP) dan Cara Produksi Pangan Olahan yang Baik (CPPOB) untuk kelayakan sarana produksi.',
        'wa' => 'GMP & CPPOB',
    ],
    [
        'title' => 'Sertifikasi NKV',
        'badge' => 'Produk Hewan',
        'desc' => 'Pengurusan Nomor Kontrol Veteriner (NKV) sebagai jaminan higiene & sanitasi unit usaha produk hewan (RPH/RPU, gudang dingin, pengolahan).',
        'wa' => 'Sertifikasi NKV',
    ],
    [
        'title' => 'Sertifikasi SLHS',
        'badge' => 'Higiene Sanitasi',
        'desc' => 'Pendampingan Sertifikat Laik Higiene Sanitasi (SLHS) untuk restoran, kafe, jasa boga/catering, dapur hotel, dan usaha pangan siap saji.',
        'wa' => 'Sertifikasi SLHS',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Izin Edar (P-IRT, MD/ML), Sertifikasi Halal, HACCP, ISO 22000, NKV &amp; SLHS | Manda Grup Nusantara</title>
  <meta name="description" content="Layanan pengurusan Izin Edar (P-IRT, MD/ML), Sertifikasi Halal, HACCP &amp; ISO 22000, SMKPO/CPerPOB, GMP &amp; CPPOB, Sertifikasi NKV, dan Sertifikasi SLHS untuk UMKM hingga industri besar.">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>
<body data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="sertifikasi.php">
  <a class="skip-link" href="#konten-utama">Lewati ke layanan sertifikasi</a>

  <?php render_site_header('sertifikasi', $currentUser); ?>

  <main id="konten-utama">
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Standar Mutu, Keamanan &amp; Kehalalan</span>
        <h1>Layanan <span>Sertifikasi &amp; Izin Edar</span></h1>
        <p>Tingkatkan standar mutu, keamanan pangan, dan kepercayaan pasar bisnis Anda melalui pendampingan perizinan edar dan sertifikasi resmi bersama tim profesional Manda Grup Nusantara.</p>
        <div class="page-hero-links">
          <a class="btn btn-primary btn-sm" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20layanan%20Sertifikasi%20%26%20Izin%20Edar." target="_blank" rel="noopener noreferrer" data-track-wa="Hero Sertifikasi Hubungi Kami" data-service-name="Sertifikasi & Izin Edar">Hubungi Kami</a>
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('pendirian.php')) ?>">Lihat Paket Pendirian Usaha</a>
        </div>
      </div>
    </section>

    <?php render_cert_and_why_section(false); ?>

    <section class="section section-white" id="daftar-sertifikasi">
      <div class="container">
        <div class="section-heading center">
          <span class="eyebrow">Rincian Pendampingan</span>
          <h2>7 Layanan <span>Sertifikasi &amp; Perizinan Produk</span></h2>
          <p>Konsultasikan kebutuhan izin edar dan standar mutu produk Anda bersama tim ahli kami untuk estimasi biaya dan alur terbaik.</p>
          <div class="gold-divider" aria-hidden="true"><span></span></div>
        </div>

        <div class="packages-grid">
          <?php foreach ($certServices as $srv): ?>
            <article class="package-card">
              <span class="package-badge"><?= e($srv['badge']) ?></span>
              <div class="package-head">
                <div class="package-icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                  </svg>
                </div>
                <span class="package-category">Layanan Sertifikasi</span>
                <h3><?= e($srv['title']) ?></h3>
                <p class="package-desc" style="margin-bottom:0;"><?= e($srv['desc']) ?></p>
              </div>
              <div class="package-foot" style="padding-top:20px;">
                <a
                  class="btn btn-primary"
                  href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=<?= rawurlencode('Halo Manda Grup Nusantara, saya ingin konsultasi pengurusan ' . $srv['wa'] . '.') ?>"
                  target="_blank"
                  rel="noopener noreferrer"
                  data-track-wa="Sertifikasi <?= e($srv['wa']) ?>"
                  data-service-name="Sertifikasi & Izin Edar"
                >
                  Hubungi Kami
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <?php render_site_footer(); ?>

  <script src="<?= e(asset_url('main.js')) ?>" defer></script>
</body>
</html>
