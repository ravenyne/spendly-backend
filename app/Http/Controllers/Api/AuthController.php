<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * Handle user login.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        //
    }

    /**
     * Handle user registration.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        //
    }

    /**
     * Handle user logout.
     */
    public function logout(): JsonResponse
    {
        //
    }

    /**
     * Refresh the JWT token.
     */
    public function refresh(): JsonResponse
    {
        //
    }

    /**
     * Get the authenticated user.
     */
    public function me(): JsonResponse
    {
        //
    }
}
