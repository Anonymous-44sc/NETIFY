<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $paymentMethods = $user->paymentMethods()->orderBy('created_at', 'desc')->get();
        return view('customer.payment-methods.index', compact('paymentMethods'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:card,wallet',
            'provider' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
            'pin' => 'required|string|size:6', // Simulated PIN for the payment method
            'expiry_date' => 'nullable|date',
        ]);

        // Check if it's the first payment method, make it primary
        $isPrimary = !Auth::user()->paymentMethods()->exists();

        PaymentMethod::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'provider' => $request->provider,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'expiry_date' => $request->expiry_date,
            'pin' => Hash::make($request->pin),
            'is_primary' => $isPrimary,
        ]);

        return redirect()->route('customer.payment-methods')->with('success', 'Metode pembayaran berhasil ditambahkan!');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->user_id !== Auth::id()) {
            abort(403);
        }

        $paymentMethod->delete();
        return redirect()->back()->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
