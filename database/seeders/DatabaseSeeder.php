<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // Category::factory(5)->create();

        // Product::factory(20)->create();

        // Order::factory(15)->create();

        // OrderItem::factory(30)->create();

    //      $this->call([
    //     CategorySeeder::class,
    //     ProductSeeder::class,
    //     OrderSeeder::class,
    //     OrderItemSeeder::class,
    // ]);
    User::factory(10)->create();

    Category::factory(5)->create();

    Product::factory(20)->create();

    Order::factory(15)->create();

    OrderItem::factory(30)->create();
    }
}
