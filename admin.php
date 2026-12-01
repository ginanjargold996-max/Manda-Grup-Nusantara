<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$admin = Auth::requireRole('admin');
$servicesCatalog = legal_services_catalog();

/* ==================== EKSPOR CSV PERILAKU USER ==================== */
if (($_GET['export'] ?? '') === 'behaviors') {
    $allLogs = Database::getBehaviors();
    $csvSafe = static function (mixed $val): string {
        $s = (string) ($val ?? '');
        if ($s !== '' && in_array($s[0], ['=', '+', '-', '@'], true)) {
            return "'" . $s;
        }
        return $s;
    };
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="perilaku-user-manda-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'wb');
    if ($out !== false) {
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ID', 'Waktu', 'Nama User', 'Email', 'Role', 'Kategori', 'Event', 'Minat Layanan', 'Deskripsi Perilaku', 'Halaman', 'IP Address', 'Perangkat']);
        foreach ($allLogs as $row) {
            fputcsv($out, [
                $row['id'] ?? '',
                format_indo_datetime($row['created_at'] ?? null),
                $csvSafe($row['user_name'] ?? ''),
                $csvSafe($row['user_email'] ?? ''),
                $csvSafe($row['user_role'] ?? ''),
                $csvSafe($row['category'] ?? ''),
                $csvSafe($row['event_name'] ?? ''),
                $csvSafe($row['service_interest'] ?? '-'),
                $csvSafe($row['description'] ?? ''),
                $csvSafe($row['page_path'] ?? ''),
                $csvSafe($row['ip_address'] ?? ''),
                $csvSafe($row['device_summary'] ?? ''),
            ]);
        }
        fclose($out);
    }
    exit;
}

