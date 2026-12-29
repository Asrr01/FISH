<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

// Live ticket feed for the admin panel. Only signed-in staff may listen.
Broadcast::channel('tickets', function ($user) {
    return $user !== null;
});

// No listener is authorised for individual ticket channels; customers use polling.
Broadcast::channel('ticket.{code}', function ($user, $code) {
    return false;
});
