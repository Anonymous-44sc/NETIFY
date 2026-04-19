<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Package;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\Bill;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'total_packages' => Package::count(),
            'active_services' => Service::where('status', 'active')->count(),
            'pending_services' => Service::where('status', 'pending')->count(),
            'total_revenue' => Transaction::where('status', 'success')->sum('amount'),
            'unpaid_bills' => Bill::where('status', 'unpaid')->count(),
            
            // Growth calculations (you can replace with actual calculations)
            'customer_growth' => 12, // Example: 12% growth
            'revenue_growth' => 15,  // Example: 15% growth
            'uptime_percentage' => 99.9, // Example: 99.9% uptime
            'avg_processing_time' => 24, // Example: 24 hours
            
            // Recent data
            'recent_transactions' => Transaction::with('user')->latest()->take(5)->get(),
            'recent_customers' => User::where('role', 'customer')->with('activeService.package')->latest()->take(5)->get(),
        ];

        // For charts (sample data for now)
        $monthlyRevenue = $this->getMonthlyRevenue();
        $packagePopularity = $this->getPackagePopularity();
        $monthlyRegistrations = $this->getMonthlyRegistrations();

        return view('admin.dashboard.index', compact('stats', 'monthlyRevenue', 'packagePopularity', 'monthlyRegistrations'));
    }

    private function getMonthlyRevenue()
    {
        // Get actual revenue data for the last 6 months
        $months = [];
        $revenues = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M');
            $months[] = $monthName;
            
            // Calculate revenue for this month
            $revenue = Transaction::where('status', 'success')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');
                
            $revenues[] = $revenue ?? 0;
        }

        return [
            'labels' => $months,
            'data' => $revenues
        ];
    }

    private function getPackagePopularity()
    {
        // Get packages with service count
        $packages = Package::withCount(['services' => function($query) {
            $query->where('status', 'active');
        }])->get();
        
        // Filter packages that have services
        $popularPackages = $packages->filter(function($package) {
            return $package->services_count > 0;
        });
        
        return [
            'labels' => $popularPackages->pluck('package_name'),
            'data' => $popularPackages->pluck('services_count')
        ];
    }

    private function getMonthlyRegistrations()
    {
        $months = [];
        $counts = [];

        for ($i = 0; $i <= 5; $i++) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');

            $count = User::where('role', 'customer')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $counts[] = $count;
        }

        return [
            'labels' => $months,
            'data' => $counts
        ];
    }

    public function updateHeroImage(Request $request)
    {
        $request->validate([
            'hero_image' => 'required|image|max:5120', // 5MB Max
        ]);

        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('settings', 'public');
            
            \App\Models\Setting::updateOrCreate(
                ['key' => 'hero_image'],
                ['value' => $path]
            );

            return back()->with('success', 'Hero image updated successfully!');
        }

        return back()->with('error', 'Please upload a valid image.');
    }
}