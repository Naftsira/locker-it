<?php

namespace App\Support;

use App\Events\LockerCommandReceived;
use App\Events\LockerStatusChanged;
use Illuminate\Support\Facades\DB;

class Realtime
{
    /**
     * Kirim event setelah data di database sudah final.
     * Kalau Reverb mati, request pengguna tetap berhasil; kegagalan hanya dicatat.
     */
    public static function emit(object $event): void
    {
        try {
            event($event);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Booking berubah: kabari pemiliknya, admin, dan semua pemirsa loker terkait.
     *
     * @param  int[]  $bookingIds
     */
    public static function booking(array $bookingIds, string $eventClass): void
    {
        if ($bookingIds === []) {
            return;
        }

        try {
            $rows = DB::select(
                'SELECT b.id, b.user_id, b.locker_id, k.location_id
                 FROM bookings b JOIN lockers k ON k.id = b.locker_id
                 WHERE b.id = ANY(?::bigint[])',
                [self::pgArray($bookingIds)]
            );

            foreach ($rows as $r) {
                self::emit(new $eventClass((int) $r->id, (int) $r->user_id));
                self::emit(new LockerStatusChanged((int) $r->location_id, (int) $r->locker_id));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Status loker berubah tanpa booking (reservasi baru, maintenance).
     *
     * @param  int[]  $lockerIds
     */
    public static function lockers(array $lockerIds): void
    {
        if ($lockerIds === []) {
            return;
        }

        try {
            $rows = DB::select(
                'SELECT id, location_id FROM lockers WHERE id = ANY(?::bigint[])',
                [self::pgArray($lockerIds)]
            );

            foreach ($rows as $r) {
                self::emit(new LockerStatusChanged((int) $r->location_id, (int) $r->id));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Perintah OPEN/CLOSE diterima database. */
    public static function command(int $bookingId, int $userId, string $command, string $door): void
    {
        try {
            $row = DB::selectOne(
                'SELECT locker_id FROM bookings WHERE id = ? AND user_id = ?',
                [$bookingId, $userId]
            );

            if ($row) {
                self::emit(new LockerCommandReceived((int) $row->locker_id, $userId, $command, $door));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * @param  int[]  $ids
     */
    private static function pgArray(array $ids): string
    {
        return '{'.implode(',', array_map('intval', $ids)).'}';
    }
}
