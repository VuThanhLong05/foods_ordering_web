<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('promotion_id')->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('total', 10, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->enum('payment_method',['cash','momo','vnpay']);
            $table->enum('status',['pending','confirmed','finished','canceled'])->default('pending');
            $table->string('note')->nullable();
            $table->timestamp('pickup_time')->nullable();
            $table->timestamp('placed_at')->useCurrent();
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('promotion_id')->references('id')->on('promotions')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
