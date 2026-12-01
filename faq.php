<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('faq', 'page', 'visit_faq', 'Membuka halaman FAQ, Alur Pengurusan & Form Konsultasi', 'faq.php', $currentUser);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FAQ, Alur Pengurusan &amp; Konsultasi Legalitas | Manda Grup Nusantara</title>
  <meta name="description" content="Pertanyaan umum (FAQ), 4 langkah alur pengurusan legalitas perusahaan, dan formulir konsultasi cepat WhatsApp Manda Grup Nusantara.">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>
<body data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="faq.php">
  <a class="skip-link" href="#konten-utama">Lewati ke FAQ dan konsultasi</a>

  <?php render_site_header('faq', $currentUser); ?>

  <main id="konten-utama">
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Alur, Tanya Jawab &amp; Konsultasi</span>
        <h1>Alur Pengurusan, <span>FAQ &amp; Konsultasi Gratis</span></h1>
        <p>Pelajari 4 langkah mudah legalitas usaha, jawaban atas pertanyaan yang paling sering diajukan, atau langsung konsultasikan kebutuhan Anda melalui formulir WhatsApp.</p>
      </div>
    </section>

    <!-- ==================== ALUR PROSES ==================== -->
    <section class="section section-white" id="alur">
      <div class="container">
        <div class="section-heading center">
          <span class="eyebrow">Alur Pengurusan</span>
          <h2>4 Langkah Mudah <span>Legalitas Beres</span></h2>
          <p>Kami merancang alur pengurusan yang ringkas dan transparan agar Anda tetap fokus mengembangkan bisnis.</p>
          <div class="gold-divider" aria-hidden="true"><span></span></div>
        </div>

        <div class="grid-4">
          <article class="step-card">
            <span class="step-number" aria-hidden="true">01</span>
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/>
              </svg>
            </div>
            <h3>Daftar &amp; Konsultasi</h3>
            <p>Buat akun Member atau hubungi tim kami via WhatsApp untuk menentukan jenis layanan, KBLI, dan pengecekan nama.</p>
          </article>

          <article class="step-card">
            <span class="step-number" aria-hidden="true">02</span>
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                <path d="M14 2v6h6M12 18v-6M9 15l3-3 3 3"/>
              </svg>
            </div>
            <h3>Penyiapan &amp; Verifikasi Syarat</h3>
            <p>Siapkan kelengkapan dokumen persyaratan usaha Anda untuk diperiksa dan diproses oleh tim legalitas kami.</p>
          </article>

          <article class="step-card">
            <span class="step-number" aria-hidden="true">03</span>
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <path d="M9 12l2 2 4-4"/>
              </svg>
            </div>
            <h3>Pengesahan &amp; Aktivasi Akun</h3>
            <p>Penerbitan Akta/Pernyataan, SK Kemenkumham, NPWP Perusahaan, NIB, serta pembuatan Akun OSS dan Akun Coretax.</p>
          </article>

          <article class="step-card">
            <span class="step-number" aria-hidden="true">04</span>
            <div class="info-card-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/>
                <path d="M22 4L12 14.01l-3-3"/>
              </svg>
            </div>
            <h3>Serah Terima Lengkap</h3>
            <p>Seluruh dokumen legalitas beserta atribut perusahaan (Logo &amp; Cap sesuai paket) diserahkan dan siap operasional.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ==================== FAQ SECTION ==================== -->
    <section class="section section-soft" id="faq">
      <div class="container faq-container">
        <div class="section-heading center">
          <span class="eyebrow">Tanya Jawab (FAQ)</span>
          <h2>Pertanyaan Seputar <span>Legalitas Perusahaan</span></h2>
          <p>Jawaban atas pertanyaan umum seputar pendirian badan usaha, Virtual Office, KBLI OSS, dan layanan perubahan akta di Manda Grup Nusantara.</p>
          <div class="gold-divider" aria-hidden="true"><span></span></div>
        </div>

        <div class="faq-list">
          <details class="faq-item" open>
            <summary>Apa perbedaan yang didapatkan pada PT Perorangan (Rp 500.000) dan PT Badan (Rp 5.000.000)?</summary>
            <div class="faq-answer">
              <p><strong>PT Perorangan (Rp 500.000)</strong> mendapatkan Surat Pernyataan, SK Terdaftar, NPWP Perusahaan, NIB, Akun OSS, dan Akun Coretax (tanpa akta fisik notaris, tanpa logo, dan tanpa cap perusahaan). Sedangkan <strong>PT Badan (Rp 5.000.000)</strong> didirikan minimal oleh 2 orang dan mendapatkan paket lengkap: Akta Perusahaan, SK Kemenkumham, NPWP Perusahaan, NIB Perusahaan, Akun Coretax, Akun OSS, Logo Perusahaan, serta Cap Perusahaan.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary>Apa saja fasilitas Virtual Office 1 Tahun (Rp 3.500.000)?</summary>
            <div class="faq-answer">
              <p>Paket <strong>Virtual Office 1 Tahun (Rp 3.500.000)</strong> sudah mencakup Penggunaan Alamat Bisnis resmi yang lokasinya sudah sesuai <strong>RDTR</strong>, Layanan Ruang Meeting 8 Jam/Bulan, Layanan Penerimaan Dokumen, Layanan Survey, Dokumen Sewa resmi, serta Dokumen pendukung untuk pengurusan OSS. Tersedia pula <strong>Sewa Office / Ruangan Kantor fisik</strong> seharga Rp 4.500.000/bulan.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary>Apakah pengurusan PT PMA untuk investor asing bisa dibantu?</summary>
            <div class="faq-answer">
              <p>Ya, kami melayani <strong>Jasa Pendirian PT PMA (Rp 19.000.000)</strong>. Untuk pengurus/pemegang saham warga negara asing (WNA), syarat identitas yang dilampirkan cukup berupa <strong>Paspor aktif</strong> beserta kelengkapan rencana struktur saham dan investasi.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary>Berapa biaya pengurusan Perubahan Akta dan RUPS?</summary>
            <div class="faq-answer">
              <p>Biaya layanan perubahan akta dimulai dari <strong>Rp 4.500.000</strong>, mencakup <strong>Akta Perubahan CV (Rp 4.500.000)</strong> serta <strong>Perubahan Akta PT, RUPS Luar Biasa, dan RUPS Laporan Tahunan AHU</strong>. Jangan lupa menyiapkan alamat email aktif pengurus lama dan pengurus baru saat pengajuan.</p>
            </div>
          </details>

          <details class="faq-item">
            <summary>Bagaimana cara mengecek kode KBLI yang sesuai dengan sistem OSS?</summary>
            <div class="faq-answer">
              <p>Anda dapat langsung menggunakan halaman <a href="<?= e(app_url('kbli.php')) ?>" style="color:var(--maroon); font-weight:700; text-decoration:underline;">Cek KBLI OSS</a> kami yang tersinkron real-time dengan <strong>oss.go.id</strong> (mendukung KBLI 2025 &amp; KBLI 2020, tingkat risiko, skala usaha, hingga konversi kode).</p>
            </div>
          </details>

          <details class="faq-item">
            <summary>Bagaimana cara mengunggah dokumen syarat secara online?</summary>
            <div class="faq-answer">
              <p>Klik menu <a href="<?= e(app_url('auth.php')) ?>" style="color:var(--maroon); font-weight:700; text-decoration:underline;">Masuk / Daftar</a> untuk membuat akun Member, pilih layanan tujuan Anda di Dashboard Member, lalu lampirkan seluruh dokumen persyaratan sekaligus dalam 1 formulir terpadu.</p>
            </div>
          </details>
        </div>
      </div>
    </section>

    <!-- ==================== FORM KONSULTASI CEPAT VIA WHATSAPP ==================== -->
    <section class="section section-white" id="konsultasi">
      <div class="container">
        <div class="consult-wrapper">
          <div class="consult-info">
            <span class="eyebrow">Gratis Konsultasi Legalitas</span>
            <h2>Siap Membuat Bisnis Anda Resmi &amp; Terlindungi Hukum?</h2>
            <p>
              Jangan biarkan kendala administrasi menghambat peluang usaha Anda. Konsultasikan kebutuhan pendirian PT, CV, Koperasi, Yayasan, PT PMA, Virtual Office, maupun Perubahan Akta bersama tim <strong>Manda Grup Nusantara</strong>.
            </p>

            <div class="direct-contact-card">
              <div class="direct-contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.12.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0122 16.92z"/>
                </svg>
              </div>
              <div>
                <small>Hubungi Kami (Telp / WhatsApp)</small>
                <strong><?= e(WA_ADMIN_DISPLAY) ?></strong>
                <span>Layanan Konsultasi Resmi — Manda Grup Nusantara</span>
              </div>
            </div>

            <div class="hero-actions" style="margin-top: 22px; margin-bottom: 0;">
              <a class="btn btn-white" href="tel:+<?= e(WA_ADMIN_NUMBER) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.12.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0122 16.92z"/>
                </svg>
                Telepon Sekarang
              </a>
            </div>
          </div>

          <form class="consult-form" id="wa-consult-form">
            <h3>Form Konsultasi Cepat WhatsApp</h3>
            <p>Pilih layanan dan isi data singkat — pesan konsultasi akan otomatis terformat ke WhatsApp kami.</p>

            <div class="form-grid">
              <div class="form-field full">
                <label for="consult-service">Pilih Layanan Legalitas</label>
                <select id="consult-service" name="service" required>
                  <option value="Jasa Pendirian PT Perorangan" data-price="Rp 500.000">Jasa Pendirian PT Perorangan — Rp 500.000</option>
                  <option value="Jasa Pendirian PT Badan" data-price="Rp 5.000.000" selected>Jasa Pendirian PT Badan — Rp 5.000.000</option>
                  <option value="Jasa Pendirian CV" data-price="Rp 4.000.000">Jasa Pendirian CV — Rp 4.000.000</option>
                  <option value="Jasa Pendirian Koperasi" data-price="Rp 7.000.000">Jasa Pendirian Koperasi — Rp 7.000.000</option>
                  <option value="Jasa Pendirian Yayasan" data-price="Rp 5.000.000">Jasa Pendirian Yayasan — Rp 5.000.000</option>
                  <option value="Jasa Pendirian PT PMA" data-price="Rp 19.000.000">Jasa Pendirian PT PMA — Rp 19.000.000</option>
                  <option value="Virtual Office (1 Tahun)" data-price="Rp 3.500.000 / tahun">Virtual Office (1 Tahun) — Rp 3.500.000</option>
                  <option value="Sewa Office / Ruangan Kantor" data-price="Rp 4.500.000 / bulan">Sewa Office / Ruangan Kantor — Rp 4.500.000 / bulan</option>
                  <option value="Akta Perubahan CV" data-price="Rp 4.500.000">Akta Perubahan CV — Rp 4.500.000</option>
                  <option value="Perubahan Akta & RUPS PT" data-price="Mulai Rp 4.500.000">Perubahan Akta &amp; RUPS PT — Mulai Rp 4.500.000</option>
                  <option value="Sertifikasi & Izin Edar" data-price="Konsultasi Biaya">Sertifikasi &amp; Izin Edar (P-IRT, MD/ML, Halal, HACCP, NKV, SLHS)</option>
                </select>
              </div>

              <div class="form-field">
                <label for="consult-name">Nama Anda</label>
                <input type="text" id="consult-name" name="name" value="<?= e($currentUser['name'] ?? '') ?>" placeholder="Contoh: Budi Santoso" required>
              </div>

              <div class="form-field">
                <label for="consult-city">Kota / Domisili Usaha</label>
                <input type="text" id="consult-city" name="city" placeholder="Contoh: Jakarta / Surabaya / Bali">
              </div>

              <div class="form-field full">
                <label for="consult-company">Rencana Nama Usaha / Perusahaan (Opsional)</label>
                <input type="text" id="consult-company" name="company" value="<?= e($currentUser['company_name'] ?? '') ?>" placeholder="Contoh: PT Maju Jaya Nusantara">
              </div>

              <div class="form-field full">
                <label for="consult-notes">Pertanyaan / Kebutuhan Singkat (Opsional)</label>
                <textarea id="consult-notes" name="notes" rows="2" placeholder="Misal: Bidang usaha perdagangan &amp; jasa, mohon info syarat lengkapnya..."></textarea>
              </div>
            </div>

            <div class="estimate-pill" aria-live="polite">
              <span>Estimasi Biaya Layanan:</span>
              <strong id="consult-estimate">Rp 5.000.000</strong>
            </div>

            <button type="submit" class="btn btn-whatsapp">
              <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12.03 2C6.51 2 2.04 6.47 2.04 11.99c0 1.76.46 3.48 1.33 5L2 22l5.15-1.35a9.94 9.94 0 004.88 1.28h.01c5.51 0 9.99-4.47 9.99-9.99A9.96 9.96 0 0012.03 2zm5.82 14.12c-.24.68-1.41 1.31-1.95 1.39-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.66-.62-2.92-1.26-4.83-4.21-4.98-4.4-.14-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.58-.36.78-.36.19 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.16.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
              </svg>
              Hubungi Kami via WhatsApp
            </button>
          </form>
        </div>
      </div>
    </section>
  </main>

  <?php render_site_footer(); ?>

  <script src="<?= e(asset_url('main.js')) ?>" defer></script>
</body>
</html>
