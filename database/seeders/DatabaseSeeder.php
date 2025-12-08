<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Customer;
use App\Models\FoodItem;
use App\Models\OrderItem;
use App\Models\Promotion;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        
       
        $this->call([
            PromotionSeeder::class,
            OrderItemSeeder::class, 
            PaymentSeeder::class,
            CustomerSeeder::class, 
            FoodItemSeeder::class,
            CategorySeeder::class,
             OrderSeeder::class,
        ]);
    }
}
