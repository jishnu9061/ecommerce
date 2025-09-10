<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/10
 * Time: 20:27:56
 * Description: ProductRepositoryInterface.php
 */

namespace App\Repositories\Interfaces;

use App\Models\Product;

interface ProductRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data): Product;

    public function update($id, array $data): bool;

    public function delete($id): bool;
}
