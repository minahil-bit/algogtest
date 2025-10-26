<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::factory(10)->create();

        $products = Product::factory(30)->create();

        $users->each(function ($user) use ($products) {
            $orders = Order::factory(2)->create([
                'user_id' => $user->id,
            ]);

            $orders->each(function ($order) use ($products) {
                $total = 0;

                $items = $products->random(rand(2, 5));
                foreach ($items as $product) {
                    $quantity = rand(1, 5);
                    $linePrice = $product->price * $quantity;

                    OrderItem::factory()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $linePrice,
                    ]);

                    $total += $linePrice;
                }

                $order->update(['total_amount' => $total]);
            });
        });
    }
}
