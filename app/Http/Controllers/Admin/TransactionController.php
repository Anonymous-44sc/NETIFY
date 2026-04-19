<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaction::with('user')
            ->where('payment_method', '!=', 'Promo Reserved')
            ->latest();

        // Filter by Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by Payment Method (Optional, if added to UI later)
        if ($request->has('payment_method') && $request->payment_method != '') {
            $query->where('payment_method', $request->payment_method);
        }

        $transactions = $query->paginate(8)->withQueryString();

        // Calculate KPI Stats
        $currentMonthStart = now()->startOfMonth();
        $lastMonthStart = now()->subMonth()->startOfMonth();
        $lastMonthEnd = now()->subMonth()->endOfMonth();

        $currentSales = Transaction::where('status', 'success')->where('created_at', '>=', $currentMonthStart)->sum('amount');
        $lastMonthSales = Transaction::where('status', 'success')->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->sum('amount');
        $salesGrowth = $lastMonthSales > 0 ? (($currentSales - $lastMonthSales) / $lastMonthSales) * 100 : ($currentSales > 0 ? 100 : 0);

        $currentOrders = Transaction::where('status', 'success')->where('created_at', '>=', $currentMonthStart)->count();
        $lastMonthOrders = Transaction::where('status', 'success')->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $ordersGrowth = $lastMonthOrders > 0 ? (($currentOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : ($currentOrders > 0 ? 100 : 0);

        $avgOrderValue = $currentOrders > 0 ? $currentSales / $currentOrders : 0;
        $lastMonthAvgOrder = $lastMonthOrders > 0 ? $lastMonthSales / $lastMonthOrders : 0;
        $avgOrderGrowth = $lastMonthAvgOrder > 0 ? (($avgOrderValue - $lastMonthAvgOrder) / $lastMonthAvgOrder) * 100 : ($avgOrderValue > 0 ? 100 : 0);

        $stats = [
            'total_sales' => Transaction::where('status', 'success')->sum('amount'), // Overall cumulative sales
            'orders_processed' => Transaction::where('status', 'success')->count(),
            'avg_order_value' => Transaction::where('status', 'success')->avg('amount') ?? 0,
            'sales_growth' => round($salesGrowth, 1),
            'orders_growth' => round($ordersGrowth, 1),
            'avg_growth' => round($avgOrderGrowth, 1),
        ];

        // Chart Data (Last 10 Days)
        $chartDates = [];
        $chartRevenue = [];
        $chartOrders = [];

        for ($i = 9; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartDates[] = $date->format('M j');

            $dayStart = $date->copy()->startOfDay();
            $dayEnd = $date->copy()->endOfDay();

            $dailyRevenue = Transaction::where('status', 'success')->whereBetween('created_at', [$dayStart, $dayEnd])->sum('amount');
            $dailyOrders = Transaction::where('status', 'success')->whereBetween('created_at', [$dayStart, $dayEnd])->count();

            $chartRevenue[] = $dailyRevenue;
            $chartOrders[] = $dailyOrders;
        }

        $chartData = [
            'labels' => $chartDates,
            'revenue' => $chartRevenue,
            'orders' => $chartOrders,
        ];

        return view('admin.transactions.index', compact('transactions', 'stats', 'chartData'));
    }
}
