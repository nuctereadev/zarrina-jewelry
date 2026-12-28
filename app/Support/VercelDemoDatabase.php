<?php

namespace App\Support;

use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VercelDemoDatabase
{
    public static function shouldInitialize(): bool
    {
        if (config('database.default') !== 'sqlite') {
            return false;
        }

        $dbPath = (string) config('database.connections.sqlite.database');
        if ($dbPath === '' || $dbPath === ':memory:') {
            return false;
        }

        return VercelRuntime::isVercel() || self::isInsideTmp($dbPath);
    }

    public static function ensureReady(): void
    {
        if (! self::shouldInitialize()) {
            return;
        }

        $dbPath = (string) config('database.connections.sqlite.database');
        $readyMarker = $dbPath.'.ready';

        if (is_file($readyMarker) && is_file($dbPath) && filesize($dbPath) > 0) {
            return;
        }

        $dir = dirname($dbPath);
        if (! is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $lockHandle = fopen($dbPath.'.lock', 'c+');
        if ($lockHandle === false) {
            return;
        }

        try {
            if (! flock($lockHandle, LOCK_EX)) {
                return;
            }

            clearstatcache(true, $readyMarker);
            clearstatcache(true, $dbPath);

            if (is_file($readyMarker) && is_file($dbPath) && filesize($dbPath) > 0) {
                return;
            }

            if (! is_file($dbPath)) {
                touch($dbPath);
                DB::purge('sqlite');
            }

            if (self::hasPendingMigrations()) {
                Artisan::call('migrate', ['--force' => true]);
            }

            if (Schema::hasTable('settings') && Setting::query()->count() === 0) {
                Artisan::call('db:seed', ['--class' => SiteContentSeeder::class, '--force' => true]);
                Setting::forgetCache();
            }

            if (Schema::hasTable('users')) {
                DatabaseSeeder::seedAdminFromEnv();
            }

            @file_put_contents($readyMarker, (string) time(), LOCK_EX);
        } finally {
            @flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
        }
    }

    private static function hasPendingMigrations(): bool
    {
        $migrator = app('migrator');
        $repository = $migrator->getRepository();

        if (! $repository->repositoryExists()) {
            return true;
        }

        $files = $migrator->getMigrationFiles([database_path('migrations')]);
        $ran = $repository->getRan();

        return count(array_diff(array_keys($files), $ran)) > 0;
    }

    private static function isInsideTmp(string $path): bool
    {
        $norm = str_replace('\\', '/', $path);
        $tmp = rtrim(str_replace('\\', '/', VercelRuntime::tmpRoot()), '/');

        return str_starts_with($norm, $tmp.'/') || str_starts_with($norm, '/tmp/');
    }
}
