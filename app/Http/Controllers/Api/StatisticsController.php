<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StatisticsController extends Controller
{
    /**
     * Get monthly statistics for the current year.
     */
    public function monthly(): JsonResponse
    {
        $userId = Auth::guard('api')->id();
        $currentYear = Carbon::now()->year;

        $stats = Transaction::whereHas('wallet', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->whereYear('transaction_date', $currentYear)
            ->selectRaw('
                MONTH(transaction_date) as month_num,
                SUM(CASE WHEN type = "income" THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type = "expense" THEN amount ELSE 0 END) as expense
            ')
            ->groupByRaw('MONTH(transaction_date)')
            ->get()
            ->keyBy('month_num');

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $data = [];

        foreach ($months as $index => $monthName) {
            $monthNumber = $index + 1;
            $stat = $stats->get($monthNumber);

            $data[] = [
                'month' => $monthName,
                'income' => $stat ? (float) $stat->income : 0,
                'expense' => $stat ? (float) $stat->expense : 0,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
