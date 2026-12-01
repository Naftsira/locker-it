<?php

namespace App\Support;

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
}
