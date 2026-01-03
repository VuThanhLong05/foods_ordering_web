<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Review;
use App\Observers\OrderObserver;
use App\Observers\ReviewObserver;
use App\View\Composers\CartComposer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
        Paginator::useBootstrapFive();

        Order::observe(OrderObserver::class);
        Review::observe(ReviewObserver::class);
        View::composer([
            'layouts.client.header',
        ], CartComposer::class);

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject('Xác thực địa chỉ Email - FoodHub')
                ->greeting('Xin chào ' . $notifiable->name . '!')
                ->line('Vui lòng nhấn vào nút bên dưới để xác thực tài khoản của bạn.')
                ->action('Xác thực ngay', $url)
                ->line('Nếu bạn không tạo tài khoản, bạn có thể bỏ qua email này.')
                ->salutation('Trân trọng, Đội ngũ FoodHub');
        });
    }
}
