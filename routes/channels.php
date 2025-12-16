<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
Broadcast::channel('real-time', function ($user, $id) {
    return true;
});
Broadcast::channel('real-time.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
