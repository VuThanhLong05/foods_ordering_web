<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('cancel:orders-online-pay-expired')->everyMinute();
// Schedule::command('confirm:orders-with-online-payment_method')->everyMinute();
Schedule::command('app:delete-order-after-days')->everyMinute();
Schedule::command('app:force-delete-order-after-days')->everyMinute();
