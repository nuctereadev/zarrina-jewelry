<?php

namespace App\Http\Middleware;

use App\Support\DemoSandbox;
use App\Support\VercelDemoDatabase;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoDatabaseReady
{
    public function handle(Request $request, Closure $next): Response
    {
        if (DemoSandbox::enabled()) {
            return DemoSandbox::handle($request, $next);
        }

        VercelDemoDatabase::ensureReady();

        return $next($request);
    }
}
