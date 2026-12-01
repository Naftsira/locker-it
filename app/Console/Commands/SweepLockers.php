<?php

namespace App\Console\Commands;

use App\Support\Sweeper;
use Illuminate\Console\Command;

class SweepLockers extends Command
{
    protected $signature = 'lockers:sweep';

    protected $description = 'Batalkan booking yang lewat batas bayar dan selesaikan sewa yang habis.';

    public function handle(): int
    {
        $r = Sweeper::run();

        $this->info('Dibatalkan: ' . count($r['expired']) . ', selesai: ' . count($r['completed']));

        return self::SUCCESS;
    }
}
