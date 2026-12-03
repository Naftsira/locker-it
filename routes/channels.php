<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;
use Illuminate\Support\Facades\DB;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});
Broadcast::channel('admin', fn (User $user) => $user->role === 'admin');

Broadcast::channel('user.{id}', fn (User $user, $id) => (int) $user->id === (int) $id);
// Ketersediaan loker bersifat umum, tetapi tetap hanya untuk pengguna yang login.
Broadcast::channel('location.{id}', fn (User $user, $id) => true);

// Admin, atau pemilik sewa aktif pada loker itu.
Broadcast::channel('locker.{id}', function (User $user, $id) {
    if ($user->role === 'admin') {
        return true;
    }

    return DB::table('bookings')
        ->where('locker_id', (int) $id)
        ->where('user_id', $user->id)
        ->where('status', 'ACTIVE')
        ->exists();
});
