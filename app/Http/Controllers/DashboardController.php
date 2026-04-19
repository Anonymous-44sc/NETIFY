<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Package;
use App\Models\Service;
use App\Models\Bill;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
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
            
        // Get all packages for browsing
        $packages = Package::where('is_active', true)->get();
        
        // Check if user has pending service request
        $hasPendingService = Service::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();
            
        return view('customer.dashboard', compact(  // <-- PERUBAHAN DI SINI!
            'user',
            'activeService',
            'unpaidBills',
            'recentTransactions',
            'packages',
            'hasPendingService'
        ));
    }
}