<?php

use Illuminate\Support\Facades\Broadcast;

// Order Channels

Broadcast::channel('orders.user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('admin.orders', function ($user) {
    return $user && in_array($user->role ?? '', ['admin', 'owner']);
});

// Chat Channels-----

// Customer đã login → private
Broadcast::channel('chat.user.{userId}', function ($user, $userId) {
    return $user && (int) $user->id === (int) $userId;
});

// Admin global chat
Broadcast::channel('admin.chat', function ($user) {
    return $user && in_array($user->role ?? '', ['admin', 'owner']);
});
