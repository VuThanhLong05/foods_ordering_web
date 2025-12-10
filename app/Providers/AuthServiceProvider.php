<?php

namespace App\Providers;

use App\Models\Food;
use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Support\ServiceProvider;
use App\Policies\FoodPolicy;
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
        // Food::class => AdminPolicy::class,
    ];
    public function boot(): void
    {
        //
    }
}
