<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Product;
use App\Models\ProductGallery;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@luxspace.test',
            'roles' => UserRole::ADMIN,
        ]);

        User::factory()->create([
            'name' => 'User',
            'email' => 'user@luxspace.test',
            'roles' => UserRole::USER,
        ]);

        User::factory(5)->create(['roles' => UserRole::USER]);

        $products = [
            ['name' => 'Cangkir Mauttie', 'price' => 89300],
            ['name' => 'Bankyu Minimay', 'price' => 67899],
            ['name' => 'Buku Sidu Edition', 'price' => 120699],
            ['name' => 'Saman Kakka', 'price' => 28000000],
            ['name' => 'Green Seat', 'price' => 12500000],
            ['name' => 'Pacific Chair', 'price' => 88800000],
            ['name' => 'Chair Thatty', 'price' => 12000000],
            ['name' => 'Watch Notes X', 'price' => 1973000],
            ['name' => 'Racking Plants', 'price' => 599400],
        ];

        Storage::disk('public')->makeDirectory('gallery');

        foreach ($products as $data) {
            $product = Product::factory()->create([
                'name' => $data['name'],
                'price' => $data['price'],
            ]);

            ProductGallery::create([
                'product_id' => $product->id,
                'url' => 'gallery/chair-'.fake()->numberBetween(1, 4).'.png',
                'is_featured' => true,
            ]);
        }
    }
}
