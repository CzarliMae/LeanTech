<?php

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('management pages require authentication', function () {
    $this->get('/dashboard')->assertRedirect('/login');
    $this->get('/products')->assertRedirect('/login');
    $this->get('/sales')->assertRedirect('/login');
});

test('staff can sign in with a username and password', function () {
    $user = User::factory()->create(['username' => 'cashier', 'password' => 'secret123']);

    $this->post('/login', ['username' => 'cashier', 'password' => 'secret123'])
        ->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

test('authenticated management pages render successfully', function () {
    $staff = User::factory()->create();
    Product::create(['name' => 'Display Keyboard', 'price' => 3200, 'stock_quantity' => 4]);
    Customer::create(['full_name' => 'Display Customer', 'email' => 'display@test.local']);

    $this->actingAs($staff);

    foreach (['/dashboard', '/products', '/products/create', '/customers', '/customers/create', '/staff', '/staff/create', '/sales', '/sales/create'] as $uri) {
        $this->get($uri)->assertOk();
    }
});

test('recording a sale calculates the total and decreases stock', function () {
    $staff = User::factory()->create();
    $product = Product::create(['name' => 'Test Keyboard', 'price' => 2500, 'stock_quantity' => 10]);
    $customer = Customer::create(['full_name' => 'Test Customer', 'email' => 'customer@test.local']);

    $this->actingAs($staff)->post('/sales', [
        'product_id' => $product->id,
        'customer_id' => $customer->id,
        'quantity' => 3,
    ])->assertRedirect('/sales');

    expect($product->fresh()->stock_quantity)->toBe(7);
    $this->assertDatabaseHas('sales', [
        'product_id' => $product->id,
        'customer_id' => $customer->id,
        'sold_by' => $staff->id,
        'quantity' => 3,
        'unit_price' => 2500,
        'total_price' => 7500,
    ]);
});

test('a sale cannot exceed available stock', function () {
    $staff = User::factory()->create();
    $product = Product::create(['name' => 'Limited Keycaps', 'price' => 900, 'stock_quantity' => 2]);

    $this->actingAs($staff)->from('/sales/create')->post('/sales', [
        'product_id' => $product->id,
        'quantity' => 3,
    ])->assertRedirect('/sales/create')->assertSessionHasErrors('quantity');

    expect($product->fresh()->stock_quantity)->toBe(2);
    expect(Sale::count())->toBe(0);
});
