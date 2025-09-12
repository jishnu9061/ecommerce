<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/11
 * Time: 12:29:39
 * Description: UserRepository.php
 */

namespace App\Repositories;

use App\Models\User;

use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    protected $model;

    /**
     * @param User $model
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }

    /**
     * @param mixed $perPage
     *
     * @return [type]
     */
    public function paginate($perPage)
    {
        return $this->model->paginate($perPage);
    }

    /**
     * @param mixed $id
     *
     * @return [type]
     */
    public function find($id)
    {
        return $this->model->find($id);
    }

    /**
     * @param array $data
     *
     * @return User
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * @param mixed $id
     * @param array $data
     *
     * @return bool
     */
    public function update($id, array $data): bool
    {
        $user = $this->model->find($id);
        if ($user) {
            return $user->update($data);
        }
        return false;
    }

    /**
     * @param mixed $id
     *
     * @return bool
     */
    public function delete($id): bool
    {
        $user = $this->model->find($id);
        if ($user) {
            return $user->delete();
        }
        return false;
    }

    public function getAllForExport()
    {
        return $this->model->get(['id', 'name', 'email', 'created_at']);
    }
}
