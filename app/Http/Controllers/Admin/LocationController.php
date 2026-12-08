<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    public function index(): Response
    {
        $rows = DB::select('
            SELECT l.id, l.city_id, c.name AS city, l.name, l.address,
                   l.latitude, l.longitude, l.is_active::int AS is_active
            FROM locations l
            JOIN cities c ON c.id = l.city_id
            ORDER BY c.name, l.name
        ');

        return Inertia::render('admin/locations', [
            'locations' => array_map(fn ($l) => [
                'id' => (int) $l->id,
                'city_id' => (int) $l->city_id,
                'city' => $l->city,
                'name' => $l->name,
                'address' => $l->address,
                'latitude' => (float) $l->latitude,
                'longitude' => (float) $l->longitude,
                'is_active' => (bool) (int) $l->is_active,
            ], $rows),
            'cities' => array_map(
                fn ($c) => ['id' => (int) $c->id, 'name' => $c->name],
                DB::select('SELECT id, name FROM cities ORDER BY name')
            ),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $d = $request->validate($this->rules($request));

        DB::insert(
            'INSERT INTO locations (city_id, name, address, latitude, longitude, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, true, now(), now())',
            [$d['city_id'], $d['name'], $d['address'], $d['latitude'], $d['longitude']]
        );

        return back();
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $d = $request->validate($this->rules($request, $id));

        $n = DB::update(
            'UPDATE locations
             SET city_id = ?, name = ?, address = ?, latitude = ?, longitude = ?, updated_at = now()
             WHERE id = ?',
            [$d['city_id'], $d['name'], $d['address'], $d['latitude'], $d['longitude'], $id]
        );
        abort_if($n === 0, 404);

        return back();
    }

    public function toggle(int $id): RedirectResponse
    {
        $n = DB::update('UPDATE locations SET is_active = NOT is_active, updated_at = now() WHERE id = ?', [$id]);
        abort_if($n === 0, 404);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(Request $request, ?int $id = null): array
    {
        return [
            'city_id' => ['required', 'integer', Rule::exists('cities', 'id')],
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('locations', 'name')->where('city_id', $request->input('city_id'))->ignore($id),
            ],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}
