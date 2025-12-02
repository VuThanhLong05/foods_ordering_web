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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();

            // 1. Thông tin Quản trị & Nhận diện
            $table->string('name', 100); // Tên khuyến mãi (để hiển thị)
            $table->string('code', 50)->unique();
            $table->text('description')->nullable(); // Mô tả chi tiết cho Admin

            // 2. Logic Tính toán
            $table->enum('type', ['percent', 'fixed']); //Kiểu giảm giá
            $table->decimal('value', 12, 2);
            $table->decimal('max_discount_amount', 12, 2)->nullable(); // Số tiền giảm tối đa (QUAN TRỌNG)

            // 3. Điều kiện áp dụng
            $table->decimal('min_order_amount', 12, 2)->default(0);

            // 4. Giới hạn sử dụng
            $table->integer('usage_limit')->nullable(); // Tổng giới hạn sử dụng
            $table->integer('usage_limit_per_user')->nullable(); // Giới hạn số lần/người dùng
            $table->integer('used_count')->default(0); //Số lượng đã sử dụng

            // 5. Thời gian & Trạng thái
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable()->index(); // Thêm index
            $table->boolean('active')->default(true)->index(); // Thêm index

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
