<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportUsers()
    {
        $users = User::where('role', 'customer')
            ->with(['activeService.package'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.exports.users_pdf', compact('users'));
        
        return $pdf->download('Netify_Users_Report_' . date('Y-m-d') . '.pdf');
    }

    public function exportTransactions()
    {
        $transactions = Transaction::with('user')
            ->latest()
            ->get();

        // Calculate Detailed Stats
        $totalCount = $transactions->count();
        $successCount = $transactions->where('status', 'success')->count();
        $pendingCount = $transactions->where('status', 'pending')->count();
        $failedCount = $transactions->where('status', 'failed')->count();
        
        $totalVolume = $transactions->where('status', 'success')->sum('amount');
        
        $revenueByMethod = $transactions->where('status', 'success')
            ->groupBy('payment_method')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'amount' => $group->sum('amount'),
                ];
            })->toArray();

        $avgTransactionValue = $successCount > 0 ? $totalVolume / $successCount : 0;
        $successRate = $totalCount > 0 ? ($successCount / $totalCount) * 100 : 0;

        $stats = [
            'total' => $totalCount,
            'success' => $successCount,
            'pending' => $pendingCount,
            'failed' => $failedCount,
            'total_volume' => $totalVolume,
            'avg_v' => $avgTransactionValue,
            'success_rate' => $successRate,
            'method_breakdown' => $revenueByMethod
        ];

        $pdf = Pdf::loadView('admin.exports.transactions_pdf', compact('transactions', 'stats'))
            ->setPaper('a4', 'landscape');
        
        return $pdf->download('Netify_Financial_Report_' . date('Y-m-d') . '.pdf');
    }
}
