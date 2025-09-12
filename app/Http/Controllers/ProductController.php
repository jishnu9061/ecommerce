<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 20:29:17
 * Description: ProductController.php
 */

namespace App\Http\Controllers;

use App\Constants\AppConstants;

use App\Services\ProductService;

use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;

use App\Traits\RedirectTrait;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    use RedirectTrait;

    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * @return [type]
     */
    public function index()
    {
        $products = $this->productService->listProducts();
        return $this->responseView(AppConstants::PRODUCT_HOME_ROUTE, compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->responseView(AppConstants::PRODUCT_CREATE_ROUTE);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStoreRequest $request)
    {
        $this->productService->createProduct($request->validated());
        return $this->redirectToProductHome()->with('success', 'Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = $this->productService->getProductById($id);
        return $this->responseView(AppConstants::PRODUCT_EDIT_ROUTE, compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductUpdateRequest $request, string $id)
    {
        $this->productService->updateProduct($id, $request->validated());
        return $this->redirectToProductHome()->with('success', 'Product updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->productService->deleteProduct($id);
        return $this->redirectBackWithSuccess('Product deleted successfully');
    }
}
