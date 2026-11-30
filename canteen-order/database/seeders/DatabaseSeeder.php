<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Canteen Admin',
            'email'    => 'admin@canteen.test',
            'password' => Hash::make('Admin@123'),
        ]);

        $breakfast = Category::create(['name' => 'Breakfast']);
        $snacks    = Category::create(['name' => 'Snacks']);
        $drinks    = Category::create(['name' => 'Beverages']);

        MenuItem::create(['category_id' => $breakfast->id,
            'name' => 'Masala Dosa', 'price' => 50, 'stock_qty' => 30]);
        MenuItem::create(['category_id' => $snacks->id,
            'name' => 'Samosa', 'price' => 15, 'stock_qty' => 60]);
        MenuItem::create(['category_id' => $drinks->id,
            'name' => 'Cold Coffee', 'price' => 40, 'stock_qty' => 25]);
    }
}
