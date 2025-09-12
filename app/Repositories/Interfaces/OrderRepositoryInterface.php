<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:10:52
 * Description: OrderRepositoryInterface.php
 */

namespace App\Repositories\Interfaces;

use App\Models\Order;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;

    public function getUserOrders(int $userId);

    public function find(int $orderId): Order;

    public function getAllOrders();
}
