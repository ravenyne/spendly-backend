<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wallet\StoreWalletRequest;
use App\Http\Requests\Wallet\UpdateWalletRequest;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;

class WalletController extends Controller
{
    /**
     * Display a listing of wallets.
     */
    public function index(): JsonResponse
    {
        //
    }

    /**
     * Store a newly created wallet.
     */
    public function store(StoreWalletRequest $request): JsonResponse
    {
        //
    }

    /**
     * Display the specified wallet.
     */
    public function show(Wallet $wallet): JsonResponse
    {
        //
    }

    /**
     * Update the specified wallet.
     */
    public function update(UpdateWalletRequest $request, Wallet $wallet): JsonResponse
    {
        //
    }

    /**
     * Remove the specified wallet.
     */
    public function destroy(Wallet $wallet): JsonResponse
    {
        //
    }
}
