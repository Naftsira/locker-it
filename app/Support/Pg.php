<?php

namespace App\Support;

use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class Pg
{
    /**
     * Jalankan panggilan database dan petakan kode LK* ke respons HTTP.
     * LK403 -> 403, LK404 -> 404, LK409/LK422 -> error validasi pada field "db".
     */
    public static function run(Closure $fn): mixed
    {
        try {
            return $fn();
        } catch (QueryException $e) {
            $state = $e->errorInfo[0] ?? null;
            $raw = $e->errorInfo[2] ?? $e->getMessage();
            $message = preg_replace('/^ERROR:\s*/', '', strtok($raw, "\n") ?: $raw);

            return match ($state) {
                'LK403' => abort(403, $message),
                'LK404' => abort(404, $message),
                'LK409', 'LK422' => throw ValidationException::withMessages(['db' => $message]),
                default => throw $e,
            };
        }
    }
}
