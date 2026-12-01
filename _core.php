<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli' && isset($_SERVER['SCRIPT_FILENAME']) && realpath((string) $_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit('Forbidden');
}

if (PHP_SAPI !== 'cli' && ob_get_level() === 0) {
    ob_start();
}

date_default_timezone_set('Asia/Jakarta');

define('APP_NAME', 'Manda Grup Nusantara');
define('APP_SECRET_KEY', (string) (getenv('APP_SECRET_KEY') ?: 'manda-grup-nusantara-vercel-serverless-secret-2026'));
define('STORAGE_BASE_DIR', rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'manda_vercel_storage');
define('STORAGE_DATA_DIR', STORAGE_BASE_DIR . DIRECTORY_SEPARATOR . 'data');
define('STORAGE_UPLOAD_DIR', STORAGE_BASE_DIR . DIRECTORY_SEPARATOR . 'uploads');
define('WA_ADMIN_NUMBER', '6281222568883');
define('WA_ADMIN_DISPLAY', '0812-2256-8883');
define('AUTH_MAINTENANCE_MODE', true);

function social_media_links(): array
{
    return [
        [
            'key' => 'whatsapp',
            'label' => 'WhatsApp',
            'url' => 'https://wa.me/' . WA_ADMIN_NUMBER . '?text=' . rawurlencode('Halo Manda Grup Nusantara, saya ingin konsultasi layanan legalitas perusahaan.'),
        ],
        [
            'key' => 'instagram',
            'label' => 'Instagram',
            'url' => (string) (getenv('SOCIAL_INSTAGRAM_URL') ?: 'https://instagram.com/mandagrupnusantara'),
        ],
        [
            'key' => 'tiktok',
            'label' => 'TikTok',
            'url' => (string) (getenv('SOCIAL_TIKTOK_URL') ?: 'https://tiktok.com/@mandagrupnusantara'),
        ],
    ];
}

function is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    if (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https') {
        return true;
    }
    return ((int) ($_SERVER['SERVER_PORT'] ?? 80)) === 443;
}

/* ==================== STATELESS SIGNED COOKIES (VERCEL SERVERLESS SAFE) ==================== */

function b64url_encode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function b64url_decode(string $data): string|false
{
    $pad = strlen($data) % 4;
    if ($pad > 0) {
        $data .= str_repeat('=', 4 - $pad);
    }
    return base64_decode(strtr($data, '-_', '+/'), true);
}

