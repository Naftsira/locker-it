<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Sweeper
{
    /**
     * Jalankan job kedaluwarsa dan selesai.
     * Mengembalikan id booking yang berubah (dipakai broadcast di R8b).
     *
     * @return array{expired: int[], completed: int[]}
     */
    public static function run(): array
    {
        $ids = fn (string $fn) => array_map(
            fn ($r) => (int) $r->id,
            DB::select("SELECT id FROM {$fn}() AS t(id)")
        );

        return [
            'expired' => $ids('expire_unpaid_bookings'),
            'completed' => $ids('complete_finished_rentals'),
        ];
    }

    /** Sama seperti run(), tapi paling sering sekali per $seconds detik. */
    public static function runThrottled(int $seconds = 20): void
    {
        if (! Cache::add('sweeper:lock', 1, $seconds)) {
            return;
        }

        try {
            self::run();
        } catch (\Throwable $e) {
            Cache::forget('sweeper:lock');
            report($e);
        }
    }
}
