<?php

namespace App\Providers;

use App\Models\Food;
use App\Models\User;
use App\Models\Order;
use App\Policies\FoodPolicy;
use App\Policies\UserPolicy;
use App\Policies\OrderPolicy;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    protected $policies = [
        User::class => UserPolicy::class,
        // Order::class => OrderPolicy::class,
        // Food::class => AdminPolicy::class,
    ];
    public function boot(): void
    {
        //
    }
}
