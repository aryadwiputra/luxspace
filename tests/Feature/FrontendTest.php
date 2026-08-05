<?php

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('homepage shows products', function () {
    Product::factory(3)->create();

    $this->get(route('index'))
        ->assertOk()
        ->assertViewIs('pages.frontend.index')
        ->assertViewHas('products');
});

test('product details page works', function () {
    $product = Product::factory()->create();

    $this->get(route('details', $product->slug))
        ->assertOk()
        ->assertViewIs('pages.frontend.details')
        ->assertViewHas('product');
});

test('reorder qs works', function () {
    Product::factory(5)->create();

    $this->get(route('index', ['sort' => 'p']))
        ->assertOk()
        ->assertViewHas('products');
});

test('authenticated user can add to cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user)
        ->post(route('cart-add', $product->id))
        ->assertRedirect(route('cart'));

    expect($user->carts()->count())->toBe(1);
});

test('duplicate add to cart only creates one entry', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user)->post(route('cart-add', $product->id));
    $this->actingAs($user)->post(route('cart-add', $product->id));

    expect($user->carts()->where('product_id', $product->id)->count())->toBe(1);
});

test('user can delete from cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();
    $cart = $user->carts()->create(['product_id' => $product->id]);

    $this->actingAs($user)
        ->delete(route('cart-delete', $cart->id))
        ->assertRedirect(route('cart'));

    expect($user->carts()->count())->toBe(0);
});

test('checkout requires all fields', function () {
    $user = User::factory()->create();
    Product::factory()->create();

    $this->actingAs($user)
        ->post(route('checkout'), [])
        ->assertSessionHasErrors(['name', 'email', 'address', 'phone', 'courier', 'payment']);
});

test('guest cannot access cart', function () {
    $this->get(route('cart'))->assertRedirect(route('login'));
});

test('non-admin cannot access admin product index', function () {
    $user = User::factory()->create(['roles' => UserRole::USER]);

    $this->actingAs($user)
        ->get(route('dashboard.product.index'))
        ->assertRedirect('/');
});

test('admin can access admin product index', function () {
    $admin = User::factory()->create(['roles' => UserRole::ADMIN]);

    $this->actingAs($admin)
        ->get(route('dashboard.product.index'))
        ->assertOk();
});

test('admin can create product', function () {
    $admin = User::factory()->create(['roles' => UserRole::ADMIN]);

    $this->actingAs($admin)
        ->post(route('dashboard.product.store'), [
            'name' => 'Test Product',
            'description' => 'Description',
            'price' => 50000,
        ])
        ->assertRedirect(route('dashboard.product.index'));

    $this->assertDatabaseHas('products', ['name' => 'Test Product']);
});

test('admin can update product', function () {
    $admin = User::factory()->create(['roles' => UserRole::ADMIN]);
    $product = Product::factory()->create();

    $this->actingAs($admin)
        ->put(route('dashboard.product.update', $product), [
            'name' => 'Updated Product',
            'description' => 'Updated desc',
            'price' => 99999,
        ])
        ->assertRedirect(route('dashboard.product.index'));

    expect($product->fresh()->name)->toBe('Updated Product');
});

test('admin can delete product', function () {
    $admin = User::factory()->create(['roles' => UserRole::ADMIN]);
    $product = Product::factory()->create();

    $this->actingAs($admin)
        ->delete(route('dashboard.product.destroy', $product))
        ->assertRedirect(route('dashboard.product.index'));

    expect(Product::withTrashed()->find($product->id)->trashed())->toBeTrue();
});

test('admin can view user list', function () {
    $admin = User::factory()->create(['roles' => UserRole::ADMIN]);

    $this->actingAs($admin)
        ->get(route('dashboard.user.index'))
        ->assertOk();
});

test('admin can update user', function () {
    $admin = User::factory()->create(['roles' => UserRole::ADMIN]);
    $user = User::factory()->create(['roles' => UserRole::USER]);

    $this->actingAs($admin)
        ->put(route('dashboard.user.update', $user), [
            'name' => 'Updated User',
            'email' => $user->email,
            'roles' => 'USER',
        ])
        ->assertRedirect(route('dashboard.user.index'));

    expect($user->fresh()->name)->toBe('Updated User');
});
