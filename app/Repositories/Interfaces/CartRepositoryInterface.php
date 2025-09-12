<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:10:40
 * Description: CartRepositoryInterface.php
 */

namespace App\Repositories\Interfaces;

use App\Models\Cart;

interface CartRepositoryInterface
{
    public function getUserCart(int $userId): ?Cart;

    public function add(int $userId, int $productId, int $quantity = 1): Cart;

    public function updateQuantity(int $userId, int $productId, int $quantity): void;

    public function removeItem(int $userId, int $productId): void;

    public function clear(int $userId): bool;
}
