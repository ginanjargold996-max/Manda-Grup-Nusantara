<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('kbli', 'service', 'visit_kbli_explorer', 'Membuka halaman khusus Pencarian KBLI tersinkron OSS', 'kbli.php', $currentUser);

$initialQuery = trim((string) ($_GET['q'] ?? ''));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pencarian KBLI Resmi Tersinkron OSS (KBLI 2025 &amp; 2020) | Manda Grup Nusantara</title>
  <meta name="description" content="Cari kode KBLI 2025 dan KBLI 2020 lengkap yang tersinkron langsung dengan portal resmi OSS (oss.go.id). Cek uraian usaha, tingkat risiko, skala usaha, perizinan berusaha, persyaratan, kewajiban, serta konversi KBLI 2020 ke 2025.">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset_url('portal.css')) ?>">
</head>
<body
  class="portal-body kbli-body"
  data-kbli-api="<?= e(app_url('kbli_api.php')) ?>"
  data-track-url="<?= e(app_url('track.php')) ?>"
  data-wa-number="<?= e(WA_ADMIN_NUMBER) ?>"
>
  <a class="skip-link" href="#konten-kbli">Lewati ke pencarian KBLI</a>

  <?php render_site_header('kbli', $currentUser); ?>

  <main id="konten-kbli" class="kbli-main">
    <!-- ==================== HERO PENCARIAN KBLI OSS ==================== -->
    <section class="kbli-hero">
      <div class="container">
        <div class="kbli-hero-inner">
          <div class="kbli-sync-pill" id="kbli-sync-status">
            <span class="sync-dot" aria-hidden="true"></span>
            <span id="kbli-sync-text">Menyambungkan ke Portal Resmi OSS (oss.go.id)...</span>
          </div>

          <h1>Pencarian Kode <span>KBLI Resmi OSS</span></h1>
          <p class="kbli-hero-desc">
            Cari klasifikasi bidang usaha <strong>KBLI 2025</strong> &amp; <strong>KBLI 2020</strong> yang tersinkron langsung secara real-time dengan sistem <strong>OSS (oss.go.id)</strong>. Lihat uraian lengkap, tingkat risiko perizinan, skala usaha, persyaratan, kewajiban, hingga padanan konversi KBLI 2020 ↔ 2025.
          </p>

          <!-- Search Box -->
          <form class="kbli-search-box" id="kbli-search-form" role="search">
            <div class="kbli-search-input-wrap">
              <svg class="kbli-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="8"/>
                <path d="M21 21l-4.35-4.35"/>
              </svg>
              <input
                type="search"
                id="kbli-query-input"
                name="q"
                value="<?= e($initialQuery) ?>"
                placeholder="Ketik kode KBLI (misal: 56101, 47911, 62019) atau kata kunci usaha (misal: restoran, konstruksi, perdagangan)..."
                autocomplete="off"
                aria-label="Cari kode atau judul KBLI"
              >
              <button type="button" class="kbli-clear-btn" id="kbli-clear-btn" hidden aria-label="Hapus pencarian">&times;</button>
            </div>
            <button type="submit" class="btn btn-primary kbli-search-submit">
              Cari KBLI
            </button>
          </form>

          <!-- Quick Popular Searches -->
          <div class="kbli-quick-chips" aria-label="Kata kunci KBLI populer">
            <span>Populer:</span>
            <button type="button" class="kbli-chip" data-quick-q="Restoran">Restoran</button>
            <button type="button" class="kbli-chip" data-quick-q="Perdagangan Besar">Perdagangan Besar</button>
            <button type="button" class="kbli-chip" data-quick-q="Konstruksi Gedung">Konstruksi Gedung</button>
            <button type="button" class="kbli-chip" data-quick-q="Konsultasi Manajemen">Konsultasi Manajemen</button>
            <button type="button" class="kbli-chip" data-quick-q="Pemrograman Komputer">Pemrograman / IT</button>
            <button type="button" class="kbli-chip" data-quick-q="Perdagangan Eceran">Perdagangan Eceran</button>
            <button type="button" class="kbli-chip" data-quick-q="Hotel">Hotel &amp; Akomodasi</button>
            <button type="button" class="kbli-chip" data-quick-q="Real Estat">Real Estat</button>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== FILTER VERSI & KATEGORI + HASIL KBLI ==================== -->
    <section class="kbli-workspace">
      <div class="container">
        <!-- Toolbar Kontrol -->
        <div class="kbli-toolbar">
          <div class="kbli-version-group" role="group" aria-label="Pilih Versi KBLI OSS" id="kbli-version-switcher">
            <button type="button" class="kbli-ver-btn is-active" data-version-label="2025">KBLI 2025 (Terbaru)</button>
            <button type="button" class="kbli-ver-btn" data-version-label="2020">KBLI 2020</button>
          </div>

          <div class="kbli-filter-right">
            <label for="kbli-category-select" class="sr-only">Filter Kategori Lapangan Usaha</label>
            <select id="kbli-category-select" class="kbli-select">
              <option value="">Semua Kategori Lapangan Usaha (A – V)</option>
            </select>
            <a class="btn btn-outline btn-sm" href="https://oss.go.id/id/kbli" target="_blank" rel="noopener noreferrer">
              Portal OSS.go.id &nearr;
            </a>
          </div>
        </div>

        <!-- Bar Info Status Hasil -->
        <div class="kbli-results-meta" id="kbli-results-meta">
          <div id="kbli-results-summary">Memuat katalog KBLI resmi dari OSS...</div>
          <div class="kbli-meta-actions">
            <button type="button" class="text-link-btn" id="kbli-toggle-categories">Jelajahi Daftar Kategori (A–V)</button>
          </div>
        </div>

        <!-- Panel Kategori Interaktif (Dapat Dibuka / Tutup) -->
        <div class="kbli-categories-drawer" id="kbli-categories-drawer" hidden>
          <div class="kbli-categories-head">
            <div>
              <h2>Kategori Lapangan Usaha Resmi OSS</h2>
              <p>Klik salah satu kategori di bawah untuk melihat seluruh daftar kode KBLI pada sektor tersebut.</p>
            </div>
            <button type="button" class="btn btn-outline btn-xs" id="kbli-close-categories">Tutup Daftar Kategori</button>
          </div>
          <div class="kbli-categories-grid" id="kbli-categories-grid"></div>
        </div>

        <!-- Saran Kata Kunci (jika ada dari OSS) -->
        <div class="kbli-suggest-bar" id="kbli-suggest-bar" hidden></div>

        <!-- Kontainer Hasil KBLI -->
        <div class="kbli-results-grid" id="kbli-results-grid" aria-live="polite">
          <div class="kbli-loading-state">
            <div class="kbli-spinner" aria-hidden="true"></div>
            <p>Menyinkronkan data KBLI langsung dari server OSS...</p>
          </div>
        </div>

        <!-- Pagination -->
        <nav class="kbli-pagination" id="kbli-pagination" aria-label="Navigasi Halaman KBLI" hidden></nav>

        <!-- Banner Bantuan Pemilihan KBLI -->
        <div class="kbli-help-banner">
          <div>
            <span class="eyebrow" style="background:rgba(255,255,255,0.14); border-color:rgba(255,255,255,0.22); color:var(--gold-soft); margin-bottom:10px;">
              Butuh Rekomendasi KBLI?
            </span>
            <h2>Bingung Memilih Kode KBLI yang Tepat untuk PT, CV, atau PT PMA Anda?</h2>
            <p>
              Pemilihan KBLI sangat berpengaruh pada syarat modal, zonasi RDTR, dan tingkat risiko perizinan NIB OSS Anda. Konsultasikan rencana bisnis Anda secara gratis bersama tim <strong>Manda Grup Nusantara</strong>.
            </p>
          </div>
          <div class="kbli-help-actions">
            <a class="btn btn-whatsapp" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20butuh%20bantuan%20menentukan%20kode%20KBLI%20yang%20tepat%20untuk%20usaha%20saya." target="_blank" rel="noopener noreferrer">
              Hubungi Kami
            </a>
            <a class="btn btn-white-outline" href="<?= e(app_url('pendirian.php')) ?>">
              Lihat Paket Pendirian
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ==================== MODAL DETAIL KBLI, RISIKO & KONVERSI OSS ==================== -->
  <div class="doc-modal kbli-modal" id="kbli-detail-modal" role="dialog" aria-modal="true" aria-labelledby="kbli-modal-title" hidden>
    <div class="doc-modal-dialog kbli-modal-dialog">
      <div class="doc-modal-header kbli-modal-header">
        <div>
          <div class="kbli-modal-badges" id="kbli-modal-badges"></div>
          <h3 id="kbli-modal-title">Detail KBLI</h3>
        </div>
        <button type="button" class="doc-modal-close" id="kbli-modal-close" aria-label="Tutup detail KBLI">&times;</button>
      </div>

      <div class="kbli-modal-body" id="kbli-modal-body">
        <div class="kbli-loading-state">
          <div class="kbli-spinner" aria-hidden="true"></div>
          <p>Memuat detail risiko, perizinan berusaha, dan konversi KBLI dari OSS...</p>
        </div>
      </div>

      <div class="kbli-modal-footer" id="kbli-modal-footer">
        <button type="button" class="btn btn-outline btn-sm" id="kbli-modal-copy">Salin Kode &amp; Judul</button>
        <a class="btn btn-outline btn-sm" id="kbli-modal-oss-link" href="https://oss.go.id/id/kbli" target="_blank" rel="noopener noreferrer">Buka di OSS.go.id &nearr;</a>
        <a class="btn btn-whatsapp btn-sm" id="kbli-modal-wa-link" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>" target="_blank" rel="noopener noreferrer">Konsultasi KBLI Ini</a>
      </div>
    </div>
  </div>

  <?php render_site_footer(); ?>

  <div class="toast" id="kbli-toast" role="status" aria-live="polite"></div>

  <script src="<?= e(asset_url('kbli.js')) ?>" defer></script>
</body>
</html>
