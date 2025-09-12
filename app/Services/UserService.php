<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/11
 * Time: 12:30:16
 * Description: UserService.php
 */

namespace App\Services;

use App\Constants\AppConstants;

use App\Repositories\Interfaces\UserRepositoryInterface;

use Illuminate\Support\Facades\Hash;

class UserService
{
    protected $userRepo;

    /**
     * @param UserRepositoryInterface $userRepo
     */
    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    /**
     * @return [type]
     */
    public function getPaginatedUsers()
    {
        return $this->userRepo->paginate(AppConstants::ITEMS_PER_PAGE);
    }

    /**
     * @param mixed $id
     *
     * @return [type]
     */
    public function getUserById($id)
    {
        return $this->userRepo->find($id);
    }

    /**
     * @param array $data
     *
     * @return [type]
     */
    public function createUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return $this->userRepo->create($data);
    }

    /**
     * @param mixed $id
     * @param array $data
     *
     * @return [type]
     */
    public function updateUser($id, array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        return $this->userRepo->update($id, $data);
    }

    /**
     * @param mixed $id
     *
     * @return [type]
     */
    public function deleteUser($id)
    {
        $user = $this->userRepo->find($id);
        if ($user) {
            return $user->delete();
        }
        return false;
    }

    /**
     * @return [type]
     */
    public function getUsersForExport()
    {
        return $this->userRepo->getAllForExport();
    }
}
