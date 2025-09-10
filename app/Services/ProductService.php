<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 20:28:07
 * Description: ProductService.php
 */

namespace App\Services;

use App\Constants\AppConstants;

use App\Repositories\Interfaces\ProductRepositoryInterface;

use App\Traits\UploadFileTrait;

class ProductService
{
    use UploadFileTrait;

    protected $productRepo;

    public function __construct(ProductRepositoryInterface $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    /**
     * @return [type]
     */
    public function listProducts()
    {
        return $this->productRepo->all();
    }

    /**
     * @param array $data
     *
     * @return [type]
     */
    public function createProduct(array $data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->uploadFile($data['image'], AppConstants::PRODUCT_IMAGE_PATH);
        }
        return $this->productRepo->create($data);
    }

    /**
     * @param mixed $id
     * @param array $data
     *
     * @return [type]
     */
    public function updateProduct(int $id, array $data)
    {
        $product = $this->productRepo->find($id);

        if (isset($data['image'])) {
            $this->deleteFile($product->image);
            $data['image'] = $this->uploadFile($data['image'], AppConstants::PRODUCT_IMAGE_PATH);
        }

        return $this->productRepo->update($id, $data);
    }

    /**
     * @param mixed $id
     *
     * @return [type]
     */
    public function deleteProduct(int $id)
    {
        $product = $this->productRepo->find($id);
        $this->deleteFile($product->image);
        return $this->productRepo->delete($id);
    }

    /**
     * @param mixed $id
     *
     * @return [type]
     */
    public function getProductById(int $id)
    {
        return $this->productRepo->find($id);
    }
}
