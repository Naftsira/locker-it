<?php

namespace App\Http\Middleware;

use App\Support\Sweeper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SweepExpired
{
    public function handle(Request $request, Closure $next): Response
    {
        // Hanya pengguna yang login; _boost adalah logger browser dev, bukan aktivitas pengguna.
        if ($request->user() && ! $request->is('_boost/*')) {
            if (! $request->isMethodSafe() || $request->header('X-Sweep') === 'force') {
                Sweeper::run();
            } else {
                Sweeper::runThrottled();
            }
        }

        return $next($request);
    }
}
