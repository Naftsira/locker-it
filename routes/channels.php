<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});
Broadcast::channel('admin', fn (User $user) => $user->role === 'admin');

Broadcast::channel('user.{id}', fn (User $user, $id) => (int) $user->id === (int) $id);
