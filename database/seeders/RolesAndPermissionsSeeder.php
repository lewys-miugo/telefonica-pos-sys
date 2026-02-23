<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Categories
            'view categories', 'create category', 'edit category', 'delete category',
            // Products
            'view products', 'create product', 'edit product', 'delete product',
            // Inventory
            'view inventory', 'manage stock', 'view suppliers', 'manage suppliers',
            'view purchase orders', 'manage purchase orders',
            // Sales
            'view sales', 'create sale', 'refund sale', 'view own sales',
            // Reports
            'view reports',
            // Users
            'view users', 'manage users',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions([
            'view categories', 'create category', 'edit category',
            'view products', 'create product', 'edit product',
            'view inventory', 'manage stock', 'view suppliers', 'manage suppliers',
            'view purchase orders', 'manage purchase orders',
            'view sales', 'create sale', 'refund sale',
            'view reports',
        ]);

        $cashier = Role::firstOrCreate(['name' => 'cashier']);
        $cashier->syncPermissions([
            'view products', 'view categories',
            'view sales', 'create sale', 'view own sales',
        ]);

        $inventoryClerk = Role::firstOrCreate(['name' => 'inventory_clerk']);
        $inventoryClerk->syncPermissions([
            'view products', 'view categories',
            'view inventory', 'manage stock',
            'view suppliers', 'view purchase orders', 'manage purchase orders',
        ]);
    }
}

