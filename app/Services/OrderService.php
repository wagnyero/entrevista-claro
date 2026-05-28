<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function create(array $data): Order
    {
        return DB::transaction(function () use ($data) {

            $total = 0;

            foreach ($data['items'] as $item) {

                $product = Product::findOrFail(
                    $item['product_id']
                );

                if ($product->stock < $item['quantity']) {
                    throw new Exception(
                        "Estoque insuficiente {$product->name}"
                    );
                }

                $total += (
                    $product->price * $item['quantity']
                );
            }

            $order = Order::create([
                'user_id' => $data['user_id'],
                'total' => $total
            ]);

            foreach ($data['items'] as $item) {

                $product = Product::findOrFail(
                    $item['product_id']
                );

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ]);

                $product->decrement(
                    'stock',
                    $item['quantity']
                );
            }

            return $order->load([
                'user',
                'items.product'
            ]);
        });
    }
}