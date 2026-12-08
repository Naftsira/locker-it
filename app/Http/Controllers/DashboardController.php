<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response|RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $uid = $request->user()->id;

        $cur = DB::selectOne(<<<'SQL'
            SELECT b.id, b.status, b.duration_hours, b.total_price,
                   to_char(b.start_at AT TIME ZONE 'UTC', 'YYYY-MM-DD"T"HH24:MI:SS"Z"') AS start_at,
                   to_char(b.end_at AT TIME ZONE 'UTC', 'YYYY-MM-DD"T"HH24:MI:SS"Z"') AS end_at,
                   EXTRACT(EPOCH FROM (b.end_at - now()))::int AS seconds_remaining,
                   k.locker_number, k.size, k.door_state, l.name AS location
            FROM bookings b
            JOIN lockers k ON k.id = b.locker_id
            JOIN locations l ON l.id = k.location_id
            WHERE b.user_id = ?
              AND b.status IN ('AWAITING_PAYMENT', 'AWAITING_VERIFICATION', 'ACTIVE')
            LIMIT 1
            SQL, [$uid]);

        $history = DB::select(<<<'SQL'
            SELECT b.id, b.status, b.duration_hours, b.total_price,
                   l.name AS location, k.locker_number
            FROM bookings b
            JOIN lockers k ON k.id = b.locker_id
            JOIN locations l ON l.id = k.location_id
            WHERE b.user_id = ? AND b.status IN ('COMPLETED', 'CANCELLED', 'REJECTED')
            ORDER BY b.id DESC
            LIMIT 5
            SQL, [$uid]);

        return Inertia::render('dashboard', [
            'userId' => $uid,
            'current' => $cur === null ? null : [
                'id' => (int) $cur->id,
                'status' => $cur->status,
                'duration_hours' => (int) $cur->duration_hours,
                'total_price' => (float) $cur->total_price,
                'start_at' => $cur->start_at,
                'end_at' => $cur->end_at,
                'seconds_remaining' => $cur->seconds_remaining === null ? null : max(0, (int) $cur->seconds_remaining),
                'locker' => $cur->locker_number,
                'size' => $cur->size,
                'door' => $cur->door_state,
                'location' => $cur->location,
            ],
            'history' => array_map(fn ($b) => [
                'id' => (int) $b->id,
                'status' => $b->status,
                'duration_hours' => (int) $b->duration_hours,
                'total_price' => (float) $b->total_price,
                'location' => $b->location,
                'locker' => $b->locker_number,
            ], $history),
        ]);
    }
}
