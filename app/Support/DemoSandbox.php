<?php

namespace App\Support;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Database-free demo runtime.
 *
 * Every request loads a fresh in-memory store from database/demo-seed.sql.
 * A visitor's changes are diffed against that seed and kept in the visitor's
 * own cookies (chunked, gzip + base64url), so nobody sees anyone else's data.
 */
class DemoSandbox
{
    public const DEMO_EMAIL = 'demo@zarrina.ir';

    public const DEMO_PASSWORD = 'Demo@1405';

    public const APP_KEY_FALLBACK = 'base64:jhM0C07CXeCsqU75y87FRKB00c/U+uXQKORBVJ2DHxQ=';

    private const COOKIE_PREFIX = 'demo_state';

    private const CHUNK_SIZE = 3500;

    private const MAX_CHUNKS = 4;

    private const STATE_VERSION = 1;

    private const LIFETIME_DAYS = 30;

    private const IGNORED_TABLES = [
        'users',
        'password_reset_tokens',
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
        'migrations',
    ];

    private static bool $prepared = false;

    /** @var array<int, string> */
    private static array $tables = [];

    /** @var array<string, array<int, string>> */
    private static array $columns = [];

    /** @var array<string, mixed> */
    private static array $seedSnapshot = [];

    private static string $incomingState = '';

    public static function enabled(): bool
    {
        if (VercelRuntime::isVercel()) {
            return true;
        }

        $value = $_ENV['DEMO_SANDBOX'] ?? $_SERVER['DEMO_SANDBOX'] ?? getenv('DEMO_SANDBOX');

        if (is_bool($value)) {
            return $value;
        }

        return is_string($value) && in_array(strtolower(trim($value)), ['1', 'true', 'on', 'yes'], true);
    }

    public static function handle(Request $request, Closure $next): Response
    {
        self::prepare();
        self::applyIncoming($request);

        $response = $next($request);

        self::persist($request, $response);

        return $response;
    }

