<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Get the dashboard summary.
     */
    public function index(): JsonResponse
    {
        $userId = Auth::guard('api')->id();

        // 1. Wallets and Categories Aggregates
        $walletAggregates = Wallet::where('user_id', $userId)
            ->selectRaw('COUNT(*) as count, SUM(balance) as total_balance')
            ->first();

        $categoryCount = Category::where('user_id', $userId)->count();

        // 2. Transaction Lifetime Aggregates
        $txAggregates = Transaction::whereHas('wallet', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->selectRaw('
                COUNT(*) as total_count,
                SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as total_income,
                SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as total_expense
            ')
            ->first();

        // 3. Transaction Monthly Aggregates
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $monthlyAggregates = Transaction::whereHas('wallet', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->whereBetween('transaction_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('
                SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income_this_month,
                SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense_this_month
            ')
            ->first();

        // 4. Recent Transactions
        // Eager load only required fields for the dashboard response
        $recentTransactions = Transaction::whereHas('wallet', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with([
                'wallet:id,name',
                'category:id,name'
            ])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($tx) {
                return [
                    'id' => $tx->id,
                    'title' => $tx->title,
                    'amount' => (string) $tx->amount,
                    'type' => $tx->type,
                    'transaction_date' => $tx->transaction_date,
                    'wallet' => $tx->wallet ? [
                        'id' => $tx->wallet->id,
                        'name' => $tx->wallet->name,
                    ] : null,
                    'category' => $tx->category ? [
                        'id' => $tx->category->id,
                        'name' => $tx->category->name,
                    ] : null,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'total_balance' => (float) ($walletAggregates->total_balance ?? 0),
                'total_income' => (float) ($txAggregates->total_income ?? 0),
                'total_expense' => (float) ($txAggregates->total_expense ?? 0),
                'wallet_count' => (int) ($walletAggregates->count ?? 0),
                'category_count' => $categoryCount,
                'transaction_count' => (int) ($txAggregates->total_count ?? 0),
                'income_this_month' => (float) ($monthlyAggregates->income_this_month ?? 0),
                'expense_this_month' => (float) ($monthlyAggregates->expense_this_month ?? 0),
                'recent_transactions' => $recentTransactions,
            ],
        ]);
    }
}
