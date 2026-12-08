<?php

namespace App\Http\Middleware;

use App\Support\Sweeper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SweepExpired
{
    private const FORCE_ROUTES = [
        'bookings.store',
        'bookings.payment',
        'bookings.command',
        'admin.payments.review',
        'admin.lockers.maintenance',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Hanya pengguna yang login; _boost adalah logger browser dev, bukan aktivitas pengguna.
        if ($request->user() && ! $request->is('_boost/*')) {
            if ($request->header('X-Sweep') === 'force' || $request->routeIs(self::FORCE_ROUTES)) {
                Sweeper::run();
            } else {
                Sweeper::runThrottled();
            }
        }

        return $next($request);
    }
}