function set_signed_cookie(string $name, array $payload, int $ttlSeconds = 604800): void
{
    $payload['_exp'] = time() + $ttlSeconds;
    $json = (string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $b64 = b64url_encode($json);
    $sig = hash_hmac('sha256', $name . '|' . $b64, APP_SECRET_KEY);
    $value = $b64 . '.' . $sig;

    $_COOKIE[$name] = $value;
    if (!headers_sent()) {
        setcookie($name, $value, [
            'expires' => time() + $ttlSeconds,
            'path' => '/',
            'secure' => is_https_request(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function get_signed_cookie(string $name): ?array
{
    $raw = (string) ($_COOKIE[$name] ?? '');
    if ($raw === '' || strpos($raw, '.') === false) {
        return null;
    }
    [$b64, $sig] = explode('.', $raw, 2);
    $expected = hash_hmac('sha256', $name . '|' . $b64, APP_SECRET_KEY);
    if (!hash_equals($expected, $sig)) {
        return null;
    }
    $decodedJson = b64url_decode($b64);
    if ($decodedJson === false) {
        return null;
    }
    $data = json_decode($decodedJson, true);
    if (!is_array($data)) {
        return null;
    }
    if (isset($data['_exp']) && (int) $data['_exp'] < time()) {
        return null;
    }
    return $data;
}

function delete_cookie_now(string $name): void
{
    unset($_COOKIE[$name]);
    if (!headers_sent()) {
        setcookie($name, '', [
            'expires' => time() - 42000,
            'path' => '/',
            'secure' => is_https_request(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function visitor_tag(): string
{
    $cookie = get_signed_cookie('MANDA_VIS');
    if ($cookie && !empty($cookie['tag'])) {
        return (string) $cookie['tag'];
    }
    $tag = 'VIS-' . strtoupper(bin2hex(random_bytes(4)));
    set_signed_cookie('MANDA_VIS', ['tag' => $tag], 86400 * 30);
    return $tag;
}

function csrf_token(): string
{
    $cookie = get_signed_cookie('MANDA_CSRF');
    if ($cookie && !empty($cookie['t'])) {
        return (string) $cookie['t'];
    }
    $token = bin2hex(random_bytes(24));
    set_signed_cookie('MANDA_CSRF', ['t' => $token], 86400 * 2);
    return $token;
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (!$token) {
        return false;
    }
    $cookie = get_signed_cookie('MANDA_CSRF');
    if (!$cookie || empty($cookie['t'])) {
        return false;
    }
    return hash_equals((string) $cookie['t'], $token);
}

function set_flash(string $type, string $message): void
{
    set_signed_cookie('MANDA_FLASH', ['type' => $type, 'message' => $message], 300);
}

function get_flash(): ?array
{
    $flash = get_signed_cookie('MANDA_FLASH');
    if (!$flash) {
        return null;
    }
    delete_cookie_now('MANDA_FLASH');
    return [
        'type' => (string) ($flash['type'] ?? 'success'),
        'message' => (string) ($flash['message'] ?? ''),
    ];
}

function app_base_path(): string
{
    if (!empty($_ENV['VERCEL']) || !empty($_SERVER['VERCEL'])) {
        return '';
    }
    $projectRoot = rtrim(str_replace('\\', '/', (string) (realpath(__DIR__) ?: __DIR__)), '/');
    $docRootRaw = (string) ($_SERVER['DOCUMENT_ROOT'] ?? '');
    $docRoot = $docRootRaw !== ''
        ? rtrim(str_replace('\\', '/', (string) (realpath($docRootRaw) ?: $docRootRaw)), '/')
        : '';

    if ($docRoot !== '' && strtolower($projectRoot) === strtolower($docRoot)) {
        return '';
    }
    if ($docRoot !== '' && str_starts_with(strtolower($projectRoot), strtolower($docRoot) . '/')) {
        $rel = substr($projectRoot, strlen($docRoot) + 1);
        $segments = array_map('rawurlencode', explode('/', $rel));
        return '/' . implode('/', $segments);
    }

    $reqPath = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/');
    $dir = str_ends_with($reqPath, '/') ? rtrim($reqPath, '/') : str_replace('\\', '/', dirname($reqPath));
    if ($dir === '/' || $dir === '.' || $dir === '') {
        return '';
    }
    if (str_ends_with(strtolower($dir), '/api')) {
        $dir = substr($dir, 0, -4);
    }
    return rtrim($dir, '/');
}

function app_url(string $path = ''): string
{
    $base = app_base_path();
    $clean = ltrim($path, '/');
    return ($base === '' ? '' : $base) . '/' . $clean;
}

function asset_url(string $file): string
{
    $clean = ltrim($file, '/');
    $url = app_url($clean);
    $diskPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    if (is_file($diskPath)) {
        $mtime = @filemtime($diskPath);
        if ($mtime) {
            return $url . '?v=' . $mtime;
        }
    }
    return $url;
}

function redirect_to(string $url): never
{
    if (str_starts_with($url, '/')) {
        $base = app_base_path();
        if ($base !== '' && !str_starts_with($url, $base . '/')) {
            $url = $base . $url;
        }
    }
    header('Location: ' . $url);
    exit;
}

/* ==================== KATALOG LAYANAN & SLOT DOKUMEN ==================== */

function legal_services_catalog(): array
{
    return [
        'Jasa Pendirian PT Perorangan' => 'Rp 500.000',
        'Jasa Pendirian PT Badan' => 'Rp 5.000.000',
        'Jasa Pendirian CV' => 'Rp 4.000.000',
        'Jasa Pendirian Koperasi' => 'Rp 7.000.000',
        'Jasa Pendirian Yayasan' => 'Rp 5.000.000',
        'Jasa Pendirian PT PMA' => 'Rp 14.000.000',
        'Virtual Office (1 Tahun)' => 'Rp 3.500.000 / tahun',
        'Sewa Office / Ruangan Kantor' => 'Rp 4.500.000 / bulan',
        'Akta Perubahan CV' => 'Rp 4.500.000',
        'Perubahan Akta & RUPS PT' => 'Mulai Rp 4.500.000',
        'Sertifikasi & Izin Edar' => 'Konsultasi Biaya',
    ];
}

function service_requirement_slots(): array
{
    $pendirian = [
        'Jasa Pendirian PT Perorangan',
        'Jasa Pendirian PT Badan',
        'Jasa Pendirian CV',
        'Jasa Pendirian Koperasi',
        'Jasa Pendirian Yayasan',
        'Jasa Pendirian PT PMA',
    ];
    $office = [
        'Virtual Office (1 Tahun)',
        'Sewa Office / Ruangan Kantor',
    ];
    $korporasi = [
        'Akta Perubahan CV',
        'Perubahan Akta & RUPS PT',
    ];
    $sertifikasi = [
        'Sertifikasi & Izin Edar',
    ];
    $semua = array_merge($pendirian, $office, $korporasi, $sertifikasi);

    return [
        'ktp' => [
            'label' => 'KTP / Paspor Pengurus & Pendiri',
            'hint' => 'Scan KTP (WNI) atau Paspor aktif (khusus pengurus WNA pada PT PMA). Bisa pilih beberapa file sekaligus.',
            'required_badge' => true,
            'multiple' => true,
            'services' => $semua,
        ],
        'npwp' => [
            'label' => 'NPWP Pribadi / Badan Usaha',
            'hint' => 'NPWP pribadi para pendiri/pengurus atau NPWP Badan perusahaan.',
            'required_badge' => true,
            'multiple' => true,
            'services' => $semua,
        ],
        'domisili' => [
            'label' => 'Surat Keterangan / Bukti Domisili Usaha',
            'hint' => 'Bukti alamat tempat usaha, surat domisili, atau perjanjian sewa/virtual office.',
            'required_badge' => true,
            'multiple' => false,
            'services' => $pendirian,
        ],
        'nama_kbli' => [
            'label' => 'Formulir Opsi Nama, Saham/Modal & KBLI',
            'hint' => 'Draf opsi nama usaha, susunan saham/modal/iuran anggota & KBLI (opsional bila ditulis di kolom keterangan).',
            'required_badge' => false,
            'multiple' => false,
            'services' => $pendirian,
        ],
        'akta_sk_lama' => [
            'label' => 'Akta Pendirian, Akta Perubahan & SK Lama',
            'hint' => 'Lampirkan salinan Akta dan SK Kemenkumham sebelumnya (bisa lebih dari 1 file).',
            'required_badge' => true,
            'multiple' => true,
            'services' => $korporasi,
        ],
        'legalitas_vo' => [
            'label' => 'Akta & NIB Perusahaan (Jika Sudah Berdiri)',
            'hint' => 'Opsional bagi perusahaan yang sudah memiliki Akta/NIB; kosongkan jika sewa untuk pendirian usaha baru.',
            'required_badge' => false,
            'multiple' => true,
            'services' => $office,
        ],
        'notulen_rapat' => [
            'label' => 'Berita Acara / Daftar Hadir / Notulen Rapat',
            'hint' => 'Berita acara rapat pendirian koperasi (min. 9 anggota) atau risalah keputusan RUPS.',
            'required_badge' => true,
            'multiple' => true,
            'services' => ['Jasa Pendirian Koperasi', 'Akta Perubahan CV', 'Perubahan Akta & RUPS PT'],
        ],
        'pendukung' => [
            'label' => 'Dokumen Pendukung Lainnya',
            'hint' => 'Opsional: NIB lama, data email pengurus lama & baru, atau berkas tambahan lainnya.',
            'required_badge' => false,
            'multiple' => true,
            'services' => $semua,
        ],
    ];
}

/* ==================== HELPER UMUM ==================== */

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function str_len(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    $count = preg_match_all('/./us', $value, $matches);
    return $count === false ? strlen($value) : $count;
}

function str_lower(string $value): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }
    return strtolower($value);
}

function str_slice(string $value, int $maxChars): string
{
    if ($maxChars <= 0 || $value === '') {
        return '';
    }
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxChars, 'UTF-8');
    }
    if (preg_match_all('/./us', $value, $matches)) {
        return implode('', array_slice($matches[0], 0, $maxChars));
    }
    return substr($value, 0, $maxChars);
}

function parse_ini_bytes(string $val): int
{
    $val = trim($val);
    if ($val === '') {
        return 0;
    }
    $last = strtolower($val[strlen($val) - 1]);
    $num = (int) $val;
    switch ($last) {
        case 'g':
            $num *= 1024;
            // no break
        case 'm':
            $num *= 1024;
            // no break
        case 'k':
            $num *= 1024;
    }
    return $num;
}

function max_upload_bytes(): int
{
    $uploadMax = parse_ini_bytes((string) ini_get('upload_max_filesize'));
    $postMax = parse_ini_bytes((string) ini_get('post_max_size'));
    // Vercel Serverless memiliki batas payload request sekitar 4.5 MB
    $isVercel = !empty($_ENV['VERCEL']) || !empty($_SERVER['VERCEL']);
    $appCap = $isVercel ? (4 * 1024 * 1024) : (10 * 1024 * 1024);

    $limits = array_filter([$uploadMax, $postMax, $appCap], static fn(int $v): bool => $v > 0);
    return !empty($limits) ? min($limits) : (2 * 1024 * 1024);
}

function post_max_bytes(): int
{
    $isVercel = !empty($_ENV['VERCEL']) || !empty($_SERVER['VERCEL']);
    $postMax = parse_ini_bytes((string) ini_get('post_max_size'));
    $vercelCap = 4500000; // ~4.3 MB batas aman body request Vercel Serverless
    if ($isVercel) {
        return $postMax > 0 ? min($postMax, $vercelCap) : $vercelCap;
    }
    return $postMax > 0 ? $postMax : (8 * 1024 * 1024);
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 1, ',', '.') . ' KB';
    }
    return $bytes . ' B';
}

function detect_uploaded_mime(string $filePath): ?array
{
    if (!is_file($filePath) || !is_readable($filePath)) {
        return null;
    }
    $fp = fopen($filePath, 'rb');
    if ($fp === false) {
        return null;
    }
    $header = fread($fp, 16);
    fclose($fp);

    if ($header === false || strlen($header) < 4) {
        return null;
    }
    if (strncmp($header, '%PDF-', 5) === 0) {
        return ['mime' => 'application/pdf', 'ext' => 'pdf'];
    }
    if (strncmp($header, "\x89PNG\r\n\x1a\n", 8) === 0) {
        return ['mime' => 'image/png', 'ext' => 'png'];
    }
    if (strncmp($header, "\xFF\xD8\xFF", 3) === 0) {
        return ['mime' => 'image/jpeg', 'ext' => 'jpg'];
    }
    if (strlen($header) >= 12 && strncmp($header, 'RIFF', 4) === 0 && substr($header, 8, 4) === 'WEBP') {
        return ['mime' => 'image/webp', 'ext' => 'webp'];
    }
    return null;
}

function client_ip(): string
{
    $forwarded = trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''))[0]);
    if ($forwarded !== '' && filter_var($forwarded, FILTER_VALIDATE_IP)) {
        return $forwarded;
    }
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '127.0.0.1';
}

function parse_user_agent(?string $ua = null): string
{
    $ua = $ua ?? (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '') {
        return 'Unknown Device';
    }

    $os = 'OS Lain';
    if (stripos($ua, 'Windows') !== false) {
        $os = 'Windows';
    } elseif (stripos($ua, 'Android') !== false) {
        $os = 'Android';
    } elseif (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) {
        $os = 'iOS';
    } elseif (stripos($ua, 'Mac OS X') !== false || stripos($ua, 'Macintosh') !== false) {
        $os = 'macOS';
    } elseif (stripos($ua, 'Linux') !== false) {
        $os = 'Linux';
    }

    $browser = 'Browser';
    if (stripos($ua, 'Edg/') !== false) {
        $browser = 'Edge';
    } elseif (stripos($ua, 'OPR/') !== false || stripos($ua, 'Opera') !== false) {
        $browser = 'Opera';
    } elseif (stripos($ua, 'Chrome/') !== false) {
        $browser = 'Chrome';
    } elseif (stripos($ua, 'Firefox/') !== false) {
        $browser = 'Firefox';
    } elseif (stripos($ua, 'Safari/') !== false) {
        $browser = 'Safari';
    }

    return $os . ' · ' . $browser;
}

function format_indo_datetime(?string $isoDate): string
{
    if (!$isoDate) {
        return '-';
    }
    $ts = strtotime($isoDate);
    if ($ts === false) {
        return e($isoDate);
    }
    $months = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $m = $months[(int) date('n', $ts)] ?? date('M', $ts);
    return date('d ', $ts) . $m . date(' Y, H:i', $ts) . ' WIB';
}

/* ==================== DATABASE (/tmp STORAGE) ==================== */

final class Database
{
    private static function ensureDirectories(): void
    {
        foreach ([STORAGE_DATA_DIR, STORAGE_UPLOAD_DIR] as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    }

    private static function filePath(string $table): string
    {
        self::ensureDirectories();
        return STORAGE_DATA_DIR . DIRECTORY_SEPARATOR . $table . '.json';
    }

    public static function readTable(string $table): array
    {
        $path = self::filePath($table);
        if (!is_file($path)) {
            return [];
        }
        $fp = fopen($path, 'rb');
        if ($fp === false) {
            return [];
        }
        flock($fp, LOCK_SH);
        $raw = stream_get_contents($fp);
        flock($fp, LOCK_UN);
        fclose($fp);

        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    public static function mutateTable(string $table, callable $mutator): array
    {
        $path = self::filePath($table);
        $fp = fopen($path, 'c+b');
        if ($fp === false) {
            throw new RuntimeException('Gagal membuka penyimpanan sementara: ' . $table);
        }
        flock($fp, LOCK_EX);
        rewind($fp);
        $raw = stream_get_contents($fp);
        $current = (is_string($raw) && trim($raw) !== '') ? json_decode($raw, true) : [];
        if (!is_array($current)) {
            $current = [];
        }

        $updated = $mutator($current);
        $encoded = json_encode(
            $updated,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
        );
        if ($encoded !== false) {
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, $encoded);
            fflush($fp);
        }
        flock($fp, LOCK_UN);
        fclose($fp);

        return $updated;
    }

    public static function nextId(array $rows): int
    {
        $max = 0;
        foreach ($rows as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id > $max) {
                $max = $id;
            }
        }
        return $max + 1;
    }

    public static function getSettings(): array
    {
        $defaults = [
            'setup_admin_locked' => false,
            'setup_secret_code' => (string) (getenv('SETUP_ADMIN_CODE') ?: 'MANDA-ADMIN-2026'),
        ];
        return array_merge($defaults, self::readTable('settings'));
    }

    public static function updateSettings(array $changes): array
    {
        return self::mutateTable('settings', static function (array $current) use ($changes): array {
            $defaults = [
                'setup_admin_locked' => false,
                'setup_secret_code' => (string) (getenv('SETUP_ADMIN_CODE') ?: 'MANDA-ADMIN-2026'),
            ];
            return array_merge($defaults, $current, $changes);
        });
    }

    public static function getUsers(): array
    {
        return self::readTable('users');
    }

    public static function findUserById(int $id): ?array
    {
        foreach (self::getUsers() as $user) {
            if ((int) ($user['id'] ?? 0) === $id) {
                return $user;
            }
        }
        return null;
    }

    public static function findUserByIdentifier(string $identifier): ?array
    {
        $needle = str_lower(trim($identifier));
        if ($needle === '') {
            return null;
        }
        foreach (self::getUsers() as $user) {
            if (
                str_lower((string) ($user['email'] ?? '')) === $needle
                || str_lower((string) ($user['username'] ?? '')) === $needle
            ) {
                return $user;
            }
        }
        return null;
    }

    public static function countAdmins(): int
    {
        $count = 0;
        foreach (self::getUsers() as $u) {
            if (($u['role'] ?? '') === 'admin') {
                $count++;
            }
        }
        return $count;
    }

    public static function createUser(array $data): array
    {
        $created = null;
        self::mutateTable('users', static function (array $users) use ($data, &$created): array {
            $emailLower = str_lower(trim((string) $data['email']));
            $userLower = str_lower(trim((string) $data['username']));

            foreach ($users as $existing) {
                if (str_lower((string) ($existing['email'] ?? '')) === $emailLower) {
                    throw new InvalidArgumentException('Alamat email tersebut sudah terdaftar.');
                }
                if (str_lower((string) ($existing['username'] ?? '')) === $userLower) {
                    throw new InvalidArgumentException('Username tersebut sudah digunakan.');
                }
            }

            $created = [
                'id' => self::nextId($users),
                'name' => trim((string) $data['name']),
                'username' => trim((string) $data['username']),
                'email' => $emailLower,
                'phone' => trim((string) ($data['phone'] ?? '')),
                'company_name' => trim((string) ($data['company_name'] ?? '')),
                'password_hash' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
                'role' => ($data['role'] ?? 'member') === 'admin' ? 'admin' : 'member',
                'is_active' => true,
                'last_login_at' => null,
                'created_at' => date('c'),
            ];

            $users[] = $created;
            return $users;
        });

        return (array) $created;
    }

    public static function ensureCookieUserPersisted(array $cookieUser): array
    {
        $cookieId = (int) ($cookieUser['id'] ?? 0);
        $cookieEmail = str_lower(trim((string) ($cookieUser['email'] ?? '')));

        foreach (self::getUsers() as $existing) {
            if (
                ($cookieId > 0 && (int) ($existing['id'] ?? 0) === $cookieId)
                || ($cookieEmail !== '' && str_lower((string) ($existing['email'] ?? '')) === $cookieEmail)
            ) {
                return $existing;
            }
        }

        // Re-hidrasi profil dasar jika container serverless /tmp baru saja cold-start
        $hydrated = null;
        self::mutateTable('users', static function (array $users) use ($cookieUser, $cookieId, $cookieEmail, &$hydrated): array {
            foreach ($users as $u) {
                if (
                    ($cookieId > 0 && (int) ($u['id'] ?? 0) === $cookieId)
                    || ($cookieEmail !== '' && str_lower((string) ($u['email'] ?? '')) === $cookieEmail)
                ) {
                    $hydrated = $u;
                    return $users;
                }
            }
            $hydrated = [
                'id' => $cookieId > 0 ? $cookieId : self::nextId($users),
                'name' => (string) ($cookieUser['name'] ?? 'Pengguna'),
                'username' => (string) ($cookieUser['username'] ?? 'user'),
                'email' => $cookieEmail,
                'phone' => (string) ($cookieUser['phone'] ?? ''),
                'company_name' => (string) ($cookieUser['company_name'] ?? ''),
                'password_hash' => '',
                'role' => (($cookieUser['role'] ?? 'member') === 'admin') ? 'admin' : 'member',
                'is_active' => true,
                'last_login_at' => date('c'),
                'created_at' => (string) ($cookieUser['created_at'] ?? date('c')),
            ];
            $users[] = $hydrated;
            return $users;
        });
        return (array) $hydrated;
    }

    public static function touchLastLogin(int $userId): void
    {
        self::mutateTable('users', static function (array $users) use ($userId): array {
            foreach ($users as &$u) {
                if ((int) ($u['id'] ?? 0) === $userId) {
                    $u['last_login_at'] = date('c');
                    break;
                }
            }
            unset($u);
            return $users;
        });
    }

    public static function toggleMemberActive(int $userId): ?array
    {
        $updatedUser = null;
        self::mutateTable('users', static function (array $users) use ($userId, &$updatedUser): array {
            foreach ($users as &$u) {
                if ((int) ($u['id'] ?? 0) === $userId && ($u['role'] ?? '') === 'member') {
                    $u['is_active'] = !((bool) ($u['is_active'] ?? true));
                    $updatedUser = $u;
                    break;
                }
            }
            unset($u);
            return $users;
        });
        return $updatedUser;
    }

    public static function logBehavior(
        string $category,
        string $eventName,
        string $description,
        ?string $serviceInterest = null,
        ?string $pagePath = null,
        ?array $explicitUser = null
    ): void {
        $user = $explicitUser ?? Auth::currentUser();
        $vTag = visitor_tag();
        $resolvedPage = $pagePath ?? (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

        self::mutateTable('behaviors', static function (array $logs) use (
            $user,
            $vTag,
            $category,
            $eventName,
            $description,
            $serviceInterest,
            $resolvedPage
        ): array {
            $logs[] = [
                'id' => self::nextId($logs),
                'user_id' => $user ? (int) $user['id'] : null,
                'user_name' => $user ? (string) $user['name'] : 'Pengunjung (' . $vTag . ')',
                'user_email' => $user ? (string) $user['email'] : '',
                'user_role' => $user ? (string) $user['role'] : 'guest',
                'session_tag' => $vTag,
                'category' => $category,
                'event_name' => $eventName,
                'service_interest' => $serviceInterest ? trim($serviceInterest) : null,
                'description' => trim($description),
                'page_path' => $resolvedPage,
                'ip_address' => client_ip(),
                'device_summary' => parse_user_agent(),
                'created_at' => date('c'),
            ];

            if (count($logs) > 1500) {
                $logs = array_slice($logs, -1500);
            }
            return array_values($logs);
        });
    }

    public static function attachGuestBehaviorsToUser(string $sessionTag, array $user): void
    {
        if ($sessionTag === '' || ($user['role'] ?? '') !== 'member') {
            return;
        }
        self::mutateTable('behaviors', static function (array $logs) use ($sessionTag, $user): array {
            foreach ($logs as &$item) {
                if (($item['session_tag'] ?? '') === $sessionTag && empty($item['user_id'])) {
                    $item['user_id'] = (int) $user['id'];
                    $item['user_name'] = (string) $user['name'];
                    $item['user_email'] = (string) $user['email'];
                    $item['user_role'] = (string) $user['role'];
                }
            }
            unset($item);
            return $logs;
        });
    }

    public static function getBehaviors(): array
    {
        $logs = self::readTable('behaviors');
        usort($logs, static fn(array $a, array $b): int => ((int) ($b['id'] ?? 0)) <=> ((int) ($a['id'] ?? 0)));
        return $logs;
    }

    public static function deleteBehaviorById(int $logId): void
    {
        self::mutateTable('behaviors', static function (array $logs) use ($logId): array {
            return array_values(array_filter(
                $logs,
                static fn(array $row): bool => (int) ($row['id'] ?? 0) !== $logId
            ));
        });
    }

    public static function clearBehaviors(?int $onlyUserId = null): int
    {
        $removed = 0;
        self::mutateTable('behaviors', static function (array $logs) use ($onlyUserId, &$removed): array {
            if ($onlyUserId === null) {
                $removed = count($logs);
                return [];
            }
            $kept = [];
            foreach ($logs as $row) {
                if ((int) ($row['user_id'] ?? 0) === $onlyUserId) {
                    $removed++;
                } else {
                    $kept[] = $row;
                }
            }
            return $kept;
        });
        return $removed;
    }

    public static function getDocuments(?int $forUserId = null): array
    {
        $docs = self::readTable('documents');
        if ($forUserId !== null) {
            $docs = array_values(array_filter(
                $docs,
                static fn(array $d): bool => (int) ($d['user_id'] ?? 0) === $forUserId
            ));
        }
        usort($docs, static fn(array $a, array $b): int => ((int) ($b['id'] ?? 0)) <=> ((int) ($a['id'] ?? 0)));
        return $docs;
    }

    public static function findDocumentById(int $docId): ?array
    {
        foreach (self::readTable('documents') as $doc) {
            if ((int) ($doc['id'] ?? 0) === $docId) {
                return $doc;
            }
        }
        return null;
    }

    public static function addDocument(array $data): array
    {
        $created = null;
        self::mutateTable('documents', static function (array $docs) use ($data, &$created): array {
            $created = [
                'id' => self::nextId($docs),
                'batch_code' => (string) ($data['batch_code'] ?? ('PKT-' . date('YmdHis'))),
                'user_id' => (int) $data['user_id'],
                'user_name' => (string) $data['user_name'],
                'user_email' => (string) $data['user_email'],
                'user_phone' => (string) ($data['user_phone'] ?? ''),
                'service_name' => (string) $data['service_name'],
                'slot_key' => (string) ($data['slot_key'] ?? ''),
                'doc_type' => (string) $data['doc_type'],
                'original_name' => (string) $data['original_name'],
                'stored_name' => (string) $data['stored_name'],
                'mime_type' => (string) $data['mime_type'],
                'file_size' => (int) $data['file_size'],
                'member_notes' => trim((string) ($data['member_notes'] ?? '')),
                'status' => 'pending',
                'admin_notes' => '',
                'reviewed_by' => null,
                'reviewed_at' => null,
                'created_at' => date('c'),
            ];
            $docs[] = $created;
            return $docs;
        });
        return (array) $created;
    }

    public static function reviewDocument(int $docId, string $status, string $adminNotes, string $adminName): ?array
    {
        $allowed = ['pending', 'approved', 'revision'];
        if (!in_array($status, $allowed, true)) {
            return null;
        }
        $updatedDoc = null;
        self::mutateTable('documents', static function (array $docs) use ($docId, $status, $adminNotes, $adminName, &$updatedDoc): array {
            foreach ($docs as &$doc) {
                if ((int) ($doc['id'] ?? 0) === $docId) {
                    $doc['status'] = $status;
                    $doc['admin_notes'] = trim($adminNotes);
                    $doc['reviewed_by'] = $adminName;
                    $doc['reviewed_at'] = date('c');
                    $updatedDoc = $doc;
                    break;
                }
            }
            unset($doc);
            return $docs;
        });
        return $updatedDoc;
    }

    public static function reviewBatchDocuments(string $batchCode, string $status, string $adminNotes, string $adminName): int
    {
        $allowed = ['pending', 'approved', 'revision'];
        if ($batchCode === '' || !in_array($status, $allowed, true)) {
            return 0;
        }
        $updatedCount = 0;
        self::mutateTable('documents', static function (array $docs) use ($batchCode, $status, $adminNotes, $adminName, &$updatedCount): array {
            foreach ($docs as &$doc) {
                if (($doc['batch_code'] ?? '') === $batchCode) {
                    $doc['status'] = $status;
                    if (trim($adminNotes) !== '') {
                        $doc['admin_notes'] = trim($adminNotes);
                    }
                    $doc['reviewed_by'] = $adminName;
                    $doc['reviewed_at'] = date('c');
                    $updatedCount++;
                }
            }
            unset($doc);
            return $docs;
        });
        return $updatedCount;
    }

    public static function deleteDocument(int $docId): ?array
    {
        $deleted = null;
        self::mutateTable('documents', static function (array $docs) use ($docId, &$deleted): array {
            $kept = [];
            foreach ($docs as $doc) {
                if ((int) ($doc['id'] ?? 0) === $docId) {
                    $deleted = $doc;
                } else {
                    $kept[] = $doc;
                }
            }
            return $kept;
        });

        if ($deleted && !empty($deleted['stored_name'])) {
            $fullPath = STORAGE_UPLOAD_DIR . DIRECTORY_SEPARATOR . basename((string) $deleted['stored_name']);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
        return $deleted;
    }
}

/* ==================== AUTHENTICATION (SIGNED COOKIE SESSION) ==================== */

final class Auth
{
    private static ?array $cachedUser = null;
    private static bool $resolved = false;

    private static function writeAuthCookie(array $user): void
    {
        set_signed_cookie('MANDA_AUTH', [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'username' => (string) $user['username'],
            'email' => (string) $user['email'],
            'phone' => (string) ($user['phone'] ?? ''),
            'company_name' => (string) ($user['company_name'] ?? ''),
            'role' => (string) ($user['role'] ?? 'member'),
            'created_at' => (string) ($user['created_at'] ?? date('c')),
        ], 86400 * 7);
    }

    public static function currentUser(): ?array
    {
        if (self::$resolved) {
            return self::$cachedUser;
        }
        self::$resolved = true;

        $authCookie = get_signed_cookie('MANDA_AUTH');
        if (!$authCookie || empty($authCookie['id'])) {
            return null;
        }

        $user = Database::ensureCookieUserPersisted($authCookie);
        if (empty($user['is_active'])) {
            delete_cookie_now('MANDA_AUTH');
            return null;
        }

        self::$cachedUser = $user;
        return $user;
    }

    public static function requireRole(string $role): array
    {
        $user = self::currentUser();
        if (!$user) {
            set_flash('warning', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
            redirect_to('/auth.php');
        }
        if (($user['role'] ?? '') !== $role) {
            redirect_to(($user['role'] ?? '') === 'admin' ? '/admin.php' : '/member.php');
        }
        return $user;
    }

    public static function attemptLogin(string $identifier, string $password): array
    {
        $identifier = trim($identifier);
        if ($identifier === '' || $password === '') {
            return ['ok' => false, 'error' => 'Email/Username dan Password wajib diisi.'];
        }

        $rateData = get_signed_cookie('MANDA_RL') ?? ['c' => 0];
        if ((int) ($rateData['c'] ?? 0) >= 8) {
            return ['ok' => false, 'error' => 'Terlalu banyak percobaan gagal. Silakan tunggu beberapa menit.'];
        }

        $user = Database::findUserByIdentifier($identifier);
        if (!$user || !password_verify($password, (string) ($user['password_hash'] ?? ''))) {
            set_signed_cookie('MANDA_RL', ['c' => ((int) ($rateData['c'] ?? 0)) + 1], 300);
            Database::logBehavior('auth', 'login_failed', 'Percobaan login gagal untuk identitas "' . $identifier . '"');
            return ['ok' => false, 'error' => 'Email/Username atau Password yang Anda masukkan salah.'];
        }

        if (empty($user['is_active'])) {
            return ['ok' => false, 'error' => 'Akun Anda sedang dinonaktifkan oleh Admin.'];
        }

        delete_cookie_now('MANDA_RL');
        $vTag = visitor_tag();

        self::writeAuthCookie($user);
        self::$cachedUser = $user;
        self::$resolved = true;

        Database::touchLastLogin((int) $user['id']);
        Database::attachGuestBehaviorsToUser($vTag, $user);
        Database::logBehavior(
            'auth',
            'login_success',
            'Berhasil login ke sistem (' . strtoupper((string) $user['role']) . ')',
            null,
            'auth.php',
            $user
        );

        return ['ok' => true, 'user' => $user];
    }

    public static function registerMember(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $username = trim((string) ($input['username'] ?? ''));
        $email = str_lower(trim((string) ($input['email'] ?? '')));
        $phone = preg_replace('/[^0-9+]/', '', (string) ($input['phone'] ?? '')) ?? '';
        $companyName = trim((string) ($input['company_name'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $passwordConfirm = (string) ($input['password_confirm'] ?? '');

        if (str_len($name) < 2) {
            return ['ok' => false, 'error' => 'Nama lengkap minimal 2 karakter.'];
        }
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
            return ['ok' => false, 'error' => 'Username harus 3–30 karakter (huruf, angka, titik, strip, atau garis bawah).'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Format alamat email tidak valid.'];
        }
        if (strlen($phone) < 9) {
            return ['ok' => false, 'error' => 'Nomor WhatsApp wajib diisi minimal 9 digit.'];
        }
        if (str_len($password) < 6) {
            return ['ok' => false, 'error' => 'Password minimal 6 karakter.'];
        }
        if ($password !== $passwordConfirm) {
            return ['ok' => false, 'error' => 'Konfirmasi password tidak cocok.'];
        }

        try {
            $user = Database::createUser([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'phone' => $phone,
                'company_name' => $companyName,
                'password' => $password,
                'role' => 'member',
            ]);
        } catch (InvalidArgumentException $ex) {
            return ['ok' => false, 'error' => $ex->getMessage()];
        }

        $vTag = visitor_tag();
        self::writeAuthCookie($user);
        self::$cachedUser = $user;
        self::$resolved = true;

        Database::touchLastLogin((int) $user['id']);
        Database::attachGuestBehaviorsToUser($vTag, $user);
        Database::logBehavior(
            'auth',
            'register_member',
            'Registrasi akun Member baru atas nama ' . $user['name'] . ($companyName !== '' ? ' (' . $companyName . ')' : ''),
            null,
            'auth.php',
            $user
        );

        return ['ok' => true, 'user' => $user];
    }

    public static function registerAdminSetup(array $input): array
    {
        $settings = Database::getSettings();
        $adminCount = Database::countAdmins();
        $currentUser = self::currentUser();
        $isLoggedAdmin = $currentUser && ($currentUser['role'] ?? '') === 'admin';

        if ($adminCount > 0 && !empty($settings['setup_admin_locked']) && !$isLoggedAdmin) {
            $providedKey = trim((string) ($input['setup_code'] ?? ''));
            if (!hash_equals((string) $settings['setup_secret_code'], $providedKey)) {
                Database::logBehavior('auth', 'setup_admin_denied', 'Percobaan registrasi Admin ditolak: kode otorisasi salah');
                return ['ok' => false, 'error' => 'Halaman Setup Admin sedang dikunci. Masukkan Kode Otorisasi Setup yang valid!'];
            }
        }

        $name = trim((string) ($input['name'] ?? ''));
        $username = trim((string) ($input['username'] ?? ''));
        $email = str_lower(trim((string) ($input['email'] ?? '')));
        $phone = preg_replace('/[^0-9+]/', '', (string) ($input['phone'] ?? '')) ?? '';
        $password = (string) ($input['password'] ?? '');
        $passwordConfirm = (string) ($input['password_confirm'] ?? '');

        if (str_len($name) < 2) {
            return ['ok' => false, 'error' => 'Nama lengkap Admin minimal 2 karakter.'];
        }
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
            return ['ok' => false, 'error' => 'Username Admin harus 3–30 karakter.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'error' => 'Format alamat email Admin tidak valid.'];
        }
        if (str_len($password) < 6) {
            return ['ok' => false, 'error' => 'Password Admin minimal 6 karakter.'];
        }
        if ($password !== $passwordConfirm) {
            return ['ok' => false, 'error' => 'Konfirmasi password Admin tidak cocok.'];
        }

        try {
            $admin = Database::createUser([
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'phone' => $phone !== '' ? $phone : '081222568883',
                'company_name' => 'Manda Grup Nusantara (Internal Admin)',
                'password' => $password,
                'role' => 'admin',
            ]);
        } catch (InvalidArgumentException $ex) {
            return ['ok' => false, 'error' => $ex->getMessage()];
        }

        Database::logBehavior(
            'auth',
            'setup_admin_created',
            'Akun Admin baru "' . $admin['username'] . '" berhasil dibuat melalui setup_admin.php',
            null,
            'setup_admin.php',
            $admin
        );

        return ['ok' => true, 'user' => $admin];
    }

    public static function logout(): void
    {
        $user = self::currentUser();
        if ($user) {
            Database::logBehavior(
                'auth',
                'logout',
                'Logout dari akun ' . strtoupper((string) $user['role']),
                null,
                'logout.php',
                $user
            );
        }
        delete_cookie_now('MANDA_AUTH');
        self::$cachedUser = null;
        self::$resolved = false;
    }
}

// Pastikan cookie CSRF selalu siap sebelum output HTML dimulai (penting saat output_buffering=0)
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    csrf_token();
}
