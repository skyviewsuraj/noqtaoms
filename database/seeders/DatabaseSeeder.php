<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'product.view', 'product.create', 'product.edit', 'product.delete',
            'driver.view', 'driver.create', 'driver.edit', 'driver.delete',
            'order.view', 'order.create', 'order.edit', 'order.delete',
            'report.view', 'report.export',
            'settings.view', 'settings.update',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::whereNotIn('name', ['settings.update'])->get());

        $manager = Role::firstOrCreate(['name' => 'Manager', 'guard_name' => 'web']);
        $manager->syncPermissions([
            'user.view', 'product.view', 'product.create', 'product.edit',
            'driver.view', 'driver.create', 'driver.edit',
            'order.view', 'order.create', 'order.edit',
            'report.view', 'report.export',
        ]);

        $operator = Role::firstOrCreate(['name' => 'Operator', 'guard_name' => 'web']);
        $operator->syncPermissions([
            'product.view', 'driver.view',
            'order.view', 'order.create',
        ]);

        // Create users
        $users = [
            ['name' => 'Super Admin',  'email' => 'admin@admin.com',    'role' => 'Super Admin'],
            ['name' => 'Admin User',   'email' => 'admin2@admin.com',   'role' => 'Admin'],
            ['name' => 'Manager User', 'email' => 'manager@admin.com',  'role' => 'Manager'],
            ['name' => 'Operator',     'email' => 'operator@admin.com', 'role' => 'Operator'],
        ];

        foreach ($users as $i => $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                ['name' => $u['name'], 'password' => Hash::make('password'), 'status' => 'active', 'mobile' => '98765432' . str_pad($i, 2, '0', STR_PAD_LEFT)]
            );
            $user->syncRoles([$u['role']]);
        }

        // Categories
        $categories = ['Beverages', 'Food', 'Snacks', 'Dairy', 'Bakery'];
        foreach ($categories as $cat) {
            ProductCategory::firstOrCreate(['name' => $cat], ['slug' => \Str::slug($cat), 'status' => 'active']);
        }

        // Products
        $catIds = ProductCategory::pluck('id', 'name');
        $products = [
            ['Masala Chai',    'PRD-001', $catIds['Beverages'], 25.00],
            ['Cold Coffee',    'PRD-002', $catIds['Beverages'], 60.00],
            ['Veg Sandwich',   'PRD-003', $catIds['Food'],      80.00],
            ['Paneer Roll',    'PRD-004', $catIds['Food'],      90.00],
            ['Samosa',         'PRD-005', $catIds['Snacks'],    20.00],
            ['Butter Milk',    'PRD-006', $catIds['Dairy'],     30.00],
            ['Croissant',      'PRD-007', $catIds['Bakery'],    50.00],
            ['Chicken Burger', 'PRD-008', $catIds['Food'],      120.00],
        ];

        foreach ($products as [$name, $code, $catId, $price]) {
            Product::firstOrCreate(
                ['code' => $code],
                ['name' => $name, 'category_id' => $catId, 'price' => $price, 'status' => 'active', 'created_by' => 1]
            );
        }

        // Drivers
        $drivers = [
            ['Raju Kumar',   '9876543210', 'male',   'raju@example.com'],
            ['Suresh Singh', '9876543211', 'male',   'suresh@example.com'],
            ['Priya Sharma', '9876543212', 'female', 'priya@example.com'],
            ['Mohan Das',    '9876543213', 'male',   'mohan@example.com'],
        ];

        foreach ($drivers as [$name, $mobile, $gender, $email]) {
            Driver::firstOrCreate(['mobile' => $mobile], [
                'name' => $name, 'gender' => $gender, 'email' => $email,
                'status' => 'active', 'created_by' => 1,
            ]);
        }

        // Default settings
        $defaultSettings = [
            ['website_name',    'OMS - Order Management System', 'general'],
            ['contact_email',   'info@oms.com',                  'general'],
            ['contact_mobile',  '+91 98765 43210',               'general'],
            ['contact_address', '123, Main Street, City, India', 'general'],
            ['primary_color',   '#4e73df',                       'theme'],
            ['secondary_color', '#1cc88a',                       'theme'],
            ['sidebar_color',   '#2c3e6b',                       'theme'],
            ['navbar_color',    '#ffffff',                       'theme'],
        ];

        foreach ($defaultSettings as [$key, $value, $group]) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }

        // Sample orders
        $driverIds  = Driver::pluck('id')->toArray();
        $productIds = Product::pluck('id', 'name')->toArray();
        $customers  = ['Amit Patel', 'Neha Gupta', 'Raj Verma', 'Sunita Joshi', 'Vikram Mehta'];

        for ($i = 1; $i <= 20; $i++) {
            $order = Order::create([
                'order_number'    => 'ORD-' . date('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'order_date'      => now()->subDays(rand(0, 30)),
                'customer_name'   => $customers[array_rand($customers)],
                'customer_mobile' => '9' . rand(100000000, 999999999),
                'driver_id'       => $driverIds[array_rand($driverIds)],
                'status'          => ['pending', 'confirmed', 'delivered'][rand(0, 2)],
                'created_by'      => 1,
                'updated_by'      => 1,
            ]);

            $total = 0;
            $selectedProducts = Product::inRandomOrder()->limit(rand(1, 3))->get();
            foreach ($selectedProducts as $product) {
                $qty   = rand(1, 3);
                $price = $product->price;
                $lineTotal = $qty * $price;
                $total += $lineTotal;
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $price,
                    'quantity'     => $qty,
                    'total'        => $lineTotal,
                ]);
            }

            $order->update(['subtotal' => $total, 'grand_total' => $total]);
        }
    }
}
