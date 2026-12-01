<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('home', 'page', 'visit_landing', 'Membuka halaman Beranda Manda Grup Nusantara', 'index.php', $currentUser);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jasa Legalitas Perusahaan | Manda Grup Nusantara — Mulai Rp 500.000</title>
  <meta name="description" content="Manda Grup Nusantara melayani Jasa Pendirian PT Perorangan Rp 500.000, PT Badan Rp 5.000.000, CV Rp 4.000.000, Koperasi Rp 7.000.000, Yayasan Rp 5.000.000, PT PMA Rp 14.000.000, Virtual Office Rp 3.500.000/thn, Sewa Ruangan Kantor, Perubahan Akta &amp; RUPS, serta Cek KBLI Resmi OSS. Hubungi Kami: 0812-2256-8883.">
  <meta name="author" content="Manda Grup Nusantara">
  <meta name="theme-color" content="#6e1b1e">

  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:title" content="Jasa Legalitas Perusahaan — Manda Grup Nusantara">
  <meta property="og:description" content="Solusi Legalitas &amp; Perizinan Usaha untuk Masa Depan Bisnis Anda! Pendirian PT, CV, Koperasi, Yayasan, PT PMA, Virtual Office, Perubahan Akta &amp; RUPS, serta Cek KBLI OSS.">
  <meta property="og:image" content="<?= e(app_url('hero-manda.jpg')) ?>">

  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "Manda Grup Nusantara",
    "description": "Jasa Pendirian PT Perorangan, PT Badan, CV, Koperasi, Yayasan, PT PMA, Virtual Office, Sewa Ruangan Kantor, Perubahan Akta, serta RUPS Luar Biasa & RUPS Laporan Tahunan AHU.",
    "telephone": "+6281222568883",
    "priceRange": "Rp 500.000 - Rp 14.000.000",
    "areaServed": "ID"
  }
  </script>
