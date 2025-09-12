<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/12
 * Time: 13:15:19
 * Description: CartController.php
 */

namespace App\Http\Controllers;

use App\Constants\AppConstants;

use App\Services\CartService;

use App\Traits\RedirectTrait;

use Illuminate\Http\Request;

class CartController extends Controller
{
    use RedirectTrait;

    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * @return [type]
     */
    public function index()
    {
        $data = $this->cartService->getCart();

        return $this->responseView(AppConstants::CART_INDEX_ROUTE, [
            'cart'  => $data['cart'],
            'total' => $data['total'],
        ]);
    }

    /**
     * @param Request $request
     * @param mixed $productId
     *
     * @return [type]
     */
    public function add(Request $request, $productId)
    {
        $quantity = $request->input('quantity', 1);
        $this->cartService->addToCart($productId, $quantity);
        return $this->redirectBackWithSuccess('Product added to cart!');
    }

    /**
     * @param Request $request
     * @param mixed $productId
     *
     * @return [type]
     */
    public function update(Request $request, $productId)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $this->cartService->updateQuantity($productId, (int)$request->quantity);
        return $this->redirectBackWithSuccess('Cart updated!');
    }

    /**
     * @param mixed $productId
     *
     * @return [type]
     */
    public function remove($productId)
    {
        $this->cartService->removeItem($productId);
        return $this->redirectBackWithSuccess('Item removed!');
    }

    /**
     * @return [type]
     */
    public function clear()
    {
        $this->cartService->clearCart();
        return $this->redirectBackWithSuccess('Cart cleared!');
    }
}
