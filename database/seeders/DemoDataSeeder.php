<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $admin = User::firstOrCreate(['email' => 'admin@telefonica.com'], [
            'name' => 'Admin User', 'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $manager = User::firstOrCreate(['email' => 'manager@telefonica.com'], [
            'name' => 'Store Manager', 'password' => Hash::make('password'),
        ]);
        $manager->assignRole('manager');

        $cashier = User::firstOrCreate(['email' => 'cashier@telefonica.com'], [
            'name' => 'Cashier One', 'password' => Hash::make('password'),
        ]);
        $cashier->assignRole('cashier');

        // Categories
        $phones = Category::firstOrCreate(['slug' => 'mobile-phones'], [
            'name' => 'Mobile Phones', 'parent_id' => null,
        ]);
        $accessories = Category::firstOrCreate(['slug' => 'accessories'], [
            'name' => 'Accessories', 'parent_id' => null,
        ]);
        $airtime = Category::firstOrCreate(['slug' => 'airtime'], [
            'name' => 'Airtime', 'parent_id' => null,
        ]);
        Category::firstOrCreate(['slug' => 'samsung'], ['name' => 'Samsung', 'parent_id' => $phones->id]);
        Category::firstOrCreate(['slug' => 'iphone'],  ['name' => 'iPhone',  'parent_id' => $phones->id]);
        Category::firstOrCreate(['slug' => 'cases'],   ['name' => 'Cases',   'parent_id' => $accessories->id]);
        Category::firstOrCreate(['slug' => 'chargers'],['name' => 'Chargers','parent_id' => $accessories->id]);

        // Suppliers
        Supplier::firstOrCreate(['name' => 'TechSupply Ltd'], [
            'contact_person' => 'John Doe', 'email' => 'john@techsupply.com', 'phone' => '+254700000001',
        ]);
        Supplier::firstOrCreate(['name' => 'Mobile World'], [
            'contact_person' => 'Jane Smith', 'email' => 'jane@mobileworld.com', 'phone' => '+254700000002',
        ]);

        // Products
        Product::firstOrCreate(['sku' => 'SAM-A55'], [
            'category_id' => $phones->id, 'name' => 'Samsung Galaxy A55', 'slug' => 'samsung-galaxy-a55',
            'brand' => 'Samsung', 'cost_price' => 28000, 'selling_price' => 35000,
            'quantity' => 15, 'type' => 'physical', 'has_imei' => true,
        ]);
        Product::firstOrCreate(['sku' => 'AIR-SAFE'], [
            'category_id' => $airtime->id, 'name' => 'Safaricom Airtime', 'slug' => 'safaricom-airtime',
            'brand' => 'Safaricom', 'cost_price' => 0, 'selling_price' => 0,
            'quantity' => 0, 'type' => 'digital',
        ]);
        Product::firstOrCreate(['sku' => 'ACC-CASE-001'], [
            'category_id' => $accessories->id, 'name' => 'Universal Phone Case', 'slug' => 'universal-phone-case',
            'brand' => 'Generic', 'cost_price' => 150, 'selling_price' => 350,
            'quantity' => 50, 'type' => 'physical',
        ]);
    }
}

