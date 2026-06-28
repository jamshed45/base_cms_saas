<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected readonly UserService $service,
    ) {}

    public function index(): JsonResponse
    {
        $users = $this->service->getUsers();

        return $this->success(UserResource::collection($users));
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->service->findUser($id);

        if (! $user) {
            return $this->notFound('User not found.');
        }

        return $this->success(new UserResource($user));
    }
}
