<?php

/**
 * Created By: JISHNU T K
 * Date: 2025/09/11
 * Time: 14:31:12
 * Description: UserController.php
 */

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Constants\AppConstants;

use App\Exports\UserExport;

use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;

use App\Services\UserService;

use App\Traits\RedirectTrait;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use RedirectTrait;

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = $this->userService->getPaginatedUsers();
        return $this->responseView(AppConstants::USER_INDEX_ROUTE, compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return $this->responseView(AppConstants::USER_CREATE_ROUTE);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {
        $this->userService->createUser($request->validated());
        return $this->redirectToUserHome()->with('success', 'User created successfully');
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
        $user = $this->userService->getUserById($id);
        return $this->responseView(AppConstants::USER_EDIT_ROUTE, compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, string $id)
    {
        $this->userService->updateUser($id, $request->validated());
        return $this->redirectToUserHome()->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->userService->deleteUser($id);
        return $this->redirectBackWithSuccess('User deleted successfully');
    }

    /**
     * Export users to Excel.
     * @return [type]
     */
    public function exportUser()
    {
        $filename = 'users_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new UserExport(), $filename);
    }
}
