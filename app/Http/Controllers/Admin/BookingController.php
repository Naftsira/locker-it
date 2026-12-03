<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $d = $request->validate([
            'status' => ['nullable', Rule::in([
                'AWAITING_PAYMENT', 'AWAITING_VERIFICATION', 'ACTIVE', 'COMPLETED', 'CANCELLED', 'REJECTED',
            ])],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $status = $d['status'] ?? null;
        $page = (int) ($d['page'] ?? 1);
        $per = 25;

        $rows = DB::select(<<<'SQL'
            SELECT b.id, b.status, b.duration_hours, b.total_price,
                   to_char(b.start_at AT TIME ZONE 'UTC', 'YYYY-MM-DD"T"HH24:MI:SS"Z"') AS start_at,
                   to_char(b.end_at AT TIME ZONE 'UTC', 'YYYY-MM-DD"T"HH24:MI:SS"Z"') AS end_at,
                   u.name AS customer, u.email,
                   l.name AS location, k.locker_number,
                   p.status AS payment_status
            FROM bookings b
            JOIN users u ON u.id = b.user_id
            JOIN lockers k ON k.id = b.locker_id
            JOIN locations l ON l.id = k.location_id
            LEFT JOIN payments p ON p.booking_id = b.id
            WHERE (?::text IS NULL OR b.status = ?)
            ORDER BY b.id DESC
            LIMIT ? OFFSET ?
            SQL, [$status, $status, $per + 1, ($page - 1) * $per]);

        $hasMore = count($rows) > $per;

        return Inertia::render('admin/bookings', [
            'bookings' => array_map(fn ($r) => [
                'id' => (int) $r->id,
                'status' => $r->status,
                'payment_status' => $r->payment_status,
                'duration_hours' => (int) $r->duration_hours,
                'total_price' => (float) $r->total_price,
                'start_at' => $r->start_at,
                'end_at' => $r->end_at,
                'customer' => $r->customer,
                'email' => $r->email,
                'location' => $r->location,
                'locker' => $r->locker_number,
            ], array_slice($rows, 0, $per)),
            'status' => $status,
            'page' => $page,
            'hasMore' => $hasMore,
        ]);
    }
}
