<?php

namespace App\Http\Controllers;

use App\Events\PaymentSubmitted;
use App\Support\Pg;
use App\Support\Qris;
use App\Support\Realtime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {

        $rows = DB::select('
            SELECT b.id, b.status, b.duration_hours, b.total_price,
                   l.name AS location, k.locker_number
            FROM bookings b
            JOIN lockers k ON k.id = b.locker_id
            JOIN locations l ON l.id = k.location_id
            WHERE b.user_id = ?
            ORDER BY b.id DESC
            LIMIT 20
        ', [$request->user()->id]);

        return Inertia::render('bookings/index', [
            'bookings' => array_map(fn ($b) => [
                'id' => (int) $b->id,
                'status' => $b->status,
                'duration_hours' => (int) $b->duration_hours,
                'total_price' => (float) $b->total_price,
                'location' => $b->location,
                'locker' => $b->locker_number,
            ], $rows),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $d = $request->validate([
            'locker_id' => ['required', 'integer'],
            'duration_hours' => ['required', 'integer', 'min:1'],
        ]);

        $total = DB::selectOne('SELECT hitung_total_harga(?) AS total', [$d['duration_hours']])->total;
        $qr = Qris::make($total);

        $row = Pg::run(fn () => DB::selectOne(
            'SELECT reserve_locker(?, ?, ?, ?) AS id',
            [$request->user()->id, $d['locker_id'], $d['duration_hours'], $qr]
        ));
        Realtime::lockers([(int) $d['locker_id']]);

        return redirect()->route('bookings.show', (int) $row->id);
    }

    public function show(Request $request, int $id): Response
    {

        $b = DB::selectOne(<<<'SQL'
            SELECT b.id, b.status, b.duration_hours, b.hourly_rate, b.total_price,
                   EXTRACT(EPOCH FROM (b.expires_at - now()))::int AS seconds_left,
                   to_char(b.start_at AT TIME ZONE 'UTC', 'YYYY-MM-DD"T"HH24:MI:SS"Z"') AS start_at,
                   to_char(b.end_at AT TIME ZONE 'UTC', 'YYYY-MM-DD"T"HH24:MI:SS"Z"') AS end_at,
                   k.locker_number, k.size, l.name AS location,
                   p.status AS payment_status, p.qr_payload, p.amount, p.rejection_reason
            FROM bookings b
            JOIN lockers k ON k.id = b.locker_id
            JOIN locations l ON l.id = k.location_id
            LEFT JOIN payments p ON p.booking_id = b.id
            WHERE b.id = ? AND b.user_id = ?
            SQL, [$id, $request->user()->id]);

        abort_if($b === null, 404);

        return Inertia::render('bookings/show', [
            'userId' => $request->user()->id,
            'booking' => [
                'id' => (int) $b->id,
                'status' => $b->status,
                'duration_hours' => (int) $b->duration_hours,
                'hourly_rate' => (float) $b->hourly_rate,
                'total_price' => (float) $b->total_price,
                'seconds_left' => $b->seconds_left === null ? null : max(0, (int) $b->seconds_left),
                'start_at' => $b->start_at,
                'end_at' => $b->end_at,
                'locker' => $b->locker_number,
                'size' => $b->size,
                'location' => $b->location,
                'payment_status' => $b->payment_status,
                'qr_payload' => $b->qr_payload,
                'amount' => $b->amount === null ? null : (float) $b->amount,
                'rejection_reason' => $b->rejection_reason,
            ],
        ]);
    }

    public function submitPayment(Request $request, int $id): RedirectResponse
    {
        $d = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        $path = $request->file('proof')->store('payment-proofs');
        abort_if($path === false, 500, 'Gagal menyimpan bukti pembayaran.');

        try {
            Pg::run(fn () => DB::select(
                'SELECT submit_payment(?, ?, ?, ?)',
                [$id, $request->user()->id, $path, $d['reference'] ?? null]
            ));
        } catch (\Throwable $e) {
            Storage::delete($path); // function menolak: jangan sisakan file yatim
            throw $e;
        }
        Realtime::booking([$id], PaymentSubmitted::class);

        return redirect()->route('bookings.show', $id);
    }
}
