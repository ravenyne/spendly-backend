<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wallet\StoreWalletRequest;
use App\Http\Requests\Wallet\UpdateWalletRequest;
use App\Http\Resources\WalletResource;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * Display a listing of wallets.
     */
    public function index(): JsonResponse
    {
        $wallets = Auth::guard('api')->user()->wallets;

        return response()->json([
            'success' => true,
            'data' => WalletResource::collection($wallets),
        ]);
    }

    /**
     * Store a newly created wallet.
     */
    public function store(StoreWalletRequest $request): JsonResponse
    {
        $wallet = Auth::guard('api')->user()->wallets()->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Wallet created successfully.',
            'data' => new WalletResource($wallet),
        ], 201);
    }

    /**
     * Display the specified wallet.
     */
    public function show(Wallet $wallet): JsonResponse
    {
        if ($wallet->user_id !== Auth::guard('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new WalletResource($wallet),
        ]);
    }

    /**
     * Update the specified wallet.
     */
    public function update(UpdateWalletRequest $request, Wallet $wallet): JsonResponse
    {
        if ($wallet->user_id !== Auth::guard('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found.'
            ], 404);
        }

        $wallet->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Wallet updated successfully.',
            'data' => new WalletResource($wallet),
        ]);
    }

    /**
     * Remove the specified wallet.
     */
    public function destroy(Wallet $wallet): JsonResponse
    {
        if ($wallet->user_id !== Auth::guard('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found.'
            ], 404);
        }

        $wallet->delete();

        return response()->json([
            'success' => true,
            'message' => 'Wallet deleted successfully.'
        ]);
    }
}

