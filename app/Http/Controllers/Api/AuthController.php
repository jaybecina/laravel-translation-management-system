<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use App\Services\AuthService;
use App\Http\Resources\UserResource;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends BaseController
{
    protected AuthService $service;

    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    public function register(RegisterRequest $request): JsonResponse
    {
    $result = $this->service->register($request->validated());
        return $this->sendResponse([
            'user' => new UserResource($result['user']),
            'token' => $result['token']
        ], 'User registered successfully.');
    }

    public function login(LoginRequest $request): JsonResponse
    {
    $result = $this->service->login($request->validated());
        return $this->sendResponse([
            'user' => new UserResource($result['user']),
            'token' => $result['token']
        ], 'Login successful.');
    }

    public function logout(Request $request): JsonResponse
    {
        $this->service->logout($request->user());
        return $this->sendResponse([], 'Logged out successfully.');
    }
}
