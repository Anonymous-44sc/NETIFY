<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Bill;
use App\Models\Transaction;

class BillingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $unpaidBills = $user->bills()->where('bills.status', 'unpaid')->latest()->get();
        $paidBills = $user->bills()->where('bills.status', 'paid')->latest()->get();
        
        return view('customer.billing', compact('unpaidBills', 'paidBills'));
    }

    public function pay(Request $request, Bill $bill)
    {
        // Validate payment
        $validated = $request->validate([
            'payment_method' => 'required|string|in:bank_transfer,credit_card,ewallet',
        ]);

        // Simulate payment process
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'bill_id' => $bill->id,
            'amount' => $bill->amount,
            'payment_method' => $validated['payment_method'],
            'status' => 'success',
        ]);

        // Update bill status
        $bill->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('customer.billing')->with('success', 'Payment successful!');
    }

    public function history()
    {
        $transactions = Auth::user()->transactions()->latest()->get();
        return view('customer.billing-history', compact('transactions'));
    }
}