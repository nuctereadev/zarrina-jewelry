<?php

namespace App\Support;

class VercelRuntime
{
    private const MIME_TYPES = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'mjs' => 'application/javascript; charset=utf-8',
        'json' => 'application/json; charset=utf-8',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'txt' => 'text/plain; charset=utf-8',
        'xml' => 'application/xml; charset=utf-8',
    ];

    public static function isVercel(): bool
    {
        $val = $_ENV['VERCEL'] ?? $_SERVER['VERCEL'] ?? getenv('VERCEL');

        return $val !== false && $val !== '' && $val !== '0';
    }

    public static function shouldUseTmpStorage(string $projectRoot): bool
    {
        return self::isVercel() || ! is_writable($projectRoot.'/storage/framework/views');
    }

    public static function tmpRoot(): string
    {
        $custom = $_ENV['VERCEL_TMP_DIR'] ?? $_SERVER['VERCEL_TMP_DIR'] ?? getenv('VERCEL_TMP_DIR');
        if (is_string($custom) && $custom !== '') {
            return rtrim($custom, '/\\');
        }

        if (is_dir('/tmp') && is_writable('/tmp')) {
            return '/tmp';
        }

        return rtrim(sys_get_temp_dir(), '/\\');
    }

    public static function configureEnvironment(): void
    {
        $tmp = self::tmpRoot();

        $dirs = [
            $tmp.'/bootstrap',
            $tmp.'/uploads',
            $tmp.'/storage/app/private',
            $tmp.'/storage/app/public',
            $tmp.'/storage/framework/cache/data',
            $tmp.'/storage/framework/sessions',
            $tmp.'/storage/framework/views',
            $tmp.'/storage/logs',
        ];

        foreach ($dirs as $dir) {
            if (! is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
        }

        $defaults = [
            'APP_CONFIG_CACHE' => $tmp.'/bootstrap/config.php',
            'APP_EVENTS_CACHE' => $tmp.'/bootstrap/events.php',
            'APP_PACKAGES_CACHE' => $tmp.'/bootstrap/packages.php',
            'APP_ROUTES_CACHE' => $tmp.'/bootstrap/routes.php',
            'APP_SERVICES_CACHE' => $tmp.'/bootstrap/services.php',
            'VIEW_COMPILED_PATH' => $tmp.'/storage/framework/views',
            'LOG_CHANNEL' => 'stderr',
            'CACHE_STORE' => 'array',
            'SESSION_DRIVER' => 'cookie',
            'APP_KEY' => DemoSandbox::APP_KEY_FALLBACK,
            'APP_LOCALE' => 'fa',
            'DB_CONNECTION' => 'sqlite',
        ];

        foreach ($defaults as $key => $value) {
            self::setDefaultEnv($key, $value);
        }

        $connection = $_ENV['DB_CONNECTION'] ?? $_SERVER['DB_CONNECTION'] ?? getenv('DB_CONNECTION');
        if ($connection === 'sqlite' || $connection === false || $connection === '') {
            $currentDb = (string) ($_ENV['DB_DATABASE'] ?? $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE'));
            $normDb = str_replace('\\', '/', $currentDb);
            $normTmp = rtrim(str_replace('\\', '/', $tmp), '/');
            if ($currentDb === '' || ($currentDb !== ':memory:' && ! str_starts_with($normDb, $normTmp.'/'))) {
                self::setEnv('DB_DATABASE', $tmp.'/database.sqlite');
            }
        }
    }

    public static function serveStaticAsset(string $publicDir): bool
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($method !== 'GET' && $method !== 'HEAD') {
            return false;
        }

        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if (! is_string($uriPath) || $uriPath === '' || $uriPath === '/') {
            return false;
        }

        $relative = ltrim(rawurldecode($uriPath), '/');
        if ($relative === '' || str_contains($relative, "\0") || str_contains($relative, '..')) {
            return false;
        }

        $segments = explode('/', str_replace('\\', '/', $relative));
        foreach ($segments as $segment) {
            if ($segment === '' || str_starts_with($segment, '.')) {
                return false;
            }
        }

        $targetReal = self::resolveAssetInDir($publicDir, $segments);

        // Ephemeral demo uploads on Vercel are stored in /tmp/uploads instead of public/images
        if ($targetReal === null && count($segments) === 2 && $segments[0] === 'images' && self::isVercel()) {
            $targetReal = self::resolveAssetInDir(self::tmpRoot().'/uploads', [$segments[1]]);
        }

        if ($targetReal === null) {
            return false;
        }

        $ext = strtolower(pathinfo($targetReal, PATHINFO_EXTENSION));
        if ($ext === 'php' || $ext === 'phtml' || $ext === '') {
            return false;
        }

        $mime = self::MIME_TYPES[$ext] ?? 'application/octet-stream';
        if ($ext === 'jpg' || $ext === 'jpeg') {
            $head = @file_get_contents($targetReal, false, null, 0, 12);
            if (is_string($head) && str_starts_with($head, "\x89PNG")) {
                $mime = 'image/png';
            }
        }

        header('Content-Type: '.$mime);
        header('Content-Length: '.(string) filesize($targetReal));
        header('Cache-Control: public, max-age=86400');

        if ($method === 'GET') {
            readfile($targetReal);
        }

        return true;
    }

    /** @param array<int, string> $segments */
    private static function resolveAssetInDir(string $baseDir, array $segments): ?string
    {
        $baseReal = realpath($baseDir);
        if ($baseReal === false) {
            return null;
        }

        $targetReal = realpath($baseReal.DIRECTORY_SEPARATOR.implode(DIRECTORY_SEPARATOR, $segments));
        if ($targetReal === false || ! is_file($targetReal)) {
            return null;
        }

        $prefix = rtrim($baseReal, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

        return str_starts_with($targetReal, $prefix) ? $targetReal : null;
    }

    private static function setDefaultEnv(string $key, string $value): void
    {
        $existing = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($existing === false || $existing === '') {
            self::setEnv($key, $value);
        }
    }

    private static function setEnv(string $key, string $value): void
    {
        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}
