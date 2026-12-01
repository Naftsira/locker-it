<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    public function index(): Response
    {
        $rows = DB::select("
            SELECT l.id, l.name, l.address, l.latitude, l.longitude,
                   COUNT(k.id) FILTER (WHERE k.status = 'AVAILABLE') AS available,
                   COUNT(k.id) AS total
            FROM locations l
            JOIN cities c ON c.id = l.city_id AND c.is_available
            LEFT JOIN lockers k ON k.location_id = l.id
            WHERE l.is_active
            GROUP BY l.id
            ORDER BY l.name
        ");

        $locations = array_map(fn ($r) => [
            'id' => (int) $r->id,
            'name' => $r->name,
            'address' => $r->address,
            'latitude' => (float) $r->latitude,
            'longitude' => (float) $r->longitude,
            'available' => (int) $r->available,
            'total' => (int) $r->total,
        ], $rows);

        return Inertia::render('locations/index', ['locations' => $locations]);
    }
    public function show(int $id): Response
    {
        $location = DB::selectOne("
            SELECT l.id, l.name, l.address
            FROM locations l
            JOIN cities c ON c.id = l.city_id AND c.is_available
            WHERE l.id = ? AND l.is_active
        ", [$id]);

        abort_if($location === null, 404);

        $lockers = DB::select("
            SELECT id, locker_number, size, status
            FROM lockers
            WHERE location_id = ?
            ORDER BY CASE size WHEN 'SMALL' THEN 1 WHEN 'MEDIUM' THEN 2 ELSE 3 END,
                     locker_number
        ", [$id]);

        $rate = DB::selectOne("SELECT hourly_rate FROM settings WHERE id = 1");

        return Inertia::render('locations/show', [
            'location' => [
                'id' => (int) $location->id,
                'name' => $location->name,
                'address' => $location->address,
            ],
            'lockers' => array_map(fn ($k) => [
                'id' => (int) $k->id,
                'number' => $k->locker_number,
                'size' => $k->size,
                'status' => $k->status,
            ], $lockers),
            'hourlyRate' => $rate ? (float) $rate->hourly_rate : null,
        ]);
    }
}
