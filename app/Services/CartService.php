<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:28:26
 * Description: CartService.php
 */

namespace App\Services;

use App\Repositories\Interfaces\CartRepositoryInterface;

use Illuminate\Support\Facades\Auth;

class CartService
{
    protected $cartRepo;

    public function __construct(CartRepositoryInterface $cartRepo)
    {
        $this->cartRepo = $cartRepo;
    }

    /**
     * @return array
     */
    public function getCart(): array
    {
        $cart = $this->cartRepo->getUserCart(Auth::id());
        $cartArray = [];
        $total = 0;

        if ($cart) {
            foreach ($cart->items as $item) {
                $cartArray[$item->product_id] = [
                    'name'     => $item->product->title,
                    'price'    => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                    'image'    => $item->product->image ?? null,
                ];
                $total += $item->subtotal;
            }
        }

        return [
            'cart'  => $cartArray,
            'total' => $total,
        ];
    }

    /**
     * @param int $productId
     * @param int $quantity
     *
     * @return [type]
     */
    public function addToCart(int $productId, int $quantity = 1)
    {
        return $this->cartRepo->add(Auth::id(), $productId, $quantity);
    }

    /**
     * @param int $productId
     * @param int $quantity
     *
     * @return [type]
     */
    public function updateQuantity(int $productId, int $quantity)
    {
        $this->cartRepo->updateQuantity(Auth::id(), $productId, $quantity);
    }

    /**
     * @param int $productId
     *
     * @return [type]
     */
    public function removeItem(int $productId)
    {
        $this->cartRepo->removeItem(Auth::id(), $productId);
    }

    /**
     * @return bool
     */
    public function clearCart(): bool
    {
        return $this->cartRepo->clear(Auth::id());
    }
}
