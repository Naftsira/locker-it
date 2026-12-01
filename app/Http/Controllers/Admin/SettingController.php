<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function edit(): Response
    {
        $s = DB::selectOne('SELECT hourly_rate, payment_window_minutes FROM settings WHERE id = 1');
        abort_if($s === null, 500, 'Baris settings (id=1) belum ada.');

        return Inertia::render('admin/settings', [
            'settings' => [
                'hourly_rate' => (float) $s->hourly_rate,
                'payment_window_minutes' => (int) $s->payment_window_minutes,
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hourly_rate' => ['required', 'numeric', 'gt:0'],
            'payment_window_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
        ]);

        DB::update(
            'UPDATE settings SET hourly_rate = ?, payment_window_minutes = ?, updated_at = now() WHERE id = 1',
            [$data['hourly_rate'], $data['payment_window_minutes']]
        );

        return back();
    }
}
