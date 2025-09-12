<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:11:11
 * Description: CartRepository.php
 */

namespace App\Repositories;

use App\Models\Cart;
use App\Models\Product;

use App\Repositories\Interfaces\CartRepositoryInterface;

class CartRepository implements CartRepositoryInterface
{
    /**
     * @param int $userId
     *
     * @return Cart|null
     */
    public function getUserCart(int $userId): ?Cart
    {
        return Cart::with('items.product')->where('user_id', $userId)->first();
    }

    /**
     * @param int $userId
     * @param int $productId
     * @param int $quantity
     *
     * @return Cart
     */
    public function add(int $userId, int $productId, int $quantity = 1): Cart
    {
        $cart = Cart::firstOrCreate(['user_id' => $userId], ['total_amount' => 0]);
        $product = Product::findOrFail($productId);

        $item = $cart->items()->where('product_id', $productId)->first();
        if ($item) {
            $item->increment('quantity', $quantity);
            $item->update(['subtotal' => $item->quantity * $item->price]);
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity'   => $quantity,
                'price'      => $product->price,
                'subtotal'   => $quantity * $product->price,
            ]);
        }

        $cart->update(['total_amount' => $cart->items()->sum('subtotal')]);

        return $cart->load('items.product');
    }

    /**
     * @param int $userId
     * @param int $productId
     * @param int $quantity
     *
     * @return void
     */
    public function updateQuantity(int $userId, int $productId, int $quantity): void
    {
        $cart = $this->getUserCart($userId);
        if ($cart) {
            $item = $cart->items()->where('product_id', $productId)->first();
            if ($item) {
                $item->update([
                    'quantity' => $quantity,
                    'subtotal' => $quantity * $item->price
                ]);
                $cart->update(['total_amount' => $cart->items()->sum('subtotal')]);
            }
        }
    }

    /**
     * @param int $userId
     * @param int $productId
     *
     * @return void
     */
    public function removeItem(int $userId, int $productId): void
    {
        $cart = $this->getUserCart($userId);
        if ($cart) {
            $cart->items()->where('product_id', $productId)->delete();
            $cart->update(['total_amount' => $cart->items()->sum('subtotal')]);
        }
    }

    /**
     * @param int $userId
     *
     * @return bool
     */
    public function clear(int $userId): bool
    {
        $cart = $this->getUserCart($userId);
        if ($cart) {
            $cart->items()->delete();
            $cart->update(['total_amount' => 0]);
            return true;
        }
        return false;
    }
}
