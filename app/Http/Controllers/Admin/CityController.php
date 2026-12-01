<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CityController extends Controller
{
    public function index(): Response
    {
        $rows = DB::select('SELECT id, name, slug, is_available::int AS is_available FROM cities ORDER BY name');

        return Inertia::render('admin/cities', [
            'cities' => array_map(fn ($c) => [
                'id' => (int) $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'is_available' => (bool) (int) $c->is_available,
            ], $rows),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', Rule::unique('cities', 'slug')],
        ]);

        DB::insert(
            'INSERT INTO cities (name, slug, is_available, created_at, updated_at) VALUES (?, ?, false, now(), now())',
            [$data['name'], $data['slug']]
        );

        return back();
    }

    public function toggle(int $id): RedirectResponse
    {
        $n = DB::update('UPDATE cities SET is_available = NOT is_available, updated_at = now() WHERE id = ?', [$id]);
        abort_if($n === 0, 404);

        return back();
    }
}
