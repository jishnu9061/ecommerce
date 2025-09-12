<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:13:43
 * Description: OrderService.php
 */

namespace App\Services;

use App\Models\OrderItem;

use App\Repositories\Interfaces\OrderRepositoryInterface;

use App\Services\CartService;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderService
{
    protected $orderRepo;
    protected $cartService;

    public function __construct(OrderRepositoryInterface $orderRepo, CartService $cartService)
    {
        $this->orderRepo   = $orderRepo;
        $this->cartService = $cartService;
    }

    /**
     * @return [type]
     */
    public function createOrderFromCart()
    {
        $data = $this->cartService->getCart();

        if (empty($data['cart'])) {
            return null;
        }

        $order = $this->orderRepo->create([
            'user_id'      => Auth::id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'total_amount' => $data['total'],
            'status'       => 'pending',
            'ordered_at'   => now(),
        ]);

        foreach ($data['cart'] as $productId => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
                'subtotal'   => $item['subtotal'],
            ]);
        }

        $this->cartService->clearCart();

        return $order;
    }

    /**
     * @return [type]
     */
    public function getOrders()
    {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            // Admin sees all orders
            return $this->orderRepo->getAllOrders();
        }

        // Regular user sees only their orders
        return $this->orderRepo->getUserOrders($user->id);
    }

    /**
     * @param int $orderId
     *
     * @return [type]
     */
    public function getOrderById(int $orderId)
    {
        return $this->orderRepo->find($orderId);
    }
}
