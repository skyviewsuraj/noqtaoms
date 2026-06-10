<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create permissions
        $permissions = ['order.view','order.create','order.edit','order.delete'];
        foreach ($permissions as $p) {
            Permission::create(['name' => $p, 'guard_name' => 'web']);
        }
        $role = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        $role->syncPermissions($permissions);

        $this->admin = User::factory()->create(['status' => 'active']);
        $this->admin->assignRole('Admin');
    }

    public function test_order_index_is_accessible(): void
    {
        $this->actingAs($this->admin)
             ->get(route('admin.orders.index'))
             ->assertStatus(200);
    }

    public function test_order_can_be_created(): void
    {
        $driver  = Driver::factory()->create();
        $product = Product::factory()->create(['price' => 100]);

        $this->actingAs($this->admin)->post(route('admin.orders.store'), [
            'order_date'      => today()->format('Y-m-d'),
            'customer_name'   => 'Test Customer',
            'customer_mobile' => '9876543210',
            'driver_id'       => $driver->id,
            'products'        => [
                ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 100],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', ['customer_name' => 'Test Customer']);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 2]);
    }

    public function test_order_number_is_auto_generated(): void
    {
        $number = Order::generateOrderNumber();
        $this->assertStringStartsWith('ORD-', $number);
    }

    public function test_grand_total_is_calculated_correctly(): void
    {
        $driver   = Driver::factory()->create();
        $product1 = Product::factory()->create(['price' => 50]);
        $product2 = Product::factory()->create(['price' => 100]);

        $this->actingAs($this->admin)->post(route('admin.orders.store'), [
            'order_date'      => today()->format('Y-m-d'),
            'customer_name'   => 'Calc Test',
            'customer_mobile' => '9999999999',
            'driver_id'       => $driver->id,
            'products'        => [
                ['product_id' => $product1->id, 'quantity' => 2, 'unit_price' => 50],
                ['product_id' => $product2->id, 'quantity' => 1, 'unit_price' => 100],
            ],
        ]);

        $order = Order::where('customer_name', 'Calc Test')->first();
        $this->assertEquals(200.00, $order->grand_total);
    }
}
