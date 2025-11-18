<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Task;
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
        Product::factory(50)->create();
        Task::factory(50)->create();
        Order::factory(50)->create();
    }
}
