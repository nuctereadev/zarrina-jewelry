<?php

declare(strict_types=1);

use App\Support\VercelRuntime;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

$root = dirname(__DIR__);
chdir($root);

require_once $root.'/app/Support/VercelRuntime.php';

// Serve static assets from public/ (and ephemeral /tmp/uploads) directly
// without ever exposing PHP files or hidden configuration files.
if (VercelRuntime::serveStaticAsset($root.'/public')) {
    return;
}

define('LARAVEL_START', microtime(true));

require $root.'/vendor/autoload.php';

if (VercelRuntime::shouldUseTmpStorage($root)) {
    VercelRuntime::configureEnvironment();
}

/** @var Application $app */
$app = require_once $root.'/bootstrap/app.php';

if (VercelRuntime::shouldUseTmpStorage($root)) {
    $tmp = VercelRuntime::tmpRoot();
    if (preg_match('/^[A-Za-z]:[\\\\\/]/', $tmp, $matches)) {
        $app->addAbsoluteCachePathPrefix($matches[0]);
    }
    $app->useStoragePath($tmp.'/storage');
}

$app->handleRequest(Request::capture());
