<?php

namespace App\Http\Controllers;

use App\Support\Pg;
use App\Support\Realtime;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LockerCommandController extends Controller
{
    public function __invoke(Request $request, int $id): RedirectResponse
    {
        $d = $request->validate(['command' => ['required', Rule::in(['OPEN', 'CLOSE'])]]);

        $row = Pg::run(fn () => DB::selectOne(
            'SELECT send_locker_command(?, ?, ?) AS door',
            [$id, $request->user()->id, $d['command']]
        ));

        Realtime::command($id, $request->user()->id, $d['command'], (string) $row->door);

        return back();
    }
}
