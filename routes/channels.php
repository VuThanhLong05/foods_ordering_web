<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('orders.user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

// Broadcast::channel('orders.guest.{customerId}', function ($user = null, $customerId) {
//     // guest không có auth → cho phép
//     return true;
// });

Broadcast::channel('admin.orders', function ($user) {
    return $user && $user->role === 'admin' || $user->role === 'owner';
});
