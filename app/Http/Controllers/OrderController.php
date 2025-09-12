<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:09:30
 * Description: OrderController.php
 */

namespace App\Http\Controllers;

use App\Constants\AppConstants;

use App\Services\CartService;
use App\Services\OrderService;

use App\Traits\RedirectTrait;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    use RedirectTrait;

    protected $orderService;

    protected $cartService;

    public function __construct(OrderService $orderService, CartService $cartService)
    {
        $this->orderService = $orderService;
        $this->cartService = $cartService;
    }

    /**
     * @return [type]
     */
    public function checkout()
    {
        $cartData = $this->cartService->getCart();

        if (empty($cartData['cart'])) {
            return back()->with('error', 'Your cart is empty.');
        }

        return $this->responseView(AppConstants::ORDER_CHECKOUT, $cartData);
    }

    /**
     * @param Request $request
     *
     * @return [type]
     */
    public function store(Request $request)
    {
        $order = $this->orderService->createOrderFromCart();

        if (!$order) {
            return back()->with('error', 'Cart is empty.');
        }

        $this->responseRedirect(AppConstants::ORDER_INDEX_ROUTE, 'Order placed successfully!', 'Success');
    }

    /**
     * @return [type]
     */
    public function index()
    {
        $orders = $this->orderService->getOrders();
        return $this->responseView('orders.index', compact('orders'));
    }

    /**
     * @param mixed $orderId
     *
     * @return [type]
     */
    public function show($orderId)
    {
        $order = $this->orderService->getOrderById($orderId);

        return $this->responseView(AppConstants::ORDER_SHOW, compact('order'));
    }

    /**
     * @param mixed $orderId
     *
     * @return [type]
     */
    public function invoice($orderId)
    {
        $order = $this->orderService->getOrderById($orderId);

        $pdf = Pdf::loadView('orders.invoice', compact('order'));
        $fileName = 'Invoice-' . $order->order_number . '.pdf';
        return $pdf->download($fileName);
    }
}
