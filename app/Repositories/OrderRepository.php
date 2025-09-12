<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:12:27
 * Description: OrderRepository.php
 */

namespace App\Repositories;

use App\Models\Order;

use App\Repositories\Interfaces\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    /**
     * @param array $data
     *
     * @return Order
     */
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    /**
     * @param int $userId
     *
     * @return [type]
     */
    public function getUserOrders(int $userId)
    {
        return Order::with('items.product')->where('user_id', $userId)->latest()->paginate(10);
    }

    /**
     * @param int $orderId
     *
     * @return Order
     */
    public function find(int $orderId): Order
    {
        return Order::with('items.product')->findOrFail($orderId);
    }

    /**
     * @return [type]
     */
    public function getAllOrders()
    {
        return Order::with('items.product', 'user')->latest()->paginate(10);
    }
}
