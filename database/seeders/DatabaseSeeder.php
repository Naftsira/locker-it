<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('app.seed_password');
        abort_if(blank($password), 500, 'SEED_PASSWORD belum diisi di .env');

        $accounts = [
            ['name' => 'Admin LockerIt', 'email' => 'admin@lockerit.test', 'role' => 'admin'],
            ['name' => 'Customer Demo', 'email' => 'customer@lockerit.test', 'role' => 'customer'],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);
            $user->forceFill([
                'name' => $account['name'],
                'role' => $account['role'],
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
