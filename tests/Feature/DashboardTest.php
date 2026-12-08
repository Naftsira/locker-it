<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    DB::shouldReceive('selectOne')->once()->with(Mockery::type('string'), [$user->id])->andReturn(null);
    DB::shouldReceive('select')->once()->with(Mockery::type('string'), [$user->id])->andReturn([]);

    $response = $this->get(route('dashboard'));
    $response->assertOk()->assertInertia(fn (AssertableInertia $page) => $page
        ->component('dashboard')
        ->where('userId', $user->id)
        ->where('current', null)
        ->has('history', 0));
});
