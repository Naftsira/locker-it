<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Pg;
use App\Support\Realtime;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LockerController extends Controller
{
    public function index(): Response
    {
        $rows = DB::select("
            SELECT k.id, k.locker_number, k.size, k.status, k.door_state,
                   l.name AS location
            FROM lockers k
            JOIN locations l ON l.id = k.location_id
            ORDER BY l.name,
                     CASE k.size WHEN 'SMALL' THEN 1 WHEN 'MEDIUM' THEN 2 ELSE 3 END,
                     k.locker_number
        ");

        $locations = DB::select('
            SELECT l.id, l.name, c.name AS city
            FROM locations l
            JOIN cities c ON c.id = l.city_id
            WHERE l.is_active
            ORDER BY c.name, l.name
        ');

        return Inertia::render('admin/lockers', [
            'lockers' => array_map(fn ($r) => [
                'id' => (int) $r->id,
                'number' => $r->locker_number,
                'size' => $r->size,
                'status' => $r->status,
                'door' => $r->door_state,
                'location' => $r->location,
            ], $rows),
            'locations' => array_map(fn ($l) => [
                'id' => (int) $l->id,
                'name' => $l->name,
                'city' => $l->city,
            ], $locations),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $d = $request->validate([
            'location_id' => ['required', 'integer', Rule::exists('locations', 'id')],
            'size' => ['required', Rule::in(['SMALL', 'MEDIUM', 'LARGE'])],
            'count' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        try {
            DB::insert(
                "WITH base AS (
                    SELECT COALESCE(MAX(substr(locker_number, 2)::int), 0) AS m
                    FROM lockers
                    WHERE location_id = ?::bigint AND size = ?::varchar
                )
                INSERT INTO lockers (location_id, locker_number, size, status, door_state, created_at, updated_at)
                SELECT ?::bigint,
                       ?::varchar || CASE WHEN n < 10 THEN '0' || n ELSE n::text END,
                       ?::varchar,
                       'AVAILABLE', 'CLOSED', now(), now()
                FROM base, generate_series(base.m + 1, base.m + ?::int) AS n",
                [
                    $d['location_id'], $d['size'],
                    $d['location_id'], substr($d['size'], 0, 1),
                    $d['size'], $d['count'],
                ]
            );
        } catch (QueryException $e) {
            if (($e->errorInfo[0] ?? null) === '23505') {
                throw ValidationException::withMessages([
                    'db' => 'Nomor loker bentrok dengan penambahan lain. Coba lagi.',
                ]);
            }
            throw $e;
        }

        return back();
    }

    public function maintenance(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['on' => ['required', 'boolean']]);

        Pg::run(fn () => DB::select(
            'SELECT set_locker_maintenance(?, ?, ?::boolean)',
            [$id, $request->user()->id, $data['on'] ? 'true' : 'false']
        ));
        Realtime::lockers([$id]);

        return back();
    }
}