/* ==================== AKSI MANAJEMEN ADMIN (POST) ==================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['admin_action'] ?? '');
    $returnTab = (string) ($_POST['return_tab'] ?? 'overview');

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('danger', 'Sesi keamanan kedaluwarsa. Silakan ulangi tindakan Anda.');
        redirect_to('/admin.php?tab=' . rawurlencode($returnTab));
    }

    if ($action === 'review_document') {
        $docId = (int) ($_POST['doc_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'pending');
        $adminNotes = trim((string) ($_POST['admin_notes'] ?? ''));

        $updated = Database::reviewDocument($docId, $status, $adminNotes, (string) $admin['name']);
        if ($updated) {
            set_flash('success', 'Status verifikasi dokumen "' . $updated['doc_type'] . '" milik ' . $updated['user_name'] . ' berhasil diperbarui.');
        } else {
            set_flash('danger', 'Gagal memperbarui status dokumen.');
        }
        redirect_to('/admin.php?tab=documents');
    }

    if ($action === 'review_batch_documents') {
        $batchCode = trim((string) ($_POST['batch_code'] ?? ''));
        $status = (string) ($_POST['batch_status'] ?? 'approved');
        $batchNotes = trim((string) ($_POST['batch_notes'] ?? ''));

        $count = Database::reviewBatchDocuments($batchCode, $status, $batchNotes, (string) $admin['name']);
        if ($count > 0) {
            set_flash('success', $count . ' berkas pada paket ' . $batchCode . ' berhasil diperbarui sekaligus.');
        }
        redirect_to('/admin.php?tab=documents');
    }

    if ($action === 'delete_document') {
        $docId = (int) ($_POST['doc_id'] ?? 0);
        $deleted = Database::deleteDocument($docId);
        if ($deleted) {
            set_flash('success', 'Dokumen "' . $deleted['original_name'] . '" berhasil dihapus dari sistem.');
        }
        redirect_to('/admin.php?tab=documents');
    }

    if ($action === 'delete_behavior_log') {
        $logId = (int) ($_POST['log_id'] ?? 0);
        Database::deleteBehaviorById($logId);
        set_flash('success', 'Satu item riwayat perilaku user berhasil dihapus.');
        redirect_to('/admin.php?tab=behaviors');
    }

    if ($action === 'clear_behavior_logs') {
        $targetUser = ($_POST['clear_user_id'] ?? '') !== '' ? (int) $_POST['clear_user_id'] : null;
        $removedCount = Database::clearBehaviors($targetUser);
        set_flash('success', $removedCount . ' catatan perilaku user berhasil dibersihkan.');
        redirect_to('/admin.php?tab=behaviors');
    }

    if ($action === 'toggle_member_status') {
        $memberId = (int) ($_POST['member_id'] ?? 0);
        $updatedMember = Database::toggleMemberActive($memberId);
        if ($updatedMember) {
            $stateText = !empty($updatedMember['is_active']) ? 'diaktifkan kembali' : 'dinonaktifkan';
            set_flash('success', 'Akun Member "' . $updatedMember['name'] . '" berhasil ' . $stateText . '.');
        }
        redirect_to('/admin.php?tab=users');
    }

    if ($action === 'save_setup_security') {
        $locked = !empty($_POST['setup_admin_locked']);
        $secret = trim((string) ($_POST['setup_secret_code'] ?? ''));
        if (str_len($secret) < 4) {
            set_flash('danger', 'Kode Otorisasi Setup minimal 4 karakter.');
        } else {
            Database::updateSettings([
                'setup_admin_locked' => $locked,
                'setup_secret_code' => $secret,
            ]);
            set_flash('success', 'Pengaturan keamanan halaman setup_admin.php berhasil disimpan.');
        }
        redirect_to('/admin.php?tab=users');
    }
}

$allowedTabs = ['overview', 'documents', 'behaviors', 'users'];
$activeTab = in_array(($_GET['tab'] ?? 'overview'), $allowedTabs, true)
    ? (string) $_GET['tab']
    : 'overview';

$allUsers = Database::getUsers();
$allDocs = Database::getDocuments();
$allBehaviors = Database::getBehaviors();
$settings = Database::getSettings();

$members = array_values(array_filter($allUsers, static fn(array $u): bool => ($u['role'] ?? '') === 'member'));
$admins = array_values(array_filter($allUsers, static fn(array $u): bool => ($u['role'] ?? '') === 'admin'));

$pendingDocsCount = 0;
$docsByUser = [];
foreach ($allDocs as $d) {
    $uid = (int) ($d['user_id'] ?? 0);
    $docsByUser[$uid] = ($docsByUser[$uid] ?? 0) + 1;
    if (($d['status'] ?? 'pending') === 'pending') {
        $pendingDocsCount++;
    }
}

$clientBehaviors = array_values(array_filter(
    $allBehaviors,
    static fn(array $b): bool => ($b['user_role'] ?? '') !== 'admin'
));

$waClicksCount = 0;
$serviceInterestCounts = [];
foreach (array_keys($servicesCatalog) as $srvKey) {
    $serviceInterestCounts[$srvKey] = 0;
}

$categoryCounts = [
    'page' => 0,
    'service' => 0,
    'whatsapp' => 0,
    'document' => 0,
    'auth' => 0,
];

$userBehaviorSummary = [];

foreach ($clientBehaviors as $log) {
    $cat = (string) ($log['category'] ?? 'page');
    if (isset($categoryCounts[$cat])) {
        $categoryCounts[$cat]++;
    }
    if ($cat === 'whatsapp') {
        $waClicksCount++;
    }

    $srv = trim((string) ($log['service_interest'] ?? ''));
    if ($srv !== '') {
        $serviceInterestCounts[$srv] = ($serviceInterestCounts[$srv] ?? 0) + 1;
    }

    $uid = (int) ($log['user_id'] ?? 0);
    if ($uid > 0) {
        if (!isset($userBehaviorSummary[$uid])) {
            $userBehaviorSummary[$uid] = [
                'total_events' => 0,
                'wa_clicks' => 0,
                'last_seen' => $log['created_at'] ?? null,
                'last_device' => $log['device_summary'] ?? '-',
                'services' => [],
            ];
        }
        $userBehaviorSummary[$uid]['total_events']++;
        if ($cat === 'whatsapp') {
            $userBehaviorSummary[$uid]['wa_clicks']++;
        }
        if ($srv !== '') {
            $userBehaviorSummary[$uid]['services'][$srv] = ($userBehaviorSummary[$uid]['services'][$srv] ?? 0) + 1;
        }
    }
}

arsort($serviceInterestCounts);
$maxServiceCount = !empty($serviceInterestCounts) ? max(1, max($serviceInterestCounts)) : 1;

$filterDocStatus = trim((string) ($_GET['doc_status'] ?? ''));
$filterDocService = trim((string) ($_GET['doc_service'] ?? ''));
$filterDocUser = (int) ($_GET['doc_user'] ?? 0);

$filteredDocs = array_values(array_filter($allDocs, static function (array $d) use ($filterDocStatus, $filterDocService, $filterDocUser): bool {
    if ($filterDocStatus !== '' && ($d['status'] ?? '') !== $filterDocStatus) {
        return false;
    }
    if ($filterDocService !== '' && ($d['service_name'] ?? '') !== $filterDocService) {
        return false;
    }
    if ($filterDocUser > 0 && (int) ($d['user_id'] ?? 0) !== $filterDocUser) {
        return false;
    }
    return true;
}));

$filterBehUser = trim((string) ($_GET['beh_user'] ?? ''));
$filterBehCategory = trim((string) ($_GET['beh_cat'] ?? ''));
$filterBehQuery = str_lower(trim((string) ($_GET['q'] ?? '')));

$filteredBehaviors = array_values(array_filter($allBehaviors, static function (array $b) use ($filterBehUser, $filterBehCategory, $filterBehQuery): bool {
    if ($filterBehUser === 'guest' && ($b['user_role'] ?? '') !== 'guest') {
        return false;
    } elseif ($filterBehUser === 'member' && ($b['user_role'] ?? '') !== 'member') {
        return false;
    } elseif (ctype_digit($filterBehUser) && (int) $filterBehUser > 0 && (int) ($b['user_id'] ?? 0) !== (int) $filterBehUser) {
        return false;
    }

    if ($filterBehCategory !== '' && ($b['category'] ?? '') !== $filterBehCategory) {
        return false;
    }

    if ($filterBehQuery !== '') {
        $haystack = str_lower(
            ($b['user_name'] ?? '') . ' ' .
            ($b['user_email'] ?? '') . ' ' .
            ($b['description'] ?? '') . ' ' .
            ($b['service_interest'] ?? '') . ' ' .
            ($b['event_name'] ?? '')
        );
        if (strpos($haystack, $filterBehQuery) === false) {
            return false;
        }
    }

    return true;
}));

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin — Perilaku User &amp; Verifikasi Dokumen | Manda Grup Nusantara</title>
  <meta name="robots" content="noindex, nofollow">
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
      <a class="brand-logo" href="<?= e(app_url('index.php')) ?>">
        <img src="<?= e(asset_url('logo-manda.svg')) ?>" alt="Manda Grup Nusantara" width="185" height="48">
      </a>

      <nav class="admin-top-tabs" aria-label="Menu Panel Admin">
        <a class="<?= $activeTab === 'overview' ? 'is-active' : '' ?>" href="<?= e(app_url('admin.php')) ?>?tab=overview">Ringkasan Analitik</a>
        <a class="<?= $activeTab === 'documents' ? 'is-active' : '' ?>" href="<?= e(app_url('admin.php')) ?>?tab=documents">
          Dokumen Syarat
          <?php if ($pendingDocsCount > 0): ?>
            <span class="nav-counter"><?= $pendingDocsCount ?></span>
          <?php endif; ?>
        </a>
        <a class="<?= $activeTab === 'behaviors' ? 'is-active' : '' ?>" href="<?= e(app_url('admin.php')) ?>?tab=behaviors">Perilaku User</a>
        <a class="<?= $activeTab === 'users' ? 'is-active' : '' ?>" href="<?= e(app_url('admin.php')) ?>?tab=users">Kelola User</a>
      </nav>

      <div class="header-actions">
        <a class="btn btn-outline header-cta" href="<?= e(app_url('index.php')) ?>">Lihat Website</a>
        <form method="post" action="<?= e(app_url('logout.php')) ?>" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary header-cta">Keluar</button>
        </form>
      </div>
    </div>
  </header>

  <main class="portal-main">
    <div class="container">
      <div class="portal-welcome-banner admin-banner">
        <div>
          <span class="role-pill role-pill-admin">Administrator Sistem</span>
          <h1>Panel Kendali Manda Grup Nusantara</h1>
          <p>Selamat bertugas, <strong><?= e($admin['name']) ?></strong>. Pantau minat &amp; perilaku user secara menyeluruh serta periksa paket dokumen syarat legalitas yang diunggah Member.</p>
        </div>
        <div class="welcome-actions">
          <a class="btn btn-gold btn-sm" href="<?= e(app_url('admin.php')) ?>?export=behaviors">Unduh CSV Perilaku User</a>
        </div>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="status">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <div class="stats-grid-4">
        <div class="stat-card">
          <span class="stat-label">Total Member Terdaftar</span>
          <strong class="stat-value"><?= count($members) ?></strong>
          <small><?= count($admins) ?> akun Admin pengelola</small>
        </div>
        <div class="stat-card">
          <span class="stat-label">Interaksi Perilaku User</span>
          <strong class="stat-value"><?= count($clientBehaviors) ?></strong>
          <small>Aktivitas pengunjung &amp; member</small>
        </div>
        <div class="stat-card">
          <span class="stat-label">Dokumen Syarat Masuk</span>
          <strong class="stat-value text-gold"><?= count($allDocs) ?></strong>
          <small><strong><?= $pendingDocsCount ?></strong> menunggu pemeriksaan</small>
        </div>
        <div class="stat-card">
          <span class="stat-label">Klik Konsultasi WhatsApp</span>
          <strong class="stat-value text-success"><?= $waClicksCount ?></strong>
          <small>Sinyal niat pemesanan tinggi</small>
        </div>
      </div>

      <?php if ($activeTab === 'overview'): ?>
        <div class="admin-two-col">
          <section class="portal-card">
            <div class="portal-card-head">
              <h2>Peta Minat Layanan Berdasarkan Perilaku User</h2>
              <p>Dihitung dari klik paket harga, pembukaan tab syarat, konsultasi WA, dan pengunggahan dokumen.</p>
            </div>

            <div class="bar-chart-list">
              <?php foreach ($serviceInterestCounts as $srvName => $cnt): ?>
                <?php $pct = $cnt > 0 ? max(6, (int) round(($cnt / $maxServiceCount) * 100)) : 0; ?>
                <div class="bar-chart-row">
                  <div class="bar-chart-label">
                    <strong><?= e($srvName) ?></strong>
                    <span><?= (int) $cnt ?> interaksi</span>
                  </div>
                  <div class="bar-chart-track">
                    <div class="bar-chart-fill" style="width: <?= $pct ?>%;"></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </section>

          <section class="portal-card">
            <div class="portal-card-head">
              <h2>Distribusi Kategori Perilaku User</h2>
              <p>Ringkasan jenis interaksi yang dilakukan pengunjung &amp; member di situs.</p>
            </div>

            <div class="behavior-cat-grid">
              <div class="cat-metric">
                <span>Kunjungan &amp; FAQ</span>
                <strong><?= (int) $categoryCounts['page'] ?></strong>
              </div>
              <div class="cat-metric">
                <span>Eksplorasi Paket &amp; Syarat</span>
                <strong><?= (int) $categoryCounts['service'] ?></strong>
              </div>
              <div class="cat-metric">
                <span>Klik &amp; Form WhatsApp</span>
                <strong><?= (int) $categoryCounts['whatsapp'] ?></strong>
              </div>
              <div class="cat-metric">
                <span>Aktivitas Dokumen Syarat</span>
                <strong><?= (int) $categoryCounts['document'] ?></strong>
              </div>
              <div class="cat-metric">
                <span>Login &amp; Registrasi</span>
                <strong><?= (int) $categoryCounts['auth'] ?></strong>
              </div>
            </div>

            <div style="margin-top: 20px;">
              <a class="btn btn-outline btn-full" href="<?= e(app_url('admin.php')) ?>?tab=behaviors">Buka Log Detail Perilaku User &rarr;</a>
            </div>
          </section>
        </div>

        <section class="portal-card" style="margin-top: 24px;">
          <div class="portal-card-head">
            <h2>Pembacaan Profil Perilaku per Member</h2>
            <p>Memudahkan Admin membaca kecenderungan kebutuhan legalitas setiap Member sebelum melakukan tindak lanjut.</p>
          </div>

          <?php if (empty($members)): ?>
            <div class="empty-state">
              <strong>Belum ada Member terdaftar</strong>
              <p>Data profil perilaku per Member akan muncul otomatis setelah pengguna mendaftar melalui halaman registrasi.</p>
            </div>
          <?php else: ?>
            <div class="table-wrap">
              <table class="portal-table">
                <thead>
                  <tr>
                    <th>Member</th>
                    <th>Layanan Paling Diminati</th>
                    <th>Total Aktivitas</th>
                    <th>Klik WA</th>
                    <th>Dokumen Syarat</th>
                    <th>Perangkat &amp; Terakhir Aktif</th>
                    <th>Tindakan Cepat</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($members as $m): ?>
                    <?php
                      $uid = (int) $m['id'];
                      $sum = $userBehaviorSummary[$uid] ?? null;
                      $topService = 'Belum spesifik';
                      if ($sum && !empty($sum['services'])) {
                          arsort($sum['services']);
                          $topService = (string) array_key_first($sum['services']);
                      }
                      $docCnt = (int) ($docsByUser[$uid] ?? 0);
                    ?>
                    <tr>
                      <td>
                        <strong><?= e($m['name']) ?></strong><br>
                        <small><?= e($m['email']) ?> &middot; <?= e($m['phone'] ?: '-') ?></small>
                        <?php if (!empty($m['company_name'])): ?>
                          <br><span class="subtle-tag"><?= e($m['company_name']) ?></span>
                        <?php endif; ?>
                      </td>
                      <td><strong><?= e($topService) ?></strong></td>
                      <td><?= (int) ($sum['total_events'] ?? 0) ?> aksi</td>
                      <td><?= (int) ($sum['wa_clicks'] ?? 0) ?>x</td>
                      <td><?= $docCnt ?> file</td>
                      <td>
                        <small><?= e($sum['last_device'] ?? '-') ?></small><br>
                        <small><?= e(format_indo_datetime($sum['last_seen'] ?? ($m['last_login_at'] ?? $m['created_at']))) ?></small>
                      </td>
                      <td>
                        <div class="row-btns">
                          <a class="btn btn-outline btn-xs" href="<?= e(app_url('admin.php')) ?>?tab=behaviors&amp;beh_user=<?= $uid ?>">Baca Perilaku</a>
                          <a class="btn btn-primary btn-xs" href="<?= e(app_url('admin.php')) ?>?tab=documents&amp;doc_user=<?= $uid ?>">Lihat Dokumen (<?= $docCnt ?>)</a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <?php if ($activeTab === 'documents'): ?>
        <section class="portal-card">
          <div class="portal-card-head">
            <h2>Pemeriksaan &amp; Manajemen Paket Dokumen Syarat Member</h2>
            <p>Lihat pratinjau langsung seluruh berkas yang diunggah Member per paket pengiriman, lalu tetapkan status verifikasinya.</p>
          </div>

          <form method="get" action="<?= e(app_url('admin.php')) ?>" class="filter-bar">
            <input type="hidden" name="tab" value="documents">

            <select name="doc_status">
              <option value="">Semua Status Verifikasi</option>
              <option value="pending" <?= $filterDocStatus === 'pending' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
              <option value="approved" <?= $filterDocStatus === 'approved' ? 'selected' : '' ?>>Disetujui / Lengkap</option>
              <option value="revision" <?= $filterDocStatus === 'revision' ? 'selected' : '' ?>>Perlu Revisi</option>
            </select>

            <select name="doc_service">
              <option value="">Semua Layanan Legalitas</option>
              <?php foreach (array_keys($servicesCatalog) as $sName): ?>
                <option value="<?= e($sName) ?>" <?= $filterDocService === $sName ? 'selected' : '' ?>><?= e($sName) ?></option>
              <?php endforeach; ?>
            </select>

            <select name="doc_user">
              <option value="0">Semua Member</option>
              <?php foreach ($members as $m): ?>
                <option value="<?= (int) $m['id'] ?>" <?= $filterDocUser === (int) $m['id'] ? 'selected' : '' ?>>
                  <?= e($m['name'] . ' (' . $m['email'] . ')') ?>
                </option>
              <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-primary btn-sm">Terapkan Filter</button>
            <?php if ($filterDocStatus !== '' || $filterDocService !== '' || $filterDocUser > 0): ?>
              <a class="btn btn-outline btn-sm" href="<?= e(app_url('admin.php')) ?>?tab=documents">Reset</a>
            <?php endif; ?>
          </form>

          <?php if (empty($filteredDocs)): ?>
            <div class="empty-state">
              <strong>Tidak ada dokumen syarat yang ditemukan</strong>
              <p>Belum ada berkas yang diunggah pada kriteria filter ini.</p>
            </div>
          <?php else: ?>
            <?php
              $adminBatches = [];
              foreach ($filteredDocs as $docItem) {
                  $bKey = (string) ($docItem['batch_code'] ?? ('PKT-SINGLE-' . (int) $docItem['id']));
                  if (!isset($adminBatches[$bKey])) {
                      $adminBatches[$bKey] = [
                          'batch_code' => $bKey,
                          'user_name' => (string) ($docItem['user_name'] ?? '-'),
                          'user_email' => (string) ($docItem['user_email'] ?? ''),
                          'user_phone' => (string) ($docItem['user_phone'] ?? ''),
                          'service_name' => (string) ($docItem['service_name'] ?? '-'),
                          'member_notes' => (string) ($docItem['member_notes'] ?? ''),
                          'created_at' => $docItem['created_at'] ?? null,
                          'items' => [],
                      ];
                  }
                  $adminBatches[$bKey]['items'][] = $docItem;
              }
            ?>
            <div class="batch-groups-list">
              <?php foreach ($adminBatches as $batch): ?>
                <?php
                  $memberWaClean = preg_replace('/[^0-9]/', '', $batch['user_phone']);
                  if ($memberWaClean !== '' && str_starts_with($memberWaClean, '0')) {
                      $memberWaClean = '62' . substr($memberWaClean, 1);
                  }
                ?>
                <article class="batch-group-card">
                  <div class="batch-group-head">
                    <div>
                      <span class="doc-service-tag"><?= e($batch['service_name']) ?></span>
                      <h3>
                        <?= e($batch['user_name']) ?>
                        <small style="font-weight:500; color:var(--text-muted);">(<?= e($batch['user_email']) ?>)</small>
                      </h3>
                      <p class="doc-meta">
                        Kode Paket: <code><?= e($batch['batch_code']) ?></code>
                        &middot; <?= count($batch['items']) ?> berkas syarat
                        &middot; <?= e(format_indo_datetime($batch['created_at'])) ?>
                      </p>
                    </div>
                    <div class="row-btns">
                      <?php if ($memberWaClean !== ''): ?>
                        <a
                          class="btn btn-whatsapp btn-sm"
                          href="https://wa.me/<?= e($memberWaClean) ?>?text=<?= rawurlencode('Halo Bapak/Ibu ' . $batch['user_name'] . ', kami dari Admin Manda Grup Nusantara terkait paket dokumen syarat (' . $batch['batch_code'] . ') untuk layanan ' . $batch['service_name'] . '.') ?>"
                          target="_blank"
                          rel="noopener noreferrer"
                        >
                          Hubungi WA Member
                        </a>
                      <?php endif; ?>
                      <?php if (!str_starts_with($batch['batch_code'], 'PKT-SINGLE-')): ?>
                        <form method="post" action="<?= e(app_url('admin.php')) ?>" class="inline-form">
                          <?= csrf_field() ?>
                          <input type="hidden" name="admin_action" value="review_batch_documents">
                          <input type="hidden" name="return_tab" value="documents">
                          <input type="hidden" name="batch_code" value="<?= e($batch['batch_code']) ?>">
                          <input type="hidden" name="batch_status" value="approved">
                          <input type="hidden" name="batch_notes" value="Seluruh berkas persyaratan paket telah diperiksa dan lengkap.">
                          <button type="submit" class="btn btn-gold btn-sm">Setujui Semua Berkas Paket Ini</button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </div>

                  <?php if ($batch['member_notes'] !== ''): ?>
                    <div class="doc-note-box" style="margin-bottom: 14px;">
                      <strong>Catatan Pengajuan Member:</strong> <?= e($batch['member_notes']) ?>
                    </div>
                  <?php endif; ?>

                  <div class="admin-docs-grid">
                    <?php foreach ($batch['items'] as $doc): ?>
                      <?php
                        $st = (string) ($doc['status'] ?? 'pending');
                        $chipClass = $st === 'approved' ? 'chip-approved' : ($st === 'revision' ? 'chip-revision' : 'chip-pending');
                        $statusLabel = $st === 'approved' ? 'Disetujui / Lengkap' : ($st === 'revision' ? 'Perlu Revisi' : 'Menunggu Verifikasi');
                      ?>
                      <div class="admin-doc-subcard">
                        <div class="doc-item-top">
                          <div>
                            <strong><?= e($doc['doc_type']) ?></strong>
                            <p class="doc-meta">
                              File: <code><?= e($doc['original_name']) ?></code> (<?= e(format_bytes((int) $doc['file_size'])) ?>)
                            </p>
                          </div>
                          <span class="status-chip <?= $chipClass ?>"><?= e($statusLabel) ?></span>
                        </div>

                        <div class="doc-item-actions" style="margin-bottom: 10px;">
                          <button
                            type="button"
                            class="btn btn-primary btn-xs"
                            data-preview-doc="<?= e(app_url('view_document.php')) ?>?id=<?= (int) $doc['id'] ?>"
                            data-preview-mime="<?= e($doc['mime_type']) ?>"
                            data-preview-title="<?= e($doc['user_name'] . ' — ' . $doc['doc_type'] . ' (' . $doc['original_name'] . ')') ?>"
                          >
                            Lihat Dokumen
                          </button>
                          <a class="btn btn-outline btn-xs" href="<?= e(app_url('view_document.php')) ?>?id=<?= (int) $doc['id'] ?>&amp;download=1">
                            Unduh File
                          </a>
                          <form method="post" action="<?= e(app_url('admin.php')) ?>" class="inline-form" data-confirm="Hapus permanen berkas ini?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="admin_action" value="delete_document">
                            <input type="hidden" name="return_tab" value="documents">
                            <input type="hidden" name="doc_id" value="<?= (int) $doc['id'] ?>">
                            <button type="submit" class="btn btn-danger-outline btn-xs">Hapus</button>
                          </form>
                        </div>

                        <form method="post" action="<?= e(app_url('admin.php')) ?>" class="review-box">
                          <?= csrf_field() ?>
                          <input type="hidden" name="admin_action" value="review_document">
                          <input type="hidden" name="return_tab" value="documents">
                          <input type="hidden" name="doc_id" value="<?= (int) $doc['id'] ?>">

                          <div class="review-row">
                            <div class="form-field">
                              <select name="status" aria-label="Status pemeriksaan dokumen">
                                <option value="pending" <?= $st === 'pending' ? 'selected' : '' ?>>Menunggu Verifikasi</option>
                                <option value="approved" <?= $st === 'approved' ? 'selected' : '' ?>>Setujui / Lengkap</option>
                                <option value="revision" <?= $st === 'revision' ? 'selected' : '' ?>>Perlu Revisi</option>
                              </select>
                            </div>
                            <div class="form-field">
                              <input
                                type="text"
                                name="admin_notes"
                                value="<?= e($doc['admin_notes'] ?? '') ?>"
                                placeholder="Catatan verifikasi untuk berkas ini..."
                              >
                            </div>
                            <button type="submit" class="btn btn-outline btn-xs">Simpan</button>
                          </div>
                        </form>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <?php if ($activeTab === 'behaviors'): ?>
        <section class="portal-card">
          <div class="portal-card-head">
            <div class="head-flex">
              <div>
                <h2>Manajemen &amp; Pembacaan Log Perilaku User (<?= count($filteredBehaviors) ?>)</h2>
                <p>Rekaman kronologis aktivitas pengunjung dan Member: layanan yang dilihat, tab syarat yang dibuka, klik WhatsApp, login, hingga upload dokumen.</p>
              </div>
              <div class="row-btns">
                <a class="btn btn-outline btn-sm" href="<?= e(app_url('admin.php')) ?>?export=behaviors">Ekspor CSV</a>
                <form method="post" action="<?= e(app_url('admin.php')) ?>" class="inline-form" data-confirm="Bersihkan catatan log perilaku user sesuai pilihan?">
                  <?= csrf_field() ?>
                  <input type="hidden" name="admin_action" value="clear_behavior_logs">
                  <input type="hidden" name="return_tab" value="behaviors">
                  <input type="hidden" name="clear_user_id" value="<?= ctype_digit($filterBehUser) ? (int) $filterBehUser : '' ?>">
                  <button type="submit" class="btn btn-danger-outline btn-sm">
                    <?= ctype_digit($filterBehUser) && (int) $filterBehUser > 0 ? 'Bersihkan Log Member Ini' : 'Bersihkan Semua Log' ?>
                  </button>
                </form>
              </div>
            </div>
          </div>

          <form method="get" action="<?= e(app_url('admin.php')) ?>" class="filter-bar">
            <input type="hidden" name="tab" value="behaviors">

            <select name="beh_user">
              <option value="">Semua Pengunjung &amp; User</option>
              <option value="member" <?= $filterBehUser === 'member' ? 'selected' : '' ?>>Hanya Member Login</option>
              <option value="guest" <?= $filterBehUser === 'guest' ? 'selected' : '' ?>>Hanya Pengunjung (Guest)</option>
              <?php foreach ($members as $m): ?>
                <option value="<?= (int) $m['id'] ?>" <?= $filterBehUser === (string) $m['id'] ? 'selected' : '' ?>>
                  Member: <?= e($m['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>

            <select name="beh_cat">
              <option value="">Semua Kategori Aktivitas</option>
              <option value="service" <?= $filterBehCategory === 'service' ? 'selected' : '' ?>>Interaksi Layanan &amp; Syarat</option>
              <option value="whatsapp" <?= $filterBehCategory === 'whatsapp' ? 'selected' : '' ?>>Klik &amp; Form WhatsApp</option>
              <option value="document" <?= $filterBehCategory === 'document' ? 'selected' : '' ?>>Upload &amp; Aksi Dokumen</option>
              <option value="auth" <?= $filterBehCategory === 'auth' ? 'selected' : '' ?>>Autentikasi (Login / Daftar)</option>
              <option value="page" <?= $filterBehCategory === 'page' ? 'selected' : '' ?>>Kunjungan Halaman &amp; FAQ</option>
            </select>

            <input type="search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Cari aktivitas / nama / layanan...">

            <button type="submit" class="btn btn-primary btn-sm">Cari &amp; Filter</button>
            <?php if ($filterBehUser !== '' || $filterBehCategory !== '' || $filterBehQuery !== ''): ?>
              <a class="btn btn-outline btn-sm" href="<?= e(app_url('admin.php')) ?>?tab=behaviors">Reset</a>
            <?php endif; ?>
          </form>

          <?php if (empty($filteredBehaviors)): ?>
            <div class="empty-state">
              <strong>Tidak ada catatan perilaku user</strong>
              <p>Belum ada aktivitas yang cocok dengan filter pencarian Anda.</p>
            </div>
          <?php else: ?>
            <div class="table-wrap">
              <table class="portal-table">
                <thead>
                  <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Kategori</th>
                    <th>Deskripsi Perilaku &amp; Minat</th>
                    <th>Halaman</th>
                    <th>Perangkat &amp; IP</th>
                    <th>Kelola</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach (array_slice($filteredBehaviors, 0, 250) as $log): ?>
                    <tr>
                      <td class="nowrap"><small><?= e(format_indo_datetime($log['created_at'] ?? null)) ?></small></td>
                      <td>
                        <strong><?= e($log['user_name'] ?? 'Pengunjung') ?></strong><br>
                        <span class="role-badge role-badge-<?= e($log['user_role'] ?? 'guest') ?>">
                          <?= e(strtoupper((string) ($log['user_role'] ?? 'guest'))) ?>
                        </span>
                      </td>
                      <td>
                        <span class="cat-badge cat-<?= e($log['category'] ?? 'page') ?>">
                          <?= e(strtoupper((string) ($log['category'] ?? 'page'))) ?>
                        </span>
                      </td>
                      <td>
                        <?= e($log['description'] ?? '') ?>
                        <?php if (!empty($log['service_interest'])): ?>
                          <br><span class="subtle-tag">Minat: <?= e($log['service_interest']) ?></span>
                        <?php endif; ?>
                      </td>
                      <td><code><?= e($log['page_path'] ?? '-') ?></code></td>
                      <td>
                        <small><?= e($log['device_summary'] ?? '-') ?></small><br>
                        <small style="color:#888;"><?= e($log['ip_address'] ?? '-') ?></small>
                      </td>
                      <td>
                        <form method="post" action="<?= e(app_url('admin.php')) ?>" class="inline-form">
                          <?= csrf_field() ?>
                          <input type="hidden" name="admin_action" value="delete_behavior_log">
                          <input type="hidden" name="return_tab" value="behaviors">
                          <input type="hidden" name="log_id" value="<?= (int) $log['id'] ?>">
                          <button type="submit" class="btn btn-danger-outline btn-xs" title="Hapus baris log ini">Hapus</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <?php if ($activeTab === 'users'): ?>
        <div class="admin-two-col">
          <section class="portal-card">
            <div class="portal-card-head">
              <h2>Daftar Akun Member (<?= count($members) ?>)</h2>
              <p>Kelola status akses akun Member serta pintasan pemeriksaan perilaku dan dokumen.</p>
            </div>

            <?php if (empty($members)): ?>
              <div class="empty-state">
                <strong>Belum ada akun Member</strong>
                <p>Pengguna baru yang mendaftar melalui form registrasi akan tampil di daftar ini.</p>
              </div>
            <?php else: ?>
              <div class="table-wrap">
                <table class="portal-table">
                  <thead>
                    <tr>
                      <th>Nama &amp; Kontak</th>
                      <th>Username</th>
                      <th>Status</th>
                      <th>Aksi Kelola</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($members as $m): ?>
                      <?php $active = !empty($m['is_active']); ?>
                      <tr>
                        <td>
                          <strong><?= e($m['name']) ?></strong><br>
                          <small><?= e($m['email']) ?> &middot; <?= e($m['phone'] ?: '-') ?></small>
                        </td>
                        <td><code><?= e($m['username']) ?></code></td>
                        <td>
                          <span class="status-chip <?= $active ? 'chip-approved' : 'chip-revision' ?>">
                            <?= $active ? 'Aktif' : 'Nonaktif' ?>
                          </span>
                        </td>
                        <td>
                          <div class="row-btns">
                            <a class="btn btn-outline btn-xs" href="<?= e(app_url('admin.php')) ?>?tab=behaviors&amp;beh_user=<?= (int) $m['id'] ?>">Perilaku</a>
                            <a class="btn btn-outline btn-xs" href="<?= e(app_url('admin.php')) ?>?tab=documents&amp;doc_user=<?= (int) $m['id'] ?>">Dokumen</a>
                            <form method="post" action="<?= e(app_url('admin.php')) ?>" class="inline-form">
                              <?= csrf_field() ?>
                              <input type="hidden" name="admin_action" value="toggle_member_status">
                              <input type="hidden" name="return_tab" value="users">
                              <input type="hidden" name="member_id" value="<?= (int) $m['id'] ?>">
                              <button type="submit" class="btn <?= $active ? 'btn-danger-outline' : 'btn-primary' ?> btn-xs">
                                <?= $active ? 'Nonaktifkan' : 'Aktifkan' ?>
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </section>

          <section class="portal-card">
            <div class="portal-card-head">
              <h2>Keamanan Setup Admin (<code>setup_admin.php</code>)</h2>
              <p>Atur penguncian halaman registrasi Admin agar hanya pihak berwenang yang dapat menambah akun Admin baru.</p>
            </div>

            <form method="post" action="<?= e(app_url('admin.php')) ?>" class="portal-form">
              <?= csrf_field() ?>
              <input type="hidden" name="admin_action" value="save_setup_security">
              <input type="hidden" name="return_tab" value="users">

              <label class="checkbox-row">
                <input type="checkbox" name="setup_admin_locked" value="1" <?= !empty($settings['setup_admin_locked']) ? 'checked' : '' ?>>
                <span><strong>Kunci Halaman Setup Admin</strong> (wajibkan Kode Otorisasi saat menambah Admin di luar sesi login Admin)</span>
              </label>

              <div class="form-field">
                <label for="setup-secret">Kode Otorisasi Setup</label>
                <input
                  type="text"
                  id="setup-secret"
                  name="setup_secret_code"
                  value="<?= e($settings['setup_secret_code']) ?>"
                  required
                >
              </div>

              <button type="submit" class="btn btn-primary btn-full">Simpan Pengaturan Keamanan</button>
            </form>

            <hr class="card-divider">

            <h3 style="font-size:15px; margin-bottom:10px;">Daftar Administrator Terdaftar (<?= count($admins) ?>)</h3>
            <ul class="simple-admin-list">
              <?php foreach ($admins as $adm): ?>
                <li>
                  <strong><?= e($adm['name']) ?></strong> (<code><?= e($adm['username']) ?></code>) — <?= e($adm['email']) ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <a class="btn btn-outline btn-sm" href="<?= e(app_url('setup_admin.php')) ?>" style="margin-top:10px;">+ Buka Halaman Setup Admin</a>
          </section>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <div class="doc-modal" id="doc-preview-modal" role="dialog" aria-modal="true" aria-labelledby="doc-modal-title" hidden>
    <div class="doc-modal-dialog">
      <div class="doc-modal-header">
        <h3 id="doc-modal-title">Pratinjau Dokumen Syarat</h3>
        <button type="button" class="doc-modal-close" id="doc-modal-close" aria-label="Tutup pratinjau">&times;</button>
      </div>
      <div class="doc-modal-body" id="doc-modal-body"></div>
    </div>
  </div>

  <?php render_portal_footer(); ?>

  <script src="<?= e(asset_url('portal.js')) ?>" defer></script>
</body>
</html>
