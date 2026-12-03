<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    private const LOCKER_STATUSES = ['AVAILABLE', 'RESERVED', 'PENDING_VERIFICATION', 'OCCUPIED', 'MAINTENANCE'];

    private const BOOKING_STATUSES = [
        'AWAITING_PAYMENT', 'AWAITING_VERIFICATION', 'ACTIVE', 'COMPLETED', 'CANCELLED', 'REJECTED',
    ];

    public function index(): Response
    {
        $lockers = collect(DB::select('SELECT status, COUNT(*)::int AS n FROM lockers GROUP BY status'))
            ->pluck('n', 'status');
        $bookings = collect(DB::select('SELECT status, COUNT(*)::int AS n FROM bookings GROUP BY status'))
            ->pluck('n', 'status');
        $pending = (int) DB::selectOne("SELECT COUNT(*)::int AS n FROM payments WHERE status = 'SUBMITTED'")->n;

        return Inertia::render('admin/dashboard', [
            'stats' => [
                'lockers' => collect(self::LOCKER_STATUSES)
                    ->mapWithKeys(fn ($s) => [$s => (int) ($lockers[$s] ?? 0)])->all(),
                'bookings' => collect(self::BOOKING_STATUSES)
                    ->mapWithKeys(fn ($s) => [$s => (int) ($bookings[$s] ?? 0)])->all(),
                'pendingPayments' => $pending,
            ],
        ]);
    }
}
