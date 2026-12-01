<?php
declare(strict_types=1);

require_once __DIR__ . '/_core.php';

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

const OSS_PORTAL_BASE = 'https://gw.oss.go.id/v2/portal';

function kbli_cache_dir(): string
{
    $dir = STORAGE_BASE_DIR . DIRECTORY_SEPARATOR . 'kbli_cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    return $dir;
}

function kbli_http_get_json(string $url, int $ttlSeconds = 900): array
{
    $cacheKey = hash('sha256', $url);
    $cacheFile = kbli_cache_dir() . DIRECTORY_SEPARATOR . $cacheKey . '.json';

    if ($ttlSeconds > 0 && is_file($cacheFile)) {
        $age = time() - (int) @filemtime($cacheFile);
        if ($age >= 0 && $age < $ttlSeconds) {
            $cachedRaw = @file_get_contents($cacheFile);
            if (is_string($cachedRaw) && $cachedRaw !== '') {
                $decoded = json_decode($cachedRaw, true);
                if (is_array($decoded)) {
                    $decoded['_synced_from'] = 'oss_cache';
                    $decoded['_cached_at'] = date('c', (int) @filemtime($cacheFile));
                    return $decoded;
                }
            }
        }
    }

    $rawBody = null;
    $httpCode = 0;

    // 1. Prioritas utama: ekstensi PHP cURL (aktif di Vercel & sebagian besar hosting/XAMPP)
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        if ($ch !== false) {
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_CONNECTTIMEOUT => 6,
                CURLOPT_TIMEOUT => 12,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                    'Origin: https://oss.go.id',
                    'Referer: https://oss.go.id/',
                    'User-Agent: MandaGrupNusantara-KBLI-Sync/1.0',
                ],
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            $res = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if (is_string($res) && $res !== '') {
                $rawBody = $res;
            }
        }
    }

    // 2. Fallback PHP HTTPS stream wrapper (jika openssl aktif tanpa curl)
    if ($rawBody === null && in_array('https', stream_get_wrappers(), true) && ini_get('allow_url_fopen')) {
        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 12,
                'ignore_errors' => true,
                'header' => "Accept: application/json\r\nOrigin: https://oss.go.id\r\nReferer: https://oss.go.id/\r\nUser-Agent: MandaGrupNusantara-KBLI-Sync/1.0\r\n",
            ],
        ]);
        $res = @file_get_contents($url, false, $ctx);
        if (is_string($res) && $res !== '') {
            $rawBody = $res;
            if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
                $httpCode = (int) $m[1];
            } else {
                $httpCode = 200;
            }
        }
    }

    // 3. Fallback Windows built-in curl.exe (untuk PHP lokal Windows tanpa php.ini curl/openssl)
    if ($rawBody === null && function_exists('proc_open')) {
        $curlBin = DIRECTORY_SEPARATOR === '\\' ? 'curl.exe' : 'curl';
        $cmd = [
            $curlBin,
            '-sS',
            '--max-time', '12',
            '-H', 'Accept: application/json',
            '-H', 'Origin: https://oss.go.id',
            '-H', 'Referer: https://oss.go.id/',
            '-A', 'MandaGrupNusantara-KBLI-Sync/1.0',
            $url,
        ];
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $proc = @proc_open($cmd, $descriptors, $pipes);
        if (is_resource($proc)) {
            fclose($pipes[0]);
            $out = stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exitCode = proc_close($proc);
            if ($exitCode === 0 && is_string($out) && $out !== '') {
                $rawBody = $out;
                $httpCode = 200;
            }
        }
    }

    if ($rawBody === null) {
        return [
            'success' => false,
            'code' => 503,
            'message' => 'Tidak dapat terhubung ke server OSS saat ini. Mencoba koneksi langsung dari browser...',
            'data' => null,
        ];
    }

    $decoded = json_decode($rawBody, true);
    if (!is_array($decoded)) {
        return [
            'success' => false,
            'code' => $httpCode > 0 ? $httpCode : 502,
            'message' => 'Respons dari server OSS tidak valid.',
            'data' => null,
        ];
    }

    if (!empty($decoded['success']) && $ttlSeconds > 0) {
        @file_put_contents($cacheFile, $rawBody, LOCK_EX);
    }

    $decoded['_synced_from'] = 'oss_live';
    $decoded['_synced_at'] = date('c');
    return $decoded;
}

