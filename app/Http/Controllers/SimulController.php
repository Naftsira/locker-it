<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SimulController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $b = DB::selectOne(<<<'SQL'
            SELECT b.id, b.locker_id, k.locker_number, k.door_state, l.name AS location
            FROM bookings b
            JOIN lockers k ON k.id = b.locker_id
            JOIN locations l ON l.id = k.location_id
            WHERE b.user_id = ? AND b.status = 'ACTIVE'
            LIMIT 1
            SQL, [$request->user()->id]);

        return Inertia::render('simul', [
            'userId' => $request->user()->id,
            'booking' => $b === null ? null : [
                'id' => (int) $b->id,
                'locker_id' => (int) $b->locker_id,
                'locker' => $b->locker_number,
                'location' => $b->location,
                'door' => $b->door_state,
            ],
        ]);
    }
}