    private static function prepare(): void
    {
        if (self::$prepared) {
            return;
        }
        self::$prepared = true;

        if ((string) config('app.key') === '') {
            config(['app.key' => self::APP_KEY_FALLBACK]);
        }

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'cookie',
            'cache.default' => 'array',
        ]);

        app('db')->purge('sqlite');

        $sql = file_get_contents(database_path('demo-seed.sql'));
        if ($sql === false) {
            throw new \RuntimeException('database/demo-seed.sql is missing.');
        }

        app('db')->connection('sqlite')->unprepared($sql);

        self::$tables = self::discoverTables();
        self::$seedSnapshot = self::snapshot();
    }

    private static function applyIncoming(Request $request): void
    {
        $first = $request->cookies->get(self::COOKIE_PREFIX);
        if (! is_string($first) || $first === '') {
            return;
        }

        $chunks = [$first];
        for ($i = 1; $i < self::MAX_CHUNKS; $i++) {
            $part = $request->cookies->get(self::COOKIE_PREFIX.'_'.$i);
            if (! is_string($part) || $part === '') {
                break;
            }
            $chunks[] = $part;
        }

        self::$incomingState = implode('', $chunks);

        $state = self::decodeState(self::$incomingState);
        if ($state !== null) {
            self::applyDelta($state['t']);
        }
    }

    /** @param array<string, mixed> $tablesOps */
    private static function applyDelta(array $tablesOps): void
    {
        foreach ($tablesOps as $table => $ops) {
            if (! is_string($table) || ! is_array($ops) || ! in_array($table, self::$tables, true)) {
                continue;
            }

            try {
                if (self::hasId($table)) {
                    if (isset($ops['d']) && is_array($ops['d'])) {
                        $ids = array_values(array_filter($ops['d'], fn ($id) => is_int($id) || is_string($id)));
                        if ($ids !== []) {
                            app('db')->table($table)->whereIn('id', $ids)->delete();
                        }
                    }
                    foreach (($ops['u'] ?? []) as $row) {
                        if (! is_array($row) || ! isset($row['id'])) {
                            continue;
                        }
                        $clean = self::cleanRow($table, $row);
                        if ($clean !== []) {
                            app('db')->table($table)->where('id', $row['id'])->update($clean);
                        }
                    }
                    foreach (($ops['c'] ?? []) as $row) {
                        if (! is_array($row)) {
                            continue;
                        }
                        $clean = self::cleanRow($table, $row);
                        if ($clean !== []) {
                            app('db')->table($table)->insert($clean);
                        }
                    }
                } elseif (isset($ops['r']) && is_array($ops['r'])) {
                    app('db')->table($table)->delete();
                    foreach ($ops['r'] as $row) {
                        if (! is_array($row)) {
                            continue;
                        }
                        $clean = self::cleanRow($table, $row);
                        if ($clean !== []) {
                            app('db')->table($table)->insert($clean);
                        }
                    }
                }
            } catch (Throwable) {
                // Ignore a corrupted or tampered part; the rest of the state still applies.
            }
        }
    }

    private static function persist(Request $request, Response $response): void
    {
        $encoded = '';
        try {
            $delta = self::diff(self::$seedSnapshot, self::snapshot());
            if ($delta !== []) {
                $encoded = self::encodeState($delta);
            }
        } catch (Throwable) {
            return;
        }

        if ($encoded === self::$incomingState) {
            return;
        }

        if ($encoded !== '' && strlen($encoded) > self::CHUNK_SIZE * self::MAX_CHUNKS) {
            return;
        }

        $chunks = $encoded === '' ? [] : str_split($encoded, self::CHUNK_SIZE);
        $expires = time() + self::LIFETIME_DAYS * 86400;

        for ($i = 0; $i < self::MAX_CHUNKS; $i++) {
            $name = $i === 0 ? self::COOKIE_PREFIX : self::COOKIE_PREFIX.'_'.$i;

            if (isset($chunks[$i])) {
                $response->headers->setCookie(Cookie::create(
                    $name,
                    $chunks[$i],
                    $expires,
                    '/',
                    null,
                    $request->isSecure(),
                    true,
                    false,
                    'lax',
                ));
            } elseif ($request->cookies->has($name)) {
                $response->headers->setCookie(Cookie::create(
                    $name,
                    '',
                    time() - 3600,
                    '/',
                    null,
                    $request->isSecure(),
                    true,
                    false,
                    'lax',
                ));
            }
        }
    }

    /** @return array<int, string> */
    private static function discoverTables(): array
    {
        $rows = app('db')->select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'");

        $names = array_map(fn ($row) => (string) $row->name, $rows);

        return array_values(array_filter($names, fn ($name) => ! in_array($name, self::IGNORED_TABLES, true)));
    }

    private static function hasId(string $table): bool
    {
        return in_array('id', self::columns($table), true);
    }

    /** @return array<int, string> */
    private static function columns(string $table): array
    {
        return self::$columns[$table] ??= app('db')->getSchemaBuilder()->getColumnListing($table);
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private static function cleanRow(string $table, array $row): array
    {
        $columns = self::columns($table);
        $clean = [];
        foreach ($row as $key => $value) {
            if (is_string($key) && in_array($key, $columns, true)) {
                $clean[$key] = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value;
            }
        }

        return $clean;
    }

    /** @return array<string, mixed> */
    private static function snapshot(): array
    {
        $snapshot = [];
        foreach (self::$tables as $table) {
            $rows = app('db')->table($table)->get()->map(fn ($row) => (array) $row)->all();

            if (self::hasId($table)) {
                $map = [];
                foreach ($rows as $row) {
                    $map[(string) $row['id']] = $row;
                }
                $snapshot[$table] = $map;
            } else {
                $keys = array_map(fn ($row) => self::rowKey($row), $rows);
                sort($keys);
                $snapshot[$table] = $keys;
            }
        }

        return $snapshot;
    }

    /**
     * @param  array<string, mixed>  $seed
     * @param  array<string, mixed>  $current
     * @return array<string, mixed>
     */
    private static function diff(array $seed, array $current): array
    {
        $delta = [];

        foreach ($current as $table => $rows) {
            if (self::hasId($table)) {
                $base = $seed[$table] ?? [];
                $ops = [];

                foreach ($base as $id => $row) {
                    if (! array_key_exists($id, $rows)) {
                        $ops['d'][] = (int) $id;
                    }
                }
                foreach ($rows as $id => $row) {
                    if (! array_key_exists($id, $base)) {
                        $ops['c'][$id] = $row;
                    } elseif (self::rowKey($row) !== self::rowKey($base[$id])) {
                        $ops['u'][$id] = $row;
                    }
                }

                if ($ops !== []) {
                    $delta[$table] = $ops;
                }
            } else {
                $base = $seed[$table] ?? null;
                if ($base === null || $rows !== $base) {
                    $delta[$table] = ['r' => app('db')->table($table)->get()->map(fn ($row) => (array) $row)->all()];
                }
            }
        }

        return $delta;
    }

    /** @param array<string, mixed> $row */
    private static function rowKey(array $row): string
    {
        return (string) json_encode($row, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
    }

    /** @param array<string, mixed> $delta */
    private static function encodeState(array $delta): string
    {
        $json = json_encode(['v' => self::STATE_VERSION, 't' => $delta], JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        $gz = $json === false ? false : gzencode($json, 9);
        if ($gz === false) {
            return '';
        }

        return rtrim(strtr(base64_encode($gz), '+/', '-_'), '=');
    }

    /** @return array{v: int, t: array<string, mixed>}|null */
    private static function decodeState(string $encoded): ?array
    {
        $b64 = strtr($encoded, '-_', '+/');
        $pad = strlen($b64) % 4;
        if ($pad !== 0) {
            $b64 .= str_repeat('=', 4 - $pad);
        }

        $raw = base64_decode($b64, true);
        if ($raw === false) {
            return null;
        }

        $gz = @gzdecode($raw);
        if ($gz === false) {
            return null;
        }

        $data = json_decode($gz, true);
        if (! is_array($data) || ($data['v'] ?? null) !== self::STATE_VERSION || ! is_array($data['t'] ?? null)) {
            return null;
        }

        return $data;
    }
}
