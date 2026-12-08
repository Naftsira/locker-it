<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    private const KEY = 'reports:mv_refreshed_at';

    public function index(): Response
    {
        $last = Cache::get(self::KEY);

        // Hemat Neon: tidak ada scheduler; MV disegarkan saat laporan dibuka bila sudah basi.
        if ($last === null || time() - (int) $last >= 86400) {
            try {
                Cache::lock('reports:refresh', 300)->get(function (): void {
                    $latest = Cache::get(self::KEY);
                    if ($latest === null || time() - (int) $latest >= 86400) {
                        $this->refresh();
                    }
                });
                $last = Cache::get(self::KEY);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $rows = DB::select(<<<'SQL'
            SELECT name,
                   to_char(bulan AT TIME ZONE 'UTC', 'YYYY-MM') AS bulan,
                   pendapatan
            FROM v_revenue_monthly
            ORDER BY bulan DESC, name
            SQL);

        $months = [];
        foreach ($rows as $r) {
            $months[$r->bulan]['bulan'] = $r->bulan;
            $months[$r->bulan]['rows'][] = ['name' => $r->name, 'pendapatan' => (float) $r->pendapatan];
            $months[$r->bulan]['total'] = ($months[$r->bulan]['total'] ?? 0) + (float) $r->pendapatan;
        }

        return Inertia::render('admin/reports', [
            'months' => array_values($months),
            'grandTotal' => array_sum(array_column($months, 'total')),
            'refreshedAt' => $last === null ? null : date('c', (int) $last),
        ]);
    }

    public function refreshNow(): RedirectResponse
    {
        Cache::lock('reports:refresh', 300)->get(fn () => $this->refresh());

        return back();
    }

    private function refresh(): void
    {
        DB::statement('REFRESH MATERIALIZED VIEW CONCURRENTLY mv_revenue_monthly');
        Cache::forever(self::KEY, time());
    }
}
