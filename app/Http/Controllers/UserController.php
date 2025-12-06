<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
        //
    }

    public function findById(int $id)
    {
        $user = $this->userService->findById($id);
        return response()->json($user, status: 200);
    }

    public function update(int $id, UpdateUserRequest $request)
    {
        $response = $this->userService->update($id, $request);
        return response()->json($response, 200);
    }
}
