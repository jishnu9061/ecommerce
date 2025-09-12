<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/11
 * Time: 12:16:52
 * Description: UserRepositoryInterface.php
 */

namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    public function paginate($perPage);

    public function find($id);

    public function create(array $data): User;

    public function update($id, array $data): bool;

    public function delete($id): bool;

    public function getAllForExport();
}
