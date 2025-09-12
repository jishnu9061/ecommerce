<?php

namespace App\Traits;

trait CartCalculations
{
    /**
     * @param array $cart
     * 
     * @return float
     */
    public function cartTotal(array $cart): float
    {
        return collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    /**
     * @param array $cart
     * 
     * @return int
     */
    public function itemCount(array $cart): int
    {
        return collect($cart)->sum('quantity');
    }
}
