<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('payment_method');
            $table->dropColumn('payment_status');
        });

        Schema::table('payments', function (Blueprint $table) {

            $table->enum('method', [
                'cash',
                'momo',
                'vnpay'
            ])->change();

            $table->enum('status', [
                'pending',
                'success',
                'failed',
                'refunded'
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        //
    }
};
