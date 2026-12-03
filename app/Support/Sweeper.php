<?php

namespace App\Support;

use App\Events\BookingCompleted;
use App\Events\BookingExpired;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Sweeper
{
    /**
     * Jalankan job kedaluwarsa dan selesai, lalu kabarkan yang berubah.
     *
     * @return array{expired: int[], completed: int[]}
     */
    public static function run(): array
    {
        $ids = fn (string $fn) => array_map(
            fn ($r) => (int) $r->id,
            DB::select("SELECT id FROM {$fn}() AS t(id)")
        );

        $expired = $ids('expire_unpaid_bookings');
        $completed = $ids('complete_finished_rentals');

        Realtime::booking($expired, BookingExpired::class);
        Realtime::booking($completed, BookingCompleted::class);

        return ['expired' => $expired, 'completed' => $completed];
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
