<?php

namespace App\Http\Middleware;

use App\Support\VercelDemoDatabase;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoDatabaseReady
{
    public function handle(Request $request, Closure $next): Response
    {
        VercelDemoDatabase::ensureReady();

        return $next($request);
    }
}
