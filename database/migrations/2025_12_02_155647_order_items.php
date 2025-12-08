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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('food_item_id');
            $table->string('name');
            $table->unsignedBigInteger('quantity');
            $table->decimal('price', 12, 2);
            $table->decimal('total', 12, 2);
           
            $table->timestamps();
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('food_item_id')->references('id')->on('food_items')->onDelete('cascade');

        });
    }


    public function down( ): void
    {
        Schema::dropIfExists('order_items');
    }
};