</head>
<body data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="index.php">
  <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

  <?php render_site_header('index', $currentUser); ?>

  <main id="konten-utama">
    <!-- ==================== HERO SECTION ==================== -->
    <section class="hero" id="beranda">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-content">
            <span class="eyebrow">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <path d="M9 12l2 2 4-4"/>
              </svg>
              Manda Grup Nusantara
            </span>

            <h1 class="hero-title">
              <span class="maroon-text">Jasa Legalitas</span>
              Perusahaan
            </h1>

            <div class="hero-tagline">
              Solusi Tepat, Legalitas Lengkap, Bisnis Makin Mantap!
            </div>

            <p class="hero-desc">
              Solusi legalitas &amp; perizinan usaha untuk masa depan bisnis Anda. Kami melayani pendirian <strong>PT Perorangan, PT Badan, CV, Koperasi, Yayasan, PT PMA</strong>, layanan <strong>Virtual Office &amp; Sewa Ruangan Kantor</strong>, hingga <strong>Perubahan Akta &amp; RUPS</strong> dengan mudah, cepat, dan profesional.
            </p>

            <div class="hero-price-box">
              <span>Pendirian resmi mulai dari</span>
              <strong>Rp 500.000</strong>
              <small>Gratis Konsultasi</small>
            </div>

            <div class="hero-actions">
              <a class="btn btn-whatsapp" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20gratis%20mengenai%20Jasa%20Legalitas%20Perusahaan." target="_blank" rel="noopener noreferrer" data-track-wa="Hero Hubungi Kami">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M12.03 2C6.51 2 2.04 6.47 2.04 11.99c0 1.76.46 3.48 1.33 5L2 22l5.15-1.35a9.94 9.94 0 004.88 1.28h.01c5.51 0 9.99-4.47 9.99-9.99A9.96 9.96 0 0012.03 2zm5.82 14.12c-.24.68-1.41 1.31-1.95 1.39-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.66-.62-2.92-1.26-4.83-4.21-4.98-4.4-.14-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
                </svg>
                Hubungi Kami
              </a>
              <a class="btn btn-primary" href="<?= e(app_url('pendirian.php')) ?>">
                Lihat Daftar Harga
              </a>
              <a class="btn btn-outline" href="<?= e(app_url('kbli.php')) ?>">
                Cek KBLI OSS
              </a>
            </div>

            <div class="hero-contact-strip">
              <span>Hubungi Kami: <strong><?= e(WA_ADMIN_DISPLAY) ?></strong></span>
              <button type="button" class="copy-phone-btn" data-copy-phone aria-label="Salin nomor telepon 081222568883">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="9" y="9" width="13" height="13" rx="2"/>
                  <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                </svg>
                Salin Nomor
              </button>
            </div>
          </div>

          <div class="hero-visual">
            <div class="brochure-frame">
              <div class="hero-poster-card">
                <img src="<?= e(asset_url('hero-manda.jpg')) ?>" alt="Manda Grup Nusantara — Jasa Pendirian PT, CV, Yayasan, Koperasi dan Legalitas Lainnya" width="500" height="500" fetchpriority="high">
              </div>
            </div>
          </div>
        </div>

        <div class="pillars-bar" aria-label="Keunggulan Utama Manda Grup Nusantara">
          <div class="pillar-item">
            <div class="pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="13" r="8"/>
                <path d="M12 9v4l2.5 2.5M9 2h6M12 2v3"/>
              </svg>
            </div>
            <div>
              <strong>PROSES CEPAT</strong>
              <span>Pengurusan responsif &amp; terpantau hingga dokumen resmi terbit</span>
            </div>
          </div>

          <div class="pillar-item">
            <div class="pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 9V5a3 3 0 00-3-3l-4 9v11h11.28a2 2 0 002-1.7l1.38-9a2 2 0 00-2-2.3zM7 22H4a2 2 0 01-2-2v-7a2 2 0 012-2h3"/>
              </svg>
            </div>
            <div>
              <strong>MUDAH &amp; PRAKTIS</strong>
              <span>Pengurusan dibantu penuh oleh tim kami dari awal hingga tuntas</span>
            </div>
          </div>

          <div class="pillar-item">
            <div class="pillar-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/>
                <path d="M8 11h8M8 15h5"/>
              </svg>
            </div>
            <div>
              <strong>GRATIS KONSULTASI</strong>
              <span>Diskusikan pemilihan badan usaha &amp; KBLI terbaik bersama tim kami</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== RINGKASAN BIAYA LAYANAN ==================== -->
    <section class="section section-white">
      <div class="container">
        <div class="section-heading center">
          <span class="eyebrow">Ringkasan Biaya Resmi</span>
          <h2>Daftar Harga <span>Layanan Utama</span></h2>
          <p>Klik salah satu layanan di bawah ini untuk membuka halaman rincian paket, cakupan, dan syarat pengurusannya.</p>
          <div class="gold-divider" aria-hidden="true"><span></span></div>
        </div>

        <div class="quick-board" aria-label="Ringkasan Cepat Daftar Harga">
          <div class="quick-board-title">Ringkasan Biaya Layanan — Manda Grup Nusantara</div>
          <div class="quick-rows">
            <a class="quick-row" href="<?= e(app_url('pendirian.php')) ?>#card-pt-perorangan" data-service-name="Jasa Pendirian PT Perorangan">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M17 11l2 2 4-4"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Jasa Pendirian</small>
                <strong>PT PERORANGAN</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>500.000</strong>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('pendirian.php')) ?>#card-pt-badan" data-service-name="Jasa Pendirian PT Badan">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="4" y="2" width="16" height="20" rx="2"/>
                  <path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Jasa Pendirian</small>
                <strong>PT BADAN</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>5.000.000</strong>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('pendirian.php')) ?>#card-cv" data-service-name="Jasa Pendirian CV">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                  <path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Jasa Pendirian</small>
                <strong>CV</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>4.000.000</strong>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('pendirian.php')) ?>#card-koperasi" data-service-name="Jasa Pendirian Koperasi">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Jasa Pendirian</small>
                <strong>KOPERASI</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>7.000.000</strong>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('pendirian.php')) ?>#card-yayasan" data-service-name="Jasa Pendirian Yayasan">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                  <path d="M12 17.5s-3.5-2.2-3.5-4.4a2 2 0 013.5-1.3 2 2 0 013.5 1.3c0 2.2-3.5 4.4-3.5 4.4z"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Jasa Pendirian</small>
                <strong>YAYASAN</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>5.000.000</strong>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('pendirian.php')) ?>#card-pt-pma" data-service-name="Jasa Pendirian PT PMA">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"/>
                  <path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Jasa Pendirian</small>
                <strong>PT PMA</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>14.000.000</strong>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('virtual_office.php')) ?>#card-virtual-office" data-service-name="Virtual Office (1 Tahun)">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                  <circle cx="12" cy="10" r="3"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Layanan Domisili (1 Tahun)</small>
                <strong>VIRTUAL OFFICE</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>3.500.000</strong><small style="font-size:11px;font-weight:700;">/thn</small>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('virtual_office.php')) ?>#card-sewa-kantor" data-service-name="Sewa Office / Ruangan Kantor">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="3" width="18" height="18" rx="2"/>
                  <path d="M3 9h18M9 21V9"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Sewa Office / Per Bulan</small>
                <strong>RUANGAN KANTOR</strong>
              </div>
              <div class="quick-row-price">
                <span>Rp</span><strong>4.500.000</strong><small style="font-size:11px;font-weight:700;">/bln</small>
              </div>
            </a>

            <a class="quick-row" href="<?= e(app_url('perubahan_akta.php')) ?>" data-service-name="Perubahan Akta & RUPS PT">
              <div class="quick-row-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2"/>
                  <rect x="8" y="2" width="8" height="4" rx="1"/>
                  <path d="M9 14l2 2 4-4"/>
                </svg>
              </div>
              <div class="quick-row-name">
                <small>Perubahan CV, PT &amp; AHU</small>
                <strong>PERUBAHAN AKTA &amp; RUPS</strong>
              </div>
              <div class="quick-row-price">
                <span>Mulai Rp</span><strong>4.500.000</strong>
              </div>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== LAYANAN SERTIFIKASI, SEKTOR & KENAPA MEMILIH KAMI ==================== -->
    <?php render_cert_and_why_section(true); ?>

    <!-- ==================== JELAJAHI SEMUA HALAMAN LAYANAN ==================== -->
    <section class="section section-white">
      <div class="container">
        <div class="section-heading center">
          <span class="eyebrow">Menu Layanan Lengkap</span>
          <h2>Jelajahi Layanan <span>Per Kategori</span></h2>
          <p>Setiap layanan kami sediakan pada halaman khusus agar informasi harga, cakupan, syarat, hingga pengecekan KBLI OSS lebih mudah dibaca.</p>
          <div class="gold-divider" aria-hidden="true"><span></span></div>
        </div>

        <div class="packages-grid">
          <article class="info-card hub-card">
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4" y="2" width="16" height="20" rx="2"/>
                <path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01"/>
              </svg>
            </div>
            <h3>Pendirian Badan Usaha</h3>
            <p>Rincian lengkap 6 paket pendirian: PT Perorangan, PT Badan, CV, Koperasi (Nomor Koperasi Terdaftar), Yayasan, dan PT PMA.</p>
            <a class="btn btn-primary" href="<?= e(app_url('pendirian.php')) ?>">Buka Halaman Pendirian &rarr;</a>
          </article>

          <article class="info-card hub-card">
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                <circle cx="12" cy="10" r="3"/>
              </svg>
            </div>
            <h3>Virtual Office &amp; Ruangan Kantor</h3>
            <p>Paket Virtual Office 1 Tahun (Rp 3,5 Juta) berzonasi RDTR + ruang meeting 8 jam/bulan, serta Sewa Ruangan Kantor fisik (Rp 4,5 Juta/bulan).</p>
            <a class="btn btn-primary" href="<?= e(app_url('virtual_office.php')) ?>">Buka Halaman Virtual Office &rarr;</a>
          </article>

          <article class="info-card hub-card">
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/>
              </svg>
            </div>
            <h3>Perubahan Akta &amp; RUPS</h3>
            <p>Akta Perubahan CV (Rp 4,5 Juta), Perubahan Akta PT, RUPS Luar Biasa, serta RUPS Laporan Tahunan AHU mulai Rp 4,5 Juta.</p>
            <a class="btn btn-primary" href="<?= e(app_url('perubahan_akta.php')) ?>">Buka Halaman Perubahan Akta &rarr;</a>
          </article>

          <article class="info-card hub-card">
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                <path d="M14 2v6h6M9 15l2 2 4-4"/>
              </svg>
            </div>
            <h3>Syarat Pengurusan</h3>
            <p>Daftar lengkap dokumen persyaratan untuk PT Perorangan, PT Badan, CV, Koperasi, Yayasan, PT PMA, Virtual Office, hingga RUPS.</p>
            <a class="btn btn-outline" href="<?= e(app_url('persyaratan.php')) ?>">Lihat Syarat Pengurusan &rarr;</a>
          </article>

          <article class="info-card hub-card">
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/>
                <path d="M21 21l-4.35-4.35"/>
              </svg>
            </div>
            <h3>Cek KBLI Resmi OSS</h3>
            <p>Cari kode KBLI 2025 &amp; 2020 tersinkron real-time dengan OSS (oss.go.id), cek tingkat risiko usaha, perizinan, dan konversi kode.</p>
            <a class="btn btn-outline" href="<?= e(app_url('kbli.php')) ?>">Buka Pencarian KBLI OSS &rarr;</a>
          </article>

          <article class="info-card hub-card">
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9.09 9a3 3 0 015.83 1c0 2-3 3-3 3M12 17h.01"/>
              </svg>
            </div>
            <h3>FAQ &amp; Konsultasi Cepat</h3>
            <p>Jawaban atas pertanyaan umum seputar pendirian badan usaha, alur pengurusan, serta formulir simulasi konsultasi WhatsApp.</p>
            <a class="btn btn-outline" href="<?= e(app_url('faq.php')) ?>">Buka Halaman FAQ &amp; Konsultasi &rarr;</a>
          </article>
        </div>
      </div>
    </section>
  </main>

  <?php render_site_footer(); ?>

  <script src="<?= e(asset_url('main.js')) ?>" defer></script>
</body>
</html>
