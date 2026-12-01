<?php
declare(strict_types=1);

require_once __DIR__ . '/_layout.php';

$user = Auth::requireRole('member');
$servicesCatalog = legal_services_catalog();
$requirementSlots = service_requirement_slots();
$maxFileBytes = max_upload_bytes();
$maxTotalPostBytes = post_max_bytes();

$pvCookie = get_signed_cookie('MANDA_PV') ?? [];
$now = time();
if (($now - (int) ($pvCookie['member'] ?? 0)) > 60) {
    $pvCookie['member'] = $now;
    set_signed_cookie('MANDA_PV', $pvCookie, 1800);
    Database::logBehavior(
        'page',
        'visit_member_dashboard',
        'Membuka Dashboard Member & formulir unggah dokumen syarat terpadu',
        null,
        'member.php',
        $user
    );
}

$selectedService = trim((string) ($_GET['service'] ?? ''));
if (!array_key_exists($selectedService, $servicesCatalog)) {
    $selectedService = 'Jasa Pendirian PT Badan';
}

$errorMsg = '';

function collect_slot_files(array $filesRoot): array
{
    $normalized = [];
    if (empty($filesRoot['name']) || !is_array($filesRoot['name'])) {
        return $normalized;
    }

    foreach ($filesRoot['name'] as $slotKey => $names) {
        $slotKey = (string) $slotKey;
        if (!is_array($names)) {
            $err = (int) ($filesRoot['error'][$slotKey] ?? UPLOAD_ERR_NO_FILE);
            if ($err !== UPLOAD_ERR_NO_FILE) {
                $normalized[$slotKey][] = [
                    'name' => (string) $names,
                    'tmp_name' => (string) ($filesRoot['tmp_name'][$slotKey] ?? ''),
                    'error' => $err,
                    'size' => (int) ($filesRoot['size'][$slotKey] ?? 0),
                ];
            }
            continue;
        }

        foreach ($names as $idx => $singleName) {
            $err = (int) ($filesRoot['error'][$slotKey][$idx] ?? UPLOAD_ERR_NO_FILE);
            if ($err === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $normalized[$slotKey][] = [
                'name' => (string) $singleName,
                'tmp_name' => (string) ($filesRoot['tmp_name'][$slotKey][$idx] ?? ''),
                'error' => $err,
                'size' => (int) ($filesRoot['size'][$slotKey][$idx] ?? 0),
            ];
        }
    }

    return $normalized;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['member_action'] ?? '');

    if (empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $errorMsg = 'Total ukuran seluruh file yang diunggah melebihi batas pengiriman server (' . format_bytes($maxTotalPostBytes) . '). Silakan kompres file Anda terlebih dahulu.';
    } elseif (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
    } elseif ($action === 'upload_documents_batch') {
        $serviceName = trim((string) ($_POST['service_name'] ?? ''));
        $memberNotes = trim((string) ($_POST['member_notes'] ?? ''));

        if (array_key_exists($serviceName, $servicesCatalog)) {
            $selectedService = $serviceName;
        }

        if (!array_key_exists($serviceName, $servicesCatalog)) {
            $errorMsg = 'Pilih jenis layanan legalitas yang valid.';
        } else {
            $slotFiles = isset($_FILES['docs']) && is_array($_FILES['docs'])
                ? collect_slot_files($_FILES['docs'])
                : [];

            $validatedQueue = [];
            foreach ($slotFiles as $slotKey => $items) {
                if (!isset($requirementSlots[$slotKey])) {
                    continue;
                }
                $slotMeta = $requirementSlots[$slotKey];
                if (!in_array($serviceName, $slotMeta['services'], true)) {
                    continue;
                }

                foreach ($items as $fileItem) {
                    $err = $fileItem['error'];
                    $origName = basename($fileItem['name'] !== '' ? $fileItem['name'] : 'dokumen');
                    $origName = preg_replace('/[^\w\s.\-()]/u', '_', $origName) ?: 'dokumen';

                    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                        $errorMsg = 'File "' . $origName . '" pada bagian ' . $slotMeta['label'] . ' melebihi batas ukuran per file (' . format_bytes($maxFileBytes) . ').';
                        break 2;
                    }
                    if ($err !== UPLOAD_ERR_OK) {
                        $errorMsg = 'Gagal mengunggah file "' . $origName . '" (Kode error: ' . $err . ').';
                        break 2;
                    }
                    if ($fileItem['size'] <= 0 || $fileItem['size'] > $maxFileBytes) {
                        $errorMsg = 'Ukuran file "' . $origName . '" harus di antara 1 KB hingga ' . format_bytes($maxFileBytes) . '.';
                        break 2;
                    }

                    $detected = detect_uploaded_mime($fileItem['tmp_name']);
                    if ($detected === null) {
                        $errorMsg = 'Format file "' . $origName . '" tidak didukung. Gunakan format PDF, JPG, PNG, atau WEBP.';
                        break 2;
                    }

                    $validatedQueue[] = [
                        'slot_key' => $slotKey,
                        'doc_type' => (string) $slotMeta['label'],
                        'original_name' => $origName,
                        'tmp_name' => $fileItem['tmp_name'],
                        'file_size' => $fileItem['size'],
                        'mime_type' => $detected['mime'],
                        'ext' => $detected['ext'],
                    ];
                }
            }

            if ($errorMsg === '' && empty($validatedQueue)) {
                $errorMsg = 'Silakan pilih minimal satu atau seluruh berkas dokumen syarat yang akan diunggah.';
            }

            if ($errorMsg === '') {
                if (!is_dir(STORAGE_UPLOAD_DIR)) {
                    mkdir(STORAGE_UPLOAD_DIR, 0755, true);
                }

                $batchCode = 'PKT-' . date('Ymd-His') . '-' . strtoupper(bin2hex(random_bytes(2)));
                $savedLabels = [];

                foreach ($validatedQueue as $q) {
                    $storedName = 'doc_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $q['ext'];
                    $destPath = STORAGE_UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedName;

                    if (move_uploaded_file($q['tmp_name'], $destPath)) {
                        Database::addDocument([
                            'batch_code' => $batchCode,
                            'user_id' => (int) $user['id'],
                            'user_name' => (string) $user['name'],
                            'user_email' => (string) $user['email'],
                            'user_phone' => (string) ($user['phone'] ?? ''),
                            'service_name' => $serviceName,
                            'slot_key' => $q['slot_key'],
                            'doc_type' => $q['doc_type'],
                            'original_name' => $q['original_name'],
                            'stored_name' => $storedName,
                            'mime_type' => $q['mime_type'],
                            'file_size' => $q['file_size'],
                            'member_notes' => $memberNotes,
                        ]);
                        $savedLabels[] = $q['doc_type'];
                    }
                }

                $totalSaved = count($savedLabels);
                if ($totalSaved > 0) {
                    $uniqueTypes = implode(', ', array_unique($savedLabels));
                    Database::logBehavior(
                        'document',
                        'upload_documents_batch',
                        'Mengunggah ' . $totalSaved . ' dokumen syarat sekaligus (' . $uniqueTypes . ') untuk layanan ' . $serviceName,
                        $serviceName,
                        'member.php',
                        $user
                    );

                    set_flash('success', $totalSaved . ' dokumen syarat berhasil diunggah sekaligus dalam paket ' . $batchCode . ' dan siap diperiksa Admin.');
                    redirect_to('/member.php?service=' . rawurlencode($serviceName));
                } else {
                    $errorMsg = 'Gagal menyimpan berkas ke penyimpanan server.';
                }
            }
        }
    } elseif ($action === 'delete_own_document') {
        $docId = (int) ($_POST['doc_id'] ?? 0);
        $existing = Database::findDocumentById($docId);

        if (!$existing || (int) ($existing['user_id'] ?? 0) !== (int) $user['id']) {
            $errorMsg = 'Dokumen tidak ditemukan atau Anda tidak memiliki akses.';
        } elseif (($existing['status'] ?? '') === 'approved') {
            $errorMsg = 'Dokumen yang sudah disetujui Admin tidak dapat dihapus sendiri.';
        } else {
            Database::deleteDocument($docId);
            Database::logBehavior(
                'document',
                'delete_own_document',
                'Menghapus dokumen "' . ($existing['doc_type'] ?? '') . '" pada layanan ' . ($existing['service_name'] ?? ''),
                (string) ($existing['service_name'] ?? ''),
                'member.php',
                $user
            );
            set_flash('success', 'Dokumen berhasil dihapus.');
            redirect_to('/member.php');
        }
    }
}

