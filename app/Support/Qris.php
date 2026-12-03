<?php

namespace App\Support;

class Qris
{
    /** Payload QRIS dinamis bernominal dari QRIS statis di konfigurasi. Tanpa konfigurasi: payload demo. */
    public static function make(string|int|float $amount): string
    {
        $static = config('qris.static_payload');

        if (blank($static)) {
            return self::demo($amount);
        }

        return self::dynamic((string) $static, $amount);
    }

    public static function dynamic(string $static, string|int|float $amount): string
    {
        $items = array_filter(
            self::parse(trim($static)),
            fn (array $t) => ! in_array($t[0], ['54', '63'], true)
        );

        $items = array_map(fn (array $t) => $t[0] === '01' ? ['01', '12'] : $t, $items);
        $items[] = ['54', self::nominal($amount)];

        usort($items, fn (array $a, array $b) => strcmp($a[0], $b[0]));

        $body = implode('', array_map(
            fn (array $t) => $t[0] . str_pad((string) strlen($t[1]), 2, '0', STR_PAD_LEFT) . $t[1],
            $items
        )) . '6304';

        return $body . self::crc16($body);
    }

    /** @return array<int, array{0: string, 1: string}> */
    private static function parse(string $payload): array
    {
        $items = [];
        $i = 0;
        $n = strlen($payload);

        while ($i < $n) {
            if ($i + 4 > $n || ! ctype_digit(substr($payload, $i, 4))) {
                throw new \InvalidArgumentException('QRIS_STATIC_PAYLOAD tidak valid.');
            }

            $len = (int) substr($payload, $i + 2, 2);
            $value = substr($payload, $i + 4, $len);

            if (strlen($value) !== $len) {
                throw new \InvalidArgumentException('QRIS_STATIC_PAYLOAD terpotong atau tidak valid.');
            }

            $items[] = [substr($payload, $i, 2), $value];
            $i += 4 + $len;
        }

        return $items;
    }

    private static function nominal(string|int|float $amount): string
    {
        $value = (float) $amount;

        return fmod($value, 1.0) == 0.0
            ? (string) (int) $value
            : number_format($value, 2, '.', '');
    }

    /** CRC16-CCITT (poly 0x1021, init 0xFFFF), huruf besar 4 digit. */
    private static function crc16(string $data): string
    {
        $crc = 0xFFFF;

        for ($i = 0, $n = strlen($data); $i < $n; $i++) {
            $crc ^= ord($data[$i]) << 8;
            for ($b = 0; $b < 8; $b++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }

    /** Payload demo, bukan QRIS valid. */
    private static function demo(string|int|float $amount): string
    {
        return 'DEMO-QRIS|AMOUNT=' . number_format((float) $amount, 2, '.', '')
            . '|NONCE=' . bin2hex(random_bytes(4));
    }
}
