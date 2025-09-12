<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();

        if ($users->count() === 0 || $products->count() === 0) {
            $this->command->warn('Please seed Users and Products first.');
            return;
        }

        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();

            $order = Order::create([
                'user_id'       => $user->id,
                'order_number'  => strtoupper(Str::random(10)),
                'total_amount'  => 0,
                'status'        => collect(['pending','processing','completed','cancelled'])->random(),
                'payment_method'=> collect(['credit_card','paypal','cash_on_delivery','bank_transfer'])->random(),
                'ordered_at'    => now()->subDays(rand(0, 30)),
            ]);

            $total = 0;
            $itemsCount = rand(1, 4);
            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $qty = rand(1, 5);
                $price = $product->price ?? rand(10, 200);
                $subtotal = $qty * $price;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => $qty,
                    'price'      => $price,
                    'subtotal'   => $subtotal,
                ]);

                $total += $subtotal;
            }

            // Update total amount
            $order->update(['total_amount' => $total]);
        }
    }
}
