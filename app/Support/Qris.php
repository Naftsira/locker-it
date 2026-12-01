<?php

namespace App\Support;

class Qris
{
    /**
     * SEMENTARA: payload demo, bukan QRIS valid.
     * Ganti isi method ini dengan port dari qris-dynamic.js.
     */
    public static function make(string|int|float $amount): string
    {
        return 'DEMO-QRIS|AMOUNT=' . number_format((float) $amount, 2, '.', '')
            . '|NONCE=' . bin2hex(random_bytes(4));
    }
}
