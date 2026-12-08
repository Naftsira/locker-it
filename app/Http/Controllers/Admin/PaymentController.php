<?php

namespace App\Http\Controllers\Admin;

use App\Events\PaymentRejected;
use App\Events\PaymentVerified;
use App\Http\Controllers\Controller;
use App\Support\Pg;
use App\Support\Realtime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function index(Request $request): Response
    {
        $data = $request->validate(['page' => ['sometimes', 'integer', 'min:1', 'max:2147483647']]);
        $page = (int) ($data['page'] ?? 1);
        $perPage = 25;

        $rows = DB::select(<<<'SQL'
            SELECT p.id, p.booking_id, p.amount, p.payment_reference,
                   to_char(p.submitted_at AT TIME ZONE 'UTC', 'YYYY-MM-DD"T"HH24:MI:SS"Z"') AS submitted_at,
                   u.name AS customer, u.email,
                   l.name AS location, k.locker_number, b.duration_hours
            FROM payments p
            JOIN bookings b ON b.id = p.booking_id
            JOIN users u ON u.id = b.user_id
            JOIN lockers k ON k.id = b.locker_id
            JOIN locations l ON l.id = k.location_id
            WHERE p.status = 'SUBMITTED'
            ORDER BY p.submitted_at, p.id
            LIMIT ? OFFSET ?
            SQL, [$perPage + 1, ($page - 1) * $perPage]);

        return Inertia::render('admin/payments', [
            'payments' => array_map(fn ($r) => [
                'id' => (int) $r->id,
                'booking_id' => (int) $r->booking_id,
                'amount' => (float) $r->amount,
                'reference' => $r->payment_reference,
                'submitted_at' => $r->submitted_at,
                'customer' => $r->customer,
                'email' => $r->email,
                'location' => $r->location,
                'locker' => $r->locker_number,
                'duration_hours' => (int) $r->duration_hours,
            ], array_slice($rows, 0, $perPage)),
            'page' => $page,
            'hasMore' => count($rows) > $perPage,
        ]);
    }

    public function proof(int $id): StreamedResponse
    {
        $row = DB::selectOne('SELECT proof_path FROM payments WHERE id = ?', [$id]);

        abort_if(
            $row === null || $row->proof_path === null || ! Storage::exists($row->proof_path),
            404
        );

        return Storage::response($row->proof_path);
    }

    public function review(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'approve' => ['required', 'boolean'],
            'reason' => [
                Rule::requiredIf(fn () => ! $request->boolean('approve')),
                'nullable', 'string', 'max:500',
            ],
        ]);

        $pay = DB::selectOne('SELECT booking_id FROM payments WHERE id = ?', [$id]);
        abort_if($pay === null, 404);

        $approve = (bool) $data['approve'];

        Pg::run(fn () => DB::select(
            'SELECT review_payment(?, ?, ?::boolean, ?)',
            [$id, $request->user()->id, $approve ? 'true' : 'false', $approve ? null : $data['reason']]
        ));

        Realtime::booking([(int) $pay->booking_id], $approve ? PaymentVerified::class : PaymentRejected::class);

        return back();
    }
}
