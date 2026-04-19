<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Package;
use App\Models\Service;
use App\Models\Bill;
use App\Models\Transaction;
use App\Models\SupportTicket;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get user's active service
        $activeService = Service::with('package')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();
            
        // Get user's bills
        $unpaidBills = Bill::where('service_id', $activeService?->id)
            ->where('status', 'unpaid')
            ->get();
            
        // Get user's recent transactions
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();
            
        // Check if user has pending service request
        $hasPendingService = Service::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();
            
        // Get recent support tickets
        $recentTickets = SupportTicket::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        // Get exclusive articles (hidden from public)
        $exclusiveArticles = Article::whereIn('status', ['published', 'coming_soon'])
            ->where('is_featured', false)
            ->latest()
            ->take(3)
            ->get();

        // Calculate billing cycle progress & next bill date
        $billingCyclePercent = 0;
        $nextBillDate = null;
        $usagePercent = 0;
        
        if ($activeService) {
            // Billing cycle: assume monthly from start_date
            $startDay = $activeService->start_date ? $activeService->start_date->day : 1;
            $cycleStart = now()->day >= $startDay 
                ? now()->copy()->day($startDay) 
                : now()->copy()->subMonth()->day($startDay);
            $cycleEnd = $cycleStart->copy()->addMonth();
            $nextBillDate = $cycleEnd;
            $totalDays = $cycleStart->diffInDays($cycleEnd);
            $elapsed = $cycleStart->diffInDays(now());
            $billingCyclePercent = $totalDays > 0 ? min(100, round(($elapsed / $totalDays) * 100)) : 0;
            
            // Usage percentage from model attribute
            $usagePercent = round($activeService->usage_percentage);
        }
            
        return view('customer.home', compact(
            'user',
            'activeService',
            'unpaidBills',
            'recentTransactions',
            'hasPendingService',
            'recentTickets',
            'exclusiveArticles',
            'billingCyclePercent',
            'nextBillDate',
            'usagePercent'
        ));
    }
}