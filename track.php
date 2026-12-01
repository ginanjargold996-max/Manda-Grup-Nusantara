<?php
declare(strict_types=1);

require_once __DIR__ . '/_core.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$rawBody = (string) file_get_contents('php://input');
$payload = json_decode($rawBody, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$allowedCategories = ['page', 'service', 'whatsapp', 'document', 'auth'];
$category = in_array(($payload['category'] ?? ''), $allowedCategories, true)
    ? (string) $payload['category']
    : 'page';

$eventName = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($payload['event'] ?? 'interaction')) ?: 'interaction';
$description = trim(strip_tags((string) ($payload['description'] ?? '')));
$serviceInterest = trim(strip_tags((string) ($payload['service'] ?? '')));
$pagePath = trim(strip_tags((string) ($payload['page'] ?? 'index.php')));

if ($description === '') {
    echo json_encode(['ok' => false]);
    exit;
}

if (str_len($description) > 220) {
    $description = str_slice($description, 220);
}

$dedupHash = substr(md5($category . '|' . $eventName . '|' . $description), 0, 12);
$trkCookie = get_signed_cookie('MANDA_TRK') ?? [];
$now = time();
if (isset($trkCookie[$dedupHash]) && ($now - (int) $trkCookie[$dedupHash]) < 3) {
    echo json_encode(['ok' => true, 'throttled' => true]);
    exit;
}
$trkCookie[$dedupHash] = $now;
if (count($trkCookie) > 15) {
    $trkCookie = array_slice($trkCookie, -15, null, true);
}
set_signed_cookie('MANDA_TRK', $trkCookie, 600);

Database::logBehavior(
    $category,
    $eventName,
    $description,
    $serviceInterest !== '' ? $serviceInterest : null,
    $pagePath !== '' ? $pagePath : 'index.php'
);

echo json_encode(['ok' => true]);
