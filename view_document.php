<?php
declare(strict_types=1);

require_once __DIR__ . '/_core.php';

$user = Auth::currentUser();
if (!$user) {
    http_response_code(403);
    exit('Akses ditolak: Silakan login terlebih dahulu.');
}

$docId = (int) ($_GET['id'] ?? 0);
$doc = Database::findDocumentById($docId);

if (!$doc) {
    http_response_code(404);
    exit('Dokumen tidak ditemukan.');
}

$isAdmin = (($user['role'] ?? '') === 'admin');
$isOwner = ((int) ($doc['user_id'] ?? 0) === (int) $user['id']);

if (!$isAdmin && !$isOwner) {
    http_response_code(403);
    exit('Akses ditolak: Anda tidak berhak mengakses dokumen ini.');
}

$storedName = basename((string) ($doc['stored_name'] ?? ''));
$filePath = STORAGE_UPLOAD_DIR . DIRECTORY_SEPARATOR . $storedName;

if ($storedName === '' || !is_file($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    exit('File fisik dokumen tidak ditemukan di penyimpanan sementara (/tmp).');
}

$isDownload = (($_GET['download'] ?? '') === '1');
$safeFilename = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) ($doc['original_name'] ?? $storedName)) ?: $storedName;
$mimeType = (string) ($doc['mime_type'] ?? 'application/octet-stream');

if (!$isAdmin && $isDownload) {
    Database::logBehavior(
        'document',
        'download_own_document',
        'Mengunduh salinan dokumen "' . ($doc['doc_type'] ?? '') . '"',
        (string) ($doc['service_name'] ?? ''),
        'view_document.php',
        $user
    );
}

header('Content-Type: ' . $mimeType);
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . (string) filesize($filePath));
header('Content-Disposition: ' . ($isDownload ? 'attachment' : 'inline') . '; filename="' . $safeFilename . '"');
header('Cache-Control: private, max-age=300');

while (ob_get_level() > 0) {
    ob_end_clean();
}
readfile($filePath);
exit;
