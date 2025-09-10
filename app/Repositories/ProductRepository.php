<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 20:27:27
 * Description: ProductRepository.php
 */

namespace App\Repositories;

use App\Constants\AppConstants;

use App\Models\Product;

use App\Repositories\Interfaces\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    protected $model;

    public function __construct(Product $product)
    {
        $this->model = $product;
    }

    /**
     * @param  $perPage
     *
     * @return [type]
     */
    public function all($perPage = AppConstants::ITEMS_PER_PAGE)
    {
        return $this->model->latest()->paginate($perPage);
    }

    /**
     * @param mixed $id
     *
     * @return [type]
     */
    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    /**
     * @param array $data
     *
     * @return Product
     */
    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    /**
     * @param mixed $id
     * @param array $data
     *
     * @return bool
     */
    public function update($id, array $data): bool
    {
        $product = $this->find($id);
        return $product->update($data);
    }

    /**
     * @param mixed $id
     *
     * @return bool
     */
    public function delete($id): bool
    {
        $product = $this->find($id);
        return $product->delete();
    }
}
