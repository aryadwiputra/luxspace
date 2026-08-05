<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_id' => 'LX-'.now()->timestamp.fake()->unique()->randomNumber(4),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'courier' => fake()->randomElement(['fedex', 'dhl']),
            'payment_method' => fake()->randomElement(['midtrans', 'mastercard']),
            'payment_url' => null,
            'total_price' => fake()->numberBetween(100000, 10000000),
            'status' => fake()->randomElement(['PENDING', 'SUCCESS', 'SHIPPING', 'SHIPPED']),
        ];
    }
}
