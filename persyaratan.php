<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$currentUser = Auth::currentUser();
log_page_visit_once('persyaratan', 'service', 'visit_persyaratan', 'Membuka halaman Syarat Pengurusan Legalitas', 'persyaratan.php', $currentUser);

$allowedReqTabs = ['pt-perorangan', 'pt-badan', 'cv', 'koperasi', 'yayasan', 'pt-pma', 'virtual-office', 'akta-rups'];
$reqTab = trim((string) ($_GET['tab'] ?? 'pt-perorangan'));
if (!in_array($reqTab, $allowedReqTabs, true)) {
    $reqTab = 'pt-perorangan';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Syarat Pengurusan PT, CV, Koperasi, Yayasan, PT PMA &amp; RUPS | Manda Grup Nusantara</title>
  <meta name="description" content="Daftar lengkap syarat pengurusan PT Perorangan, PT Badan, CV, Koperasi, Yayasan, PT PMA, Virtual Office, dan Perubahan Akta / RUPS di Manda Grup Nusantara.">
  <meta name="theme-color" content="#6e1b1e">
  <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('favicon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('style.css')) ?>">
</head>
<body data-track-url="<?= e(app_url('track.php')) ?>" data-page-name="persyaratan.php" data-initial-req-tab="<?= e($reqTab) ?>">
  <a class="skip-link" href="#konten-utama">Lewati ke daftar syarat pengurusan</a>

  <?php render_site_header('persyaratan', $currentUser); ?>

  <main id="konten-utama">
    <section class="page-hero">
      <div class="container">
        <span class="eyebrow">Persiapan Dokumen</span>
        <h1>Syarat Pengurusan <span>Sesuai Jenis Layanan</span></h1>
        <p>Pilih jenis layanan di bawah ini untuk melihat daftar kelengkapan dokumen persyaratan yang perlu disiapkan sebelum memulai pengurusan.</p>
        <div class="page-hero-links">
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('pendirian.php')) ?>">Lihat Harga Pendirian</a>
          <a class="btn btn-outline btn-sm" href="<?= e(app_url('kbli.php')) ?>">Cek Kode KBLI OSS</a>
        </div>
      </div>
    </section>

    <section class="section section-soft" id="persyaratan">
      <div class="container">
        <div class="tabs-nav" role="tablist" aria-label="Pilih jenis layanan untuk melihat syarat pengurusan">
          <button type="button" class="tab-btn <?= $reqTab === 'pt-perorangan' ? 'is-active' : '' ?>" role="tab" id="tab-pt-perorangan" aria-controls="panel-pt-perorangan" aria-selected="<?= $reqTab === 'pt-perorangan' ? 'true' : 'false' ?>" data-req-tab="pt-perorangan" data-service-label="Jasa Pendirian PT Perorangan">PT Perorangan</button>
          <button type="button" class="tab-btn <?= $reqTab === 'pt-badan' ? 'is-active' : '' ?>" role="tab" id="tab-pt-badan" aria-controls="panel-pt-badan" aria-selected="<?= $reqTab === 'pt-badan' ? 'true' : 'false' ?>" data-req-tab="pt-badan" data-service-label="Jasa Pendirian PT Badan">PT Badan</button>
          <button type="button" class="tab-btn <?= $reqTab === 'cv' ? 'is-active' : '' ?>" role="tab" id="tab-cv" aria-controls="panel-cv" aria-selected="<?= $reqTab === 'cv' ? 'true' : 'false' ?>" data-req-tab="cv" data-service-label="Jasa Pendirian CV">CV</button>
          <button type="button" class="tab-btn <?= $reqTab === 'koperasi' ? 'is-active' : '' ?>" role="tab" id="tab-koperasi" aria-controls="panel-koperasi" aria-selected="<?= $reqTab === 'koperasi' ? 'true' : 'false' ?>" data-req-tab="koperasi" data-service-label="Jasa Pendirian Koperasi">Koperasi</button>
          <button type="button" class="tab-btn <?= $reqTab === 'yayasan' ? 'is-active' : '' ?>" role="tab" id="tab-yayasan" aria-controls="panel-yayasan" aria-selected="<?= $reqTab === 'yayasan' ? 'true' : 'false' ?>" data-req-tab="yayasan" data-service-label="Jasa Pendirian Yayasan">Yayasan</button>
          <button type="button" class="tab-btn <?= $reqTab === 'pt-pma' ? 'is-active' : '' ?>" role="tab" id="tab-pt-pma" aria-controls="panel-pt-pma" aria-selected="<?= $reqTab === 'pt-pma' ? 'true' : 'false' ?>" data-req-tab="pt-pma" data-service-label="Jasa Pendirian PT PMA">PT PMA</button>
          <button type="button" class="tab-btn <?= $reqTab === 'virtual-office' ? 'is-active' : '' ?>" role="tab" id="tab-virtual-office" aria-controls="panel-virtual-office" aria-selected="<?= $reqTab === 'virtual-office' ? 'true' : 'false' ?>" data-req-tab="virtual-office" data-service-label="Virtual Office (1 Tahun)">Virtual Office &amp; Kantor</button>
          <button type="button" class="tab-btn <?= $reqTab === 'akta-rups' ? 'is-active' : '' ?>" role="tab" id="tab-akta-rups" aria-controls="panel-akta-rups" aria-selected="<?= $reqTab === 'akta-rups' ? 'true' : 'false' ?>" data-req-tab="akta-rups" data-service-label="Perubahan Akta & RUPS PT">Perubahan Akta &amp; RUPS</button>
        </div>

        <!-- Panel 1: PT Perorangan -->
        <div class="tab-panel" role="tabpanel" id="panel-pt-perorangan" aria-labelledby="tab-pt-perorangan" data-req-panel="pt-perorangan" <?= $reqTab === 'pt-perorangan' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Pendirian PT Perorangan</h3>
              <p class="tab-panel-sub">Cukup 1 (satu) orang pendiri WNI dengan kriteria usaha mikro dan kecil.</p>
              <ul class="check-list">
                <li>Foto / Scan KTP Pendiri (1 orang WNI berusia minimal 17 tahun)</li>
                <li>Foto / Scan NPWP Pribadi Pendiri (aktif)</li>
                <li>3 opsi nama PT Perorangan (minimal 3 kata Bahasa Indonesia)</li>
                <li>Alamat lengkap tempat usaha / domisili usaha</li>
                <li>Besaran modal usaha &amp; bidang kegiatan usaha (KBLI)</li>
                <li>Email perusahaan &amp; nomor telepon perusahaan</li>
                <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Pengurusan</span>
              <strong class="summary-price">Rp 500.000</strong>
              <p>Mendapatkan Surat Pernyataan, SK Terdaftar, NPWP Perusahaan, NIB, Akun OSS &amp; Akun Coretax (tanpa akta fisik, logo, dan cap).</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20syarat%20Pendirian%20PT%20Perorangan." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat PT Perorangan" data-service-name="Jasa Pendirian PT Perorangan">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <!-- Panel 2: PT Badan -->
        <div class="tab-panel" role="tabpanel" id="panel-pt-badan" aria-labelledby="tab-pt-badan" data-req-panel="pt-badan" <?= $reqTab === 'pt-badan' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Pendirian PT Badan</h3>
              <p class="tab-panel-sub">Didirikan minimal oleh 2 (dua) orang/pihak sebagai pengurus &amp; pemegang saham.</p>
              <ul class="check-list">
                <li>Foto / Scan KTP &amp; NPWP seluruh Pendiri, Direksi &amp; Komisaris (minimal 2 orang)</li>
                <li><strong>Susunan saham / persentase saham masing-masing pengurus</strong></li>
                <li>3 opsi nama PT (minimal 3 kata Bahasa Indonesia)</li>
                <li>Besaran modal dasar &amp; modal ditempatkan/disetor</li>
                <li>Alamat lengkap kedudukan perusahaan, email resmi &amp; nomor telepon</li>
                <li>Daftar bidang usaha / KBLI yang dijalankan</li>
               <li>Email perusahaan &amp; nomor telepon perusahaan</li>
               <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Pengurusan</span>
              <strong class="summary-price">Rp 5.000.000</strong>
              <p>Mendapatkan Akta Perusahaan, SK Kemenkumham, NPWP, NIB, Akun Coretax, Akun OSS, Logo &amp; Cap Perusahaan.</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20syarat%20Pendirian%20PT%20Badan." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat PT Badan" data-service-name="Jasa Pendirian PT Badan">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <!-- Panel 3: CV -->
        <div class="tab-panel" role="tabpanel" id="panel-cv" aria-labelledby="tab-cv" data-req-panel="cv" <?= $reqTab === 'cv' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Pendirian CV</h3>
              <p class="tab-panel-sub">Didirikan minimal oleh 2 (dua) orang sebagai Sekutu Aktif dan Sekutu Pasif.</p>
              <ul class="check-list">
                <li>Foto / Scan KTP &amp; NPWP Pribadi Sekutu Aktif dan Sekutu Pasif (minimal 2 orang)</li>
                <li><strong>Besaran modal usaha CV</strong></li>
                <li>Pilihan nama CV yang diinginkan</li>
                <li>Alamat lengkap domisili usaha CV</li>
                <li>Bidang usaha / kode KBLI yang dijalankan</li>
                <li>Email perusahaan &amp; nomor telepon perusahaan</li>
                <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Pengurusan</span>
              <strong class="summary-price">Rp 4.000.000</strong>
              <p>Mendapatkan Akta Perusahaan, SK Kemenkumham, NPWP, NIB, Akun Coretax, Akun OSS, Logo &amp; Cap Perusahaan.</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20syarat%20Pendirian%20CV." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat CV" data-service-name="Jasa Pendirian CV">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <!-- Panel 4: Koperasi -->
        <div class="tab-panel" role="tabpanel" id="panel-koperasi" aria-labelledby="tab-koperasi" data-req-panel="koperasi" <?= $reqTab === 'koperasi' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Pendirian Koperasi</h3>
              <p class="tab-panel-sub">Ketentuan pendirian badan hukum Koperasi berbasis keanggotaan.</p>
              <ul class="check-list">
                <li><strong>Minimal 9 orang anggota pendiri</strong> (Foto / Scan KTP para anggota &amp; NPWP Pengurus/Pengawas)</li>
                <li><strong>Rincian biaya anggota + iuran anggota</strong> (simpanan pokok &amp; simpanan wajib)</li>
                <li>3 opsi nama Koperasi &amp; susunan Pengurus serta Pengawas</li>
                <li>Daftar hadir &amp; Berita Acara Rapat Pendirian Koperasi</li>
                <li>Alamat lengkap kantor Koperasi, rencana bidang usaha, email &amp; nomor kontak</li>
                <li>Email perusahaan &amp; nomor telepon perusahaan</li>
                <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Pengurusan</span>
              <strong class="summary-price">Rp 7.000.000</strong>
              <p>Lengkap termasuk Akta, SK Kemenkumham, Nomor Koperasi Terdaftar, NPWP, NIB, Akun Coretax, Akun OSS, Logo &amp; Cap.</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20syarat%20Pendirian%20Koperasi." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat Koperasi" data-service-name="Jasa Pendirian Koperasi">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <!-- Panel 5: Yayasan -->
        <div class="tab-panel" role="tabpanel" id="panel-yayasan" aria-labelledby="tab-yayasan" data-req-panel="yayasan" <?= $reqTab === 'yayasan' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Pendirian Yayasan</h3>
              <p class="tab-panel-sub">Ketentuan pengurusan badan hukum Yayasan (Pembina, Pengurus, dan Pengawas).</p>
              <ul class="check-list">
                <li><strong>Minimal 9 orang anggota</strong> dalam struktur organ Yayasan (Foto / Scan KTP &amp; NPWP masing-masing)</li>
                <li><strong>Rincian biaya anggota &amp; iuran anggota</strong> serta kekayaan awal Yayasan</li>
                <li>3 opsi nama Yayasan yang diajukan</li>
                <li>Maksud &amp; tujuan Yayasan (bidang sosial, pendidikan, kemanusiaan, atau keagamaan)</li>
                <li>Alamat lengkap sekretariat Yayasan, email aktif, dan nomor kontak</li>
                <li>Email perusahaan &amp; nomor telepon perusahaan</li>
                <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Pengurusan</span>
              <strong class="summary-price">Rp 5.000.000</strong>
              <p>Mendapatkan Akta Perusahaan/Yayasan, SK Kemenkumham, NPWP, NIB, Akun Coretax, Akun OSS, Logo &amp; Cap.</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20syarat%20Pendirian%20Yayasan." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat Yayasan" data-service-name="Jasa Pendirian Yayasan">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <!-- Panel 6: PT PMA -->
        <div class="tab-panel" role="tabpanel" id="panel-pt-pma" aria-labelledby="tab-pt-pma" data-req-panel="pt-pma" <?= $reqTab === 'pt-pma' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Pendirian PT PMA</h3>
              <p class="tab-panel-sub">Persyaratan bagi perusahaan Penanaman Modal Asing di Indonesia.</p>
              <ul class="check-list">
                <li><strong>Paspor aktif pengurus / pemegang saham WNA</strong> (serta KTP &amp; NPWP jika terdapat pengurus/pemegang saham WNI)</li>
                <li>Dokumen legalitas perusahaan induk luar negeri (apabila pemegang saham berbentuk badan hukum asing)</li>
                <li>3 opsi nama PT PMA &amp; susunan Direksi serta Komisaris</li>
                <li>Rencana nilai investasi, modal disetor, dan persentase saham masing-masing pemegang saham</li>
                <li>Alamat kantor komersial sesuai RDTR, kode KBLI, email resmi &amp; nomor telepon</li>
                <li>Email perusahaan &amp; nomor telepon perusahaan</li>
                <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Pengurusan</span>
              <strong class="summary-price">Rp 14.000.000</strong>
              <p>Mendapatkan Akta Perusahaan, SK Kemenkumham, NPWP, NIB, Akun Coretax, Akun OSS, Logo &amp; Cap Perusahaan.</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20syarat%20Pendirian%20PT%20PMA." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat PT PMA" data-service-name="Jasa Pendirian PT PMA">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <!-- Panel 7: Virtual Office & Sewa Ruangan Kantor -->
        <div class="tab-panel" role="tabpanel" id="panel-virtual-office" aria-labelledby="tab-virtual-office" data-req-panel="virtual-office" <?= $reqTab === 'virtual-office' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Virtual Office &amp; Sewa Ruangan Kantor</h3>
              <p class="tab-panel-sub">Dokumen yang diperlukan untuk aktivasi alamat bisnis RDTR maupun sewa ruangan kantor fisik.</p>
              <ul class="check-list">
                <li>Foto / Scan KTP Direktur / Penanggung Jawab (atau Paspor untuk WNA)</li>
                <li>Foto / Scan NPWP Pribadi / NPWP Badan Usaha</li>
                <li>Akta Pendirian, SK Kemenkumham &amp; NIB (bila perusahaan sudah berdiri; dapat menyusul bila baru akan didirikan)</li>
                <li>Nama perusahaan / rencana nama usaha, email aktif, dan nomor WhatsApp penanggung jawab</li>
                <li>Pilihan paket: Virtual Office 1 Tahun (Rp 3,5 Juta) atau Sewa Ruangan Kantor (Rp 4,5 Juta/bulan)</li>
                <li>Email perusahaan &amp; nomor telepon perusahaan</li>
                <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Layanan</span>
              <strong class="summary-price">Rp 3.500.000</strong>
              <p>Virtual Office 1 Tahun Rp 3.500.000 (sudah RDTR, ruang meeting 8 jam/bln, dokumen sewa &amp; OSS) &middot; Ruangan Kantor Rp 4.500.000/bulan.</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20Virtual%20Office%20%2F%20Sewa%20Ruangan%20Kantor." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat Virtual Office" data-service-name="Virtual Office (1 Tahun)">Hubungi Kami</a>
            </div>
          </div>
        </div>

        <!-- Panel 8: Perubahan Akta & RUPS -->
        <div class="tab-panel" role="tabpanel" id="panel-akta-rups" aria-labelledby="tab-akta-rups" data-req-panel="akta-rups" <?= $reqTab === 'akta-rups' ? '' : 'hidden' ?>>
          <div class="tab-panel-grid">
            <div>
              <h3>Syarat Perubahan Akta &amp; RUPS</h3>
              <p class="tab-panel-sub">Dokumen untuk Akta Perubahan CV, Perubahan Akta PT, RUPS Luar Biasa, maupun RUPS Laporan Tahunan AHU.</p>
              <ul class="check-list">
                <li>Salinan Akta Pendirian &amp; seluruh Akta Perubahan sebelumnya beserta SK/SP AHU terakhir</li>
                <li>Foto / Scan KTP &amp; NPWP seluruh pemegang saham/sekutu, Direksi, dan Komisaris (lama &amp; baru)</li>
                <li><strong>Alamat email aktif pengurus lama + pengurus baru</strong></li>
                <li>NPWP Perusahaan &amp; NIB terbaru</li>
                <li>Rincian poin perubahan anggaran dasar atau agenda keputusan RUPS yang akan disahkan</li>
                <li>Email perusahaan &amp; nomor telepon perusahaan</li>
                <li>Email pengurus &amp; nomor telepon pengurus</li>
              </ul>
            </div>
            <div class="tab-summary-card">
              <span class="summary-label">Biaya Layanan</span>
              <strong class="summary-price">Mulai Rp 4.500.000</strong>
              <p>Akta Perubahan CV Rp 4.500.000 &middot; Perubahan Akta / RUPS PT mulai dari Rp 4.500.000.</p>
              <a class="btn btn-primary" href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=Halo%20Manda%20Grup%20Nusantara%2C%20saya%20ingin%20konsultasi%20Perubahan%20Akta%20%2F%20RUPS." target="_blank" rel="noopener noreferrer" data-track-wa="Tab Syarat Perubahan Akta & RUPS" data-service-name="Perubahan Akta & RUPS PT">Hubungi Kami</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php render_site_footer(); ?>

  <script src="<?= e(asset_url('main.js')) ?>" defer></script>
</body>
</html>
