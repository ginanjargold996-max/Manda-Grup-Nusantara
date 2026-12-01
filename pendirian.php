<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('pendirian', 'service', 'visit_pendirian', 'Membuka halaman Daftar Harga Pendirian Badan Usaha', 'pendirian.php', $currentUser);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jasa Pendirian PT, CV, Koperasi, Yayasan &amp; PT PMA | Manda Grup Nusantara</title>
  <meta name="description" content="Daftar harga resmi jasa pendirian PT Perorangan Rp 500.000, PT Badan Rp 5.000.000, CV Rp 4.000.000, Koperasi Rp 7.000.000, Yayasan Rp 5.000.000, dan PT PMA Rp 14.000.000.">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>
<body data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="pendirian.php">
  <a class="skip-link" href="#konten-utama">Lewati ke daftar paket pendirian</a>

  <?php render_site_header('pendirian', $currentUser); ?>

  <main id="konten-utama">
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Paket &amp; Biaya Resmi</span>
        <h1>Daftar Harga <span>Pendirian Badan Usaha</span></h1>
        <p>Pilih jenis badan usaha yang sesuai dengan skala, struktur kepemilikan, dan tujuan bisnis Anda. Seluruh pengurusan dibantu penuh hingga dokumen legalitas &amp; akun OSS/Coretax terbit.</p>
        <div class="page-hero-links">
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('persyaratan.php')) ?>">Lihat Syarat Pengurusan</a>
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('kbli.php')) ?>">Cek Kode KBLI OSS</a>
        </div>
      </div>
    </section>

    <section class="section section-white" id="layanan">
      <div class="container">
        <div class="packages-grid">
          <!-- 1. PT Perorangan -->
          <article class="package-card" id="card-pt-perorangan">
            <span class="package-badge">Solusi UMKM</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M17 11l2 2 4-4"/>
                </svg>
              </div>
              <span class="package-category">Jasa Pendirian</span>
              <h3>PT Perorangan</h3>
              <p class="package-desc">Badan hukum Perseroan Terbatas khusus UMK yang didirikan oleh 1 orang pendiri (tanpa akta fisik, logo, dan cap).</p>
              <div class="package-price">
                <span>Rp</span><strong>500.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Surat Pernyataan</li>
                <li>SK Terdaftar</li>
                <li>NPWP Perusahaan</li>
                <li>NIB</li>
                <li>Akun OSS</li>
                <li>Akun Coretax</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20mengurus%20Jasa%20Pendirian%20PT%20Perorangan%20(Rp%20500.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket PT Perorangan" data-service-name="Jasa Pendirian PT Perorangan">
                Hubungi Kami
              </a>
              <a class="btn btn-outline" href="<?= e(app_url('persyaratan.php')) ?>?tab=pt-perorangan">
                Lihat Syarat PT Perorangan
              </a>
            </div>
          </article>

          <!-- 2. PT Badan (Featured) -->
          <article class="package-card is-featured" id="card-pt-badan">
            <span class="package-badge">Pilihan Populer</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="4" y="2" width="16" height="20" rx="2"/>
                  <path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>
                </svg>
              </div>
              <span class="package-category">Jasa Pendirian</span>
              <h3>PT Badan</h3>
              <p class="package-desc">Perseroan Terbatas umum (minimal 2 pendiri sebagai Direksi &amp; Komisaris) lengkap untuk ekspansi usaha, tender, dan kemitraan.</p>
              <div class="package-price">
                <span>Rp</span><strong>5.000.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Akta Perusahaan</li>
                <li>SK Kemenkumham</li>
                <li>NPWP Perusahaan</li>
                <li>NIB Perusahaan</li>
                <li>Akun Coretax</li>
                <li>Akun OSS</li>
                <li>Logo Perusahaan</li>
                <li>Cap Perusahaan</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20mengurus%20Jasa%20Pendirian%20PT%20Badan%20(Rp%205.000.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket PT Badan" data-service-name="Jasa Pendirian PT Badan">
                Hubungi Kami
              </a>
              <a class="btn btn-outline" href="<?= e(app_url('persyaratan.php')) ?>?tab=pt-badan">
                Lihat Syarat PT Badan
              </a>
            </div>
          </article>

          <!-- 3. CV -->
          <article class="package-card" id="card-cv">
            <span class="package-badge">Fleksibel</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                  <path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>
                </svg>
              </div>
              <span class="package-category">Jasa Pendirian</span>
              <h3>CV (Persekutuan Komanditer)</h3>
              <p class="package-desc">Badan usaha kemitraan (Sekutu Aktif &amp; Sekutu Pasif) yang praktis, efisien, dan siap pakai untuk bisnis perdagangan maupun jasa.</p>
              <div class="package-price">
                <span>Rp</span><strong>4.000.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Akta Perusahaan</li>
                <li>SK Kemenkumham</li>
                <li>NPWP Perusahaan</li>
                <li>NIB Perusahaan</li>
                <li>Akun Coretax</li>
                <li>Akun OSS</li>
                <li>Logo Perusahaan</li>
                <li>Cap Perusahaan</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20mengurus%20Jasa%20Pendirian%20CV%20(Rp%204.000.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket CV" data-service-name="Jasa Pendirian CV">
                Hubungi Kami
              </a>
              <a class="btn btn-outline" href="<?= e(app_url('persyaratan.php')) ?>?tab=cv">
                Lihat Syarat CV
              </a>
            </div>
          </article>

          <!-- 4. Koperasi -->
          <article class="package-card" id="card-koperasi">
            <span class="package-badge">Ekonomi Anggota</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                  <circle cx="9" cy="7" r="4"/>
                  <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                </svg>
              </div>
              <span class="package-category">Jasa Pendirian</span>
              <h3>Koperasi</h3>
              <p class="package-desc">Pendirian badan hukum Koperasi resmi lengkap dengan pendaftaran Nomor Koperasi Terdaftar dan perangkat usaha.</p>
              <div class="package-price">
                <span>Rp</span><strong>7.000.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Akta Perusahaan</li>
                <li>SK Kemenkumham</li>
                <li>Nomor Koperasi Terdaftar</li>
                <li>NPWP Perusahaan</li>
                <li>NIB Perusahaan</li>
                <li>Akun Coretax</li>
                <li>Akun OSS</li>
                <li>Logo Perusahaan</li>
                <li>Cap Perusahaan</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20mengurus%20Jasa%20Pendirian%20Koperasi%20(Rp%207.000.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket Koperasi" data-service-name="Jasa Pendirian Koperasi">
                Hubungi Kami
              </a>
              <a class="btn btn-outline" href="<?= e(app_url('persyaratan.php')) ?>?tab=koperasi">
                Lihat Syarat Koperasi
              </a>
            </div>
          </article>

          <!-- 5. Yayasan -->
          <article class="package-card" id="card-yayasan">
            <span class="package-badge">Sosial &amp; Pendidikan</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z"/>
                  <path d="M12 17.5s-3.5-2.2-3.5-4.4a2 2 0 013.5-1.3 2 2 0 013.5 1.3c0 2.2-3.5 4.4-3.5 4.4z"/>
                </svg>
              </div>
              <span class="package-category">Jasa Pendirian</span>
              <h3>Yayasan</h3>
              <p class="package-desc">Badan hukum nirlaba resmi untuk lembaga pendidikan, sosial, kemanusiaan, pesantren, maupun keagamaan.</p>
              <div class="package-price">
                <span>Rp</span><strong>5.000.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Akta Perusahaan</li>
                <li>SK Kemenkumham</li>
                <li>NPWP Perusahaan</li>
                <li>NIB Perusahaan</li>
                <li>Akun Coretax</li>
                <li>Akun OSS</li>
                <li>Logo Perusahaan</li>
                <li>Cap Perusahaan</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20mengurus%20Jasa%20Pendirian%20Yayasan%20(Rp%205.000.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket Yayasan" data-service-name="Jasa Pendirian Yayasan">
                Hubungi Kami
              </a>
              <a class="btn btn-outline" href="<?= e(app_url('persyaratan.php')) ?>?tab=yayasan">
                Lihat Syarat Yayasan
              </a>
            </div>
          </article>

          <!-- 6. PT PMA -->
          <article class="package-card" id="card-pt-pma">
            <span class="package-badge">Penanaman Modal Asing</span>
            <div class="package-head">
              <div class="package-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"/>
                  <path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
                </svg>
              </div>
              <span class="package-category">Jasa Pendirian</span>
              <h3>PT PMA</h3>
              <p class="package-desc">Pendirian Perseroan Terbatas Penanaman Modal Asing bagi investor mancanegara maupun patungan (joint venture) di Indonesia.</p>
              <div class="package-price">
                <span>Rp</span><strong>14.000.000</strong>
              </div>
            </div>
            <div class="package-body">
              <h4>Yang Didapat</h4>
              <ul class="check-list">
                <li>Akta Perusahaan</li>
                <li>SK Kemenkumham</li>
                <li>NPWP Perusahaan</li>
                <li>NIB Perusahaan</li>
                <li>Akun Coretax</li>
                <li>Akun OSS</li>
                <li>Logo Perusahaan</li>
                <li>Cap Perusahaan</li>
              </ul>
            </div>
            <div class="package-foot">
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20tertarik%20mengurus%20Jasa%20Pendirian%20PT%20PMA%20(Rp%2014.000.000)." target="_blank" rel="noopener noreferrer" data-track-wa="Paket PT PMA" data-service-name="Jasa Pendirian PT PMA">
                Hubungi Kami
              </a>
              <a class="btn btn-outline" href="<?= e(app_url('persyaratan.php')) ?>?tab=pt-pma">
                Lihat Syarat PT PMA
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
