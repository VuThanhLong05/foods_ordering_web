<?php

namespace Database\Seeders;

use App\Models\FoodItem;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Customer;
use App\Models\OrderItem;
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
            // PaymentSeeder::class,
            FoodItemSeeder::class,
            CustomerSeeder::class, 
            OrderItemSeeder::class, 
            
            CategorySeeder::class,
            OrderSeeder::class,
        ]);
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Promotion::factory()->count(20)->create();
        FoodItem::factory()->count(20)->create();
    }
}
