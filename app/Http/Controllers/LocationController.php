<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    /** Langkah 1: pilih kota (termasuk yang masih "segera hadir"). */
    public function cities(): Response
    {
        $rows = DB::select(<<<'SQL'
            SELECT c.id, c.name, c.slug, c.is_available::int AS is_available,
                   COUNT(DISTINCT l.id) AS locations,
                   COUNT(k.id) AS available
            FROM cities c
            LEFT JOIN locations l ON l.city_id = c.id AND l.is_active
            LEFT JOIN lockers k ON k.location_id = l.id AND k.status = 'AVAILABLE'
            GROUP BY c.id, c.name, c.slug, c.is_available
            ORDER BY c.is_available DESC, c.name
            SQL);

        return Inertia::render('locations/cities', [
            'cities' => array_map(fn ($c) => [
                'id' => (int) $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'is_available' => (bool) (int) $c->is_available,
                'locations' => (int) $c->locations,
                'available' => (int) $c->available,
            ], $rows),
        ]);
    }

    /** Langkah 2: peta lokasi di satu kota yang tersedia. */
    public function index(string $slug): Response
    {
        $city = DB::selectOne(
            'SELECT id, name, slug FROM cities WHERE slug = ? AND is_available',
            [$slug]
        );
        abort_if($city === null, 404);

        $rows = DB::select(<<<'SQL'
            SELECT l.id, l.name, l.address, l.latitude, l.longitude,
                   COUNT(k.id) FILTER (WHERE k.status = 'AVAILABLE') AS available,
                   COUNT(k.id) AS total
            FROM locations l
            LEFT JOIN lockers k ON k.location_id = l.id
            WHERE l.is_active AND l.city_id = ?
            GROUP BY l.id
            ORDER BY l.name
            SQL, [$city->id]);

        return Inertia::render('locations/index', [
            'city' => ['name' => $city->name, 'slug' => $city->slug],
            'locations' => array_map(fn ($r) => [
                'id' => (int) $r->id,
                'name' => $r->name,
                'address' => $r->address,
                'latitude' => (float) $r->latitude,
                'longitude' => (float) $r->longitude,
                'available' => (int) $r->available,
                'total' => (int) $r->total,
            ], $rows),
        ]);
    }

    /** Langkah 3: daftar loker di satu lokasi. */
    public function show(int $id): Response
    {
        $location = DB::selectOne(<<<'SQL'
            SELECT l.id, l.name, l.address, c.slug AS city_slug,
                   (SELECT hourly_rate FROM settings WHERE id = 1) AS hourly_rate
            FROM locations l
            JOIN cities c ON c.id = l.city_id AND c.is_available
            WHERE l.id = ? AND l.is_active
            SQL, [$id]);

        abort_if($location === null, 404);

        $lockers = DB::select(<<<'SQL'
            SELECT id, locker_number, size, status
            FROM lockers
            WHERE location_id = ?
            ORDER BY CASE size WHEN 'SMALL' THEN 1 WHEN 'MEDIUM' THEN 2 ELSE 3 END,
                     locker_number
            SQL, [$id]);

        return Inertia::render('locations/show', [
            'location' => [
                'id' => (int) $location->id,
                'name' => $location->name,
                'address' => $location->address,
                'city_slug' => $location->city_slug,
            ],
            'lockers' => array_map(fn ($k) => [
                'id' => (int) $k->id,
                'number' => $k->locker_number,
                'size' => $k->size,
                'status' => $k->status,
            ], $lockers),
            'hourlyRate' => $location->hourly_rate === null ? null : (float) $location->hourly_rate,
        ]);
    }
}
