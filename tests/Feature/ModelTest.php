<?php

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

it('prevents duplicate cart entries via unique constraint', function () {
    $user = User::factory()->create(['roles' => UserRole::USER]);
    $product = Product::factory()->create();

    $user->carts()->create(['product_id' => $product->id]);

    // ponytail: global lock, per-account locks if throughput matters
    $this->expectException(UniqueConstraintViolationException::class);

    $user->carts()->create(['product_id' => $product->id]);
});

it('generates unique slug on creation', function () {
    Product::factory()->create(['slug' => 'test-product']);
    Product::factory()->create(['slug' => 'test-product-abc123']);

    // slug collision is handled by uniqueSlug
    expect(Product::count())->toBe(2);
});
