<?php

use App\Http\Middleware\SweepExpired;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    $this->withoutMiddleware(SweepExpired::class);
    $this->withoutVite();
    $this->actingAs(User::factory()->make(['id' => 1, 'role' => 'admin']));
});

test('payment queue sends one page and indicates whether more payments exist', function (int $page, int $returned, bool $hasMore) {
    $rows = array_map(fn (int $id) => (object) [
        'id' => $id, 'booking_id' => $id, 'amount' => 12000, 'payment_reference' => null,
        'submitted_at' => '2026-01-01T00:00:00Z', 'customer' => 'Ari', 'email' => 'ari@example.org',
        'location' => 'Surabaya', 'locker_number' => '01', 'duration_hours' => 1,
    ], range(1, $returned));
    DB::shouldReceive('select')->once()->with(Mockery::type('string'), [26, ($page - 1) * 25])->andReturn($rows);

    $this->get(route('admin.payments.index', ['page' => $page]))
        ->assertOk()->assertInertia(fn (AssertableInertia $props) => $props
        ->has('payments', min(25, $returned))->where('page', $page)->where('hasMore', $hasMore));
})->with([[1, 26, true], [2, 1, false]]);

test('report remains readable while another request refreshes its materialized view', function () {
    Cache::lock('reports:refresh', 300)->get();
    DB::shouldReceive('statement')->never();
    DB::shouldReceive('select')->once()->andReturn([(object) [
        'bulan' => '2026-01', 'name' => 'Surabaya', 'pendapatan' => 12000,
    ]]);

    $this->get(route('admin.reports.index'))->assertOk()->assertInertia(
        fn (AssertableInertia $props) => $props->where('grandTotal', 12000)
    );
});