$action = strtolower(trim((string) ($_GET['action'] ?? 'search')));
$isUuid = static fn(string $v): bool => (bool) preg_match('/^[a-f0-9-]{36}$/i', $v);

switch ($action) {
    case 'versions':
        $res = kbli_http_get_json(OSS_PORTAL_BASE . '/kbli/version', 21600);
        echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    case 'categories':
        $versionId = trim((string) ($_GET['version'] ?? ''));
        $qs = 'kategori=kbli&search=&lang=id&localization=id';
        if ($isUuid($versionId)) {
            $qs .= '&id_version=' . rawurlencode($versionId);
        }
        $res = kbli_http_get_json(OSS_PORTAL_BASE . '/kbli/kategori?' . $qs, 21600);
        echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    case 'search':
        $q = trim((string) ($_GET['q'] ?? ''));
        $versionId = trim((string) ($_GET['version'] ?? ''));
        $catId = trim((string) ($_GET['category'] ?? ''));
        $page = max(1, min(500, (int) ($_GET['page'] ?? 1)));
        $limit = max(3, min(24, (int) ($_GET['limit'] ?? 12)));

        $params = [
            'lang' => 'id',
            'localization' => 'id',
            'limit' => $limit,
            'page' => $page,
        ];
        if ($isUuid($catId)) {
            $params['id_kategori'] = $catId;
            if ($q !== '') {
                $params['search'] = $q;
            }
        } else {
            $params['kategori'] = 'semua';
            $params['search'] = $q;
        }
        if ($isUuid($versionId)) {
            $params['id_version'] = $versionId;
        }

        $url = OSS_PORTAL_BASE . '/kbli?' . http_build_query($params);
        $res = kbli_http_get_json($url, 900);
        echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    case 'detail':
        $id = trim((string) ($_GET['id'] ?? ''));
        if (!$isUuid($id)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID KBLI tidak valid.']);
            exit;
        }

        $detail = kbli_http_get_json(OSS_PORTAL_BASE . '/kbli/' . rawurlencode($id) . '?lang=id', 3600);
        $scope = kbli_http_get_json(OSS_PORTAL_BASE . '/kbli/ruang-lingkup/' . rawurlencode($id) . '?lang=id', 3600);

        $kode = (string) ($detail['data']['_source']['kode'] ?? '');
        $conversion = null;
        if ($kode !== '' && preg_match('/^[0-9]{4,5}$/', $kode)) {
            $conversion = kbli_http_get_json(OSS_PORTAL_BASE . '/kbli/konversi?kode=' . rawurlencode($kode), 3600);
        }

        echo json_encode([
            'success' => !empty($detail['success']),
            'detail' => $detail['data'] ?? null,
            'ruang_lingkup' => (!empty($scope['success']) && is_array($scope['data'] ?? null)) ? $scope['data'] : [],
            'konversi' => (!empty($conversion['success']) && is_array($conversion['data'] ?? null)) ? $conversion['data'] : null,
            'oss_url' => 'https://oss.go.id/id/kbli/detail/' . rawurlencode($id),
            '_synced_from' => $detail['_synced_from'] ?? 'oss_live',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    case 'conversion':
        $kode = trim((string) ($_GET['kode'] ?? ''));
        if (!preg_match('/^[0-9]{4,5}$/', $kode)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Kode KBLI harus 4 atau 5 digit angka.']);
            exit;
        }
        $res = kbli_http_get_json(OSS_PORTAL_BASE . '/kbli/konversi?kode=' . rawurlencode($kode), 3600);
        echo json_encode($res, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Aksi API KBLI tidak dikenal.']);
        break;
}
