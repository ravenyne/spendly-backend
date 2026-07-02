<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\StoreTransactionRequest;
use App\Http\Requests\Transaction\UpdateTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(): JsonResponse
    {
        $transactions = Transaction::whereHas('wallet', function ($query) {
            $query->where('user_id', Auth::guard('api')->id());
        })->with(['wallet', 'category'])->get();

        return response()->json([
            'success' => true,
            'data' => TransactionResource::collection($transactions),
        ]);
    }

    /**
     * Store a newly created transaction.
     */
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $user = Auth::guard('api')->user();

        // Verify wallet ownership
        $wallet = $user->wallets()->find($request->wallet_id);
        if (!$wallet) {
            return response()->json(['success' => false, 'message' => 'Wallet not found.'], 404);
        }

        // Verify category ownership
        $category = $user->categories()->find($request->category_id);
        if (!$category) {
            return response()->json(['success' => false, 'message' => 'Category not found.'], 404);
        }

        $transaction = DB::transaction(function () use ($request, $wallet) {
            $tx = $wallet->transactions()->create($request->validated());

            if ($tx->type === 'income') {
                $wallet->balance += $tx->amount;
            } else {
                $wallet->balance -= $tx->amount;
            }
            $wallet->save();

            return $tx;
        });

        $transaction->load(['wallet', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully.',
            'data' => new TransactionResource($transaction),
        ], 201);
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction): JsonResponse
    {
        if ($transaction->wallet->user_id !== Auth::guard('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found.'
            ], 404);
        }

        $transaction->load(['wallet', 'category']);

        return response()->json([
            'success' => true,
            'data' => new TransactionResource($transaction),
        ]);
    }

    /**
     * Update the specified transaction.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction): JsonResponse
    {
        $user = Auth::guard('api')->user();

        // Verify transaction ownership
        if ($transaction->wallet->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Transaction not found.'], 404);
        }

        // Verify new wallet ownership if attempting to change wallet
        if ($request->has('wallet_id') && $request->wallet_id != $transaction->wallet_id) {
            $newWallet = $user->wallets()->find($request->wallet_id);
            if (!$newWallet) {
                return response()->json(['success' => false, 'message' => 'Wallet not found.'], 404);
            }
        }

        // Verify new category ownership if attempting to change category
        if ($request->has('category_id') && $request->category_id != $transaction->category_id) {
            $newCategory = $user->categories()->find($request->category_id);
            if (!$newCategory) {
                return response()->json(['success' => false, 'message' => 'Category not found.'], 404);
            }
        }

        $updatedTransaction = DB::transaction(function () use ($request, $transaction) {
            // 1. Revert old transaction effect
            $oldWallet = $transaction->wallet;
            if ($transaction->type === 'income') {
                $oldWallet->balance -= $transaction->amount;
            } else {
                $oldWallet->balance += $transaction->amount;
            }
            $oldWallet->save();

            // 2. Update the transaction
            $transaction->update($request->validated());

            // 3. Apply new transaction effect (refresh to get updated relations if wallet changed)
            $transaction->refresh();
            $newWallet = $transaction->wallet;
            
            if ($transaction->type === 'income') {
                $newWallet->balance += $transaction->amount;
            } else {
                $newWallet->balance -= $transaction->amount;
            }
            $newWallet->save();

            return $transaction;
        });

        $updatedTransaction->load(['wallet', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Transaction updated successfully.',
            'data' => new TransactionResource($updatedTransaction),
        ]);
    }

    /**
     * Remove the specified transaction.
     */
    public function destroy(Transaction $transaction): JsonResponse
    {
        if ($transaction->wallet->user_id !== Auth::guard('api')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found.'
            ], 404);
        }

        DB::transaction(function () use ($transaction) {
            $wallet = $transaction->wallet;
            
            if ($transaction->type === 'income') {
                $wallet->balance -= $transaction->amount;
            } else {
                $wallet->balance += $transaction->amount;
            }
            $wallet->save();

            $transaction->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted successfully.'
        ]);
    }
}