$flash = get_flash();
$myDocs = Database::getDocuments((int) $user['id']);

$countPending = 0;
$countApproved = 0;
$countRevision = 0;
$groupedBatches = [];

foreach ($myDocs as $d) {
    $st = (string) ($d['status'] ?? 'pending');
    if ($st === 'approved') {
        $countApproved++;
    } elseif ($st === 'revision') {
        $countRevision++;
    } else {
        $countPending++;
    }

    $bCode = (string) ($d['batch_code'] ?? ('PKT-SINGLE-' . (int) $d['id']));
    if (!isset($groupedBatches[$bCode])) {
        $groupedBatches[$bCode] = [
            'batch_code' => $bCode,
            'service_name' => (string) ($d['service_name'] ?? '-'),
            'created_at' => $d['created_at'] ?? null,
            'member_notes' => (string) ($d['member_notes'] ?? ''),
            'items' => [],
        ];
    }
    $groupedBatches[$bCode]['items'][] = $d;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Member &amp; Upload Dokumen Syarat | Manda Grup Nusantara</title>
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
      <div class="header-actions">
        <a class="btn btn-outline header-cta" href="<?= e(app_url('index.php')) ?>">Beranda Layanan</a>
        <form method="post" action="<?= e(app_url('logout.php')) ?>" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary header-cta">Keluar</button>
        </form>
      </div>
    </div>
  </header>

  <main class="portal-main">
    <div class="container">
      <div class="portal-welcome-banner">
        <div>
          <span class="role-pill role-pill-member">Akun Member Resmi</span>
          <h1>Halo, <?= e($user['name']) ?>!</h1>
          <p>
            Pilih layanan legalitas tujuan Anda dan unggah <strong>seluruh dokumen syarat sekaligus dalam 1 formulir</strong> tanpa perlu kirim satu per satu.
          </p>
        </div>
        <div class="welcome-actions">
          <a
            class="btn btn-whatsapp"
            href="https://wa.me/<?= e(WA_ADMIN_NUMBER) ?>?text=<?= rawurlencode('Halo Manda Grup Nusantara, saya ' . $user['name'] . ' (' . $user['email'] . ') sudah mengunggah dokumen syarat di portal Member dan ingin konfirmasi pengurusan.') ?>"
            target="_blank"
            rel="noopener noreferrer"
          >
            Hubungi Kami
          </a>
        </div>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>" role="status">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <?php if ($errorMsg !== ''): ?>
        <div class="alert alert-danger" role="alert">
          <?= e($errorMsg) ?>
        </div>
      <?php endif; ?>

      <div class="stats-grid-4">
        <div class="stat-card">
          <span class="stat-label">Total Berkas Diunggah</span>
          <strong class="stat-value"><?= count($myDocs) ?></strong>
          <small><?= count($groupedBatches) ?> paket pengiriman</small>
        </div>
        <div class="stat-card">
          <span class="stat-label">Menunggu Pemeriksaan</span>
          <strong class="stat-value text-gold"><?= $countPending ?></strong>
          <small>Sedang ditinjau Admin</small>
        </div>
        <div class="stat-card">
          <span class="stat-label">Disetujui / Lengkap</span>
          <strong class="stat-value text-success"><?= $countApproved ?></strong>
          <small>Dokumen dinyatakan sesuai</small>
        </div>
        <div class="stat-card">
          <span class="stat-label">Perlu Revisi</span>
          <strong class="stat-value text-danger"><?= $countRevision ?></strong>
          <small>Cek catatan revisi Admin</small>
        </div>
      </div>

      <section class="portal-card" style="margin-bottom: 26px;">
        <div class="portal-card-head">
          <h2>Formulir Upload Dokumen Syarat Terpadu</h2>
          <p>
            Lengkapi seluruh berkas persyaratan layanan pilihan Anda langsung di bawah ini lalu klik <strong>Unggah Semua Dokumen Sekaligus</strong>.
            Format didukung: <strong>PDF, JPG, PNG, WEBP</strong> (Maks. <?= e(format_bytes($maxFileBytes)) ?>/file, total pengiriman maks. <?= e(format_bytes($maxTotalPostBytes)) ?>).
          </p>
        </div>

        <form
          method="post"
          action="<?= e(app_url('member.php')) ?>"
          enctype="multipart/form-data"
          class="portal-form"
          id="unified-upload-form"
          data-max-file-bytes="<?= (int) $maxFileBytes ?>"
          data-max-post-bytes="<?= (int) $maxTotalPostBytes ?>"
        >
          <?= csrf_field() ?>
          <input type="hidden" name="member_action" value="upload_documents_batch">

          <div class="form-field">
            <label for="service-name">1. Pilih Layanan Legalitas Tujuan</label>
            <select id="service-name" name="service_name" required>
              <?php foreach ($servicesCatalog as $srvName => $srvPrice): ?>
                <option value="<?= e($srvName) ?>" <?= $selectedService === $srvName ? 'selected' : '' ?>>
                  <?= e($srvName . ' (' . $srvPrice . ')') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-field">
            <label>2. Lampirkan Seluruh Dokumen Persyaratan</label>
            <div class="upload-slots-grid" id="upload-slots-grid">
              <?php foreach ($requirementSlots as $slotKey => $slot): ?>
                <?php
                  $isVisible = in_array($selectedService, $slot['services'], true);
                  $servicesJson = json_encode($slot['services'], JSON_UNESCAPED_UNICODE);
                ?>
                <div
                  class="upload-slot-card"
                  data-slot-card
                  data-services="<?= e($servicesJson) ?>"
                  <?= $isVisible ? '' : 'hidden' ?>
                >
                  <div class="upload-slot-top">
                    <div>
                      <strong class="upload-slot-title"><?= e($slot['label']) ?></strong>
                      <p class="upload-slot-hint"><?= e($slot['hint']) ?></p>
                    </div>
                    <span class="slot-tag <?= $slot['required_badge'] ? 'slot-tag-main' : 'slot-tag-opt' ?>">
                      <?= $slot['required_badge'] ? 'Dokumen Utama' : 'Opsional' ?>
                    </span>
                  </div>

                  <div class="upload-slot-input-wrap">
                    <input
                      type="file"
                      id="slot-<?= e($slotKey) ?>"
                      name="docs[<?= e($slotKey) ?>][]"
                      accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                      <?= !empty($slot['multiple']) ? 'multiple' : '' ?>
                      <?= $isVisible ? '' : 'disabled' ?>
                      data-slot-input
                    >
                    <small class="slot-selected-info" data-slot-status>Belum ada file dipilih</small>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="form-field">
            <label for="member-notes">3. Rencana Nama Perusahaan, KBLI &amp; Catatan Pengajuan (Opsional)</label>
            <textarea
              id="member-notes"
              name="member_notes"
              rows="3"
              placeholder="Contoh: Opsi Nama PT: 1. PT Maju Karya Nusantara, 2. PT Sentosa Abadi Nusantara | Bidang usaha: Perdagangan Besar & Jasa Konsultasi..."
            ></textarea>
          </div>

          <div class="batch-upload-bar">
            <div class="batch-summary-text" id="batch-summary-text">
              Pilih berkas dokumen syarat di atas untuk diunggah sekaligus dalam 1 paket.
            </div>
            <button type="submit" class="btn btn-primary" id="batch-submit-btn">
              Unggah Semua Dokumen Sekaligus
            </button>
          </div>
        </form>
      </section>

      <section class="portal-card">
        <div class="portal-card-head">
          <h2>Riwayat Paket Dokumen Syarat Saya (<?= count($myDocs) ?> Berkas)</h2>
          <p>Seluruh dokumen yang Anda kirimkan ditampilkan per paket pengajuan beserta status pemeriksaan Admin.</p>
        </div>

        <?php if (empty($groupedBatches)): ?>
          <div class="empty-state">
            <strong>Belum ada dokumen yang diunggah</strong>
            <p>Gunakan formulir terpadu di atas untuk mengunggah seluruh dokumen syarat Anda sekaligus.</p>
          </div>
        <?php else: ?>
          <div class="batch-groups-list">
            <?php foreach ($groupedBatches as $batch): ?>
              <div class="batch-group-card">
                <div class="batch-group-head">
                  <div>
                    <span class="doc-service-tag"><?= e($batch['service_name']) ?></span>
                    <h3>Paket Pengiriman <code><?= e($batch['batch_code']) ?></code></h3>
                    <small class="doc-meta">Dikirim pada <?= e(format_indo_datetime($batch['created_at'])) ?> &middot; <?= count($batch['items']) ?> berkas</small>
                  </div>
                </div>

                <?php if ($batch['member_notes'] !== ''): ?>
                  <div class="doc-note-box" style="margin-bottom: 14px;">
                    <strong>Keterangan Pengajuan:</strong> <?= e($batch['member_notes']) ?>
                  </div>
                <?php endif; ?>

                <div class="batch-files-table-wrap">
                  <table class="portal-table batch-files-table">
                    <thead>
                      <tr>
                        <th>Jenis Dokumen</th>
                        <th>Nama File &amp; Ukuran</th>
                        <th>Status Verifikasi</th>
                        <th>Catatan Admin</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($batch['items'] as $doc): ?>
                        <?php
                          $st = (string) ($doc['status'] ?? 'pending');
                          $chipClass = $st === 'approved' ? 'chip-approved' : ($st === 'revision' ? 'chip-revision' : 'chip-pending');
                          $statusLabel = $st === 'approved' ? 'Disetujui' : ($st === 'revision' ? 'Perlu Revisi' : 'Menunggu');
                        ?>
                        <tr>
                          <td><strong><?= e($doc['doc_type']) ?></strong></td>
                          <td>
                            <code><?= e($doc['original_name']) ?></code><br>
                            <small><?= e(format_bytes((int) $doc['file_size'])) ?></small>
                          </td>
                          <td><span class="status-chip <?= $chipClass ?>"><?= e($statusLabel) ?></span></td>
                          <td>
                            <?php if (!empty($doc['admin_notes'])): ?>
                              <span><?= e($doc['admin_notes']) ?></span>
                            <?php else: ?>
                              <small style="color:#888;">-</small>
                            <?php endif; ?>
                          </td>
                          <td>
                            <div class="row-btns">
                              <button
                                type="button"
                                class="btn btn-outline btn-xs"
                                data-preview-doc="<?= e(app_url('view_document.php')) ?>?id=<?= (int) $doc['id'] ?>"
                                data-preview-mime="<?= e($doc['mime_type']) ?>"
                                data-preview-title="<?= e($doc['doc_type'] . ' — ' . $doc['original_name']) ?>"
                              >
                                Lihat
                              </button>
                              <a class="btn btn-outline btn-xs" href="<?= e(app_url('view_document.php')) ?>?id=<?= (int) $doc['id'] ?>&amp;download=1">Unduh</a>
                              <?php if ($st !== 'approved'): ?>
                                <form method="post" action="<?= e(app_url('member.php')) ?>" class="inline-form" data-confirm="Hapus berkas ini?">
                                  <?= csrf_field() ?>
                                  <input type="hidden" name="member_action" value="delete_own_document">
                                  <input type="hidden" name="doc_id" value="<?= (int) $doc['id'] ?>">
                                  <button type="submit" class="btn btn-danger-outline btn-xs">Hapus</button>
                                </form>
                              <?php endif; ?>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>

  <div class="doc-modal" id="doc-preview-modal" role="dialog" aria-modal="true" aria-labelledby="doc-modal-title" hidden>
    <div class="doc-modal-dialog">
      <div class="doc-modal-header">
        <h3 id="doc-modal-title">Pratinjau Dokumen</h3>
        <button type="button" class="doc-modal-close" id="doc-modal-close" aria-label="Tutup pratinjau">&times;</button>
      </div>
      <div class="doc-modal-body" id="doc-modal-body"></div>
    </div>
  </div>

  <?php render_portal_footer(); ?>

  <script src="<?= e(asset_url('portal.js')) ?>" defer></script>
</body>
</html>
