<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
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
        User::query()->firstOrCreate(
            ['username' => 'admin'],
            [
                'full_name' => 'LeanTech Administrator',
                'email' => 'admin@leantech.test',
                'password' => env('ADMIN_PASSWORD', 'password'),
            ],
        );

        foreach ([
            ['name' => 'LT75 Mechanical Keyboard', 'price' => 6499.00, 'stock_quantity' => 12],
            ['name' => 'Aurora Linear Switch Set', 'price' => 1299.00, 'stock_quantity' => 35],
            ['name' => 'Lavender PBT Keycaps', 'price' => 2199.00, 'stock_quantity' => 18],
        ] as $product) {
            Product::query()->firstOrCreate(['name' => $product['name']], $product);
        }

        Customer::query()->firstOrCreate(
            ['email' => 'customer@example.test'],
            ['full_name' => 'Walk-in Demo Customer', 'phone' => '09171234567'],
        );
    }
}
