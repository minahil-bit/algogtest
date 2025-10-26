<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;
use App\Models\Product;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'product_id' => Product::factory(),
            'quantity' => fn() => $quantity = fake()->numberBetween(1, 5),
            'price' => function (array $attributes) {
                // fetch the product to access its price
                $product = Product::find($attributes['product_id']);
                $quantity = $attributes['quantity'] ?? 1;
                return $product ? $product->price * $quantity : fake()->randomFloat(2, 10, 100);
            },
        ];
    }
}
