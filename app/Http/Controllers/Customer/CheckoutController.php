<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Notifications\CustomerNotification;

class CheckoutController extends Controller
{
    /**
     * Show the checkout page for a given package.
     */
    public function show(Package $package)
    {
        $user = Auth::user();
        
        // Get user's saved payment methods
        $cards = $user->paymentMethods()->where('type', 'card')->get();
        $wallets = $user->paymentMethods()->where('type', 'wallet')->get();
        
        // List of supported e-wallets
        $supportedWallets = [
            ['id' => 'gopay', 'name' => 'GoPay', 'icon' => 'bi-wallet2', 'color' => '#00AED6'],
            ['id' => 'dana', 'name' => 'Dana', 'icon' => 'bi-wallet2', 'color' => '#108EE9'],
            ['id' => 'ovo', 'name' => 'OVO', 'icon' => 'bi-wallet2', 'color' => '#4C3494'],
            ['id' => 'shopeepay', 'name' => 'ShopeePay', 'icon' => 'bi-wallet2', 'color' => '#EE4D2D'],
            ['id' => 'linkaja', 'name' => 'LinkAja', 'icon' => 'bi-wallet2', 'color' => '#E82529'],
        ];
        
        // Mark which wallets the user has added
        $userWalletProviders = $wallets->pluck('provider')->map(fn($p) => strtolower($p))->toArray();
        
        foreach ($supportedWallets as &$wallet) {
            $wallet['is_active'] = in_array($wallet['id'], $userWalletProviders);
            // Find the payment method ID if active
            $matchingMethod = $wallets->first(fn($w) => strtolower($w->provider) === $wallet['id']);
            $wallet['payment_method_id'] = $matchingMethod?->id;
        }
        
        // Auto-restore promo from pending transaction if session is empty
        if (!session()->has('active_promo_code')) {
            $pendingPromo = Transaction::where('user_id', $user->id)
                ->where('status', 'pending')
                ->whereNotNull('promo_code')
                ->first();
            if ($pendingPromo) {
                // Also check if the article is still accessible
                $article = \App\Models\Article::where('promo_code', $pendingPromo->promo_code)->first();
                if ($article && $article->isAccessible()) {
                    session(['active_promo_code' => $pendingPromo->promo_code]);
                    session(['active_promo_discount' => $pendingPromo->promo_discount]);
                } else {
                    $pendingPromo->delete(); // Expired
                }
            }
        }
        
        $activePromoCode = session('active_promo_code', request('promo_code'));
        
        return view('customer.checkout', compact('package', 'cards', 'wallets', 'supportedWallets', 'activePromoCode'));
    }

    /**
     * Show the e-wallet payment page.
     */
    public function ewalletPayment(Package $package, PaymentMethod $paymentMethod)
    {
        $user = Auth::user();

        // Verify ownership & type
        if ($paymentMethod->user_id !== $user->id || $paymentMethod->type !== 'wallet') {
            return redirect()->route('customer.checkout', $package)
                ->with('error', 'Metode pembayaran tidak valid.');
        }

        return view('customer.ewallet-payment', compact('package', 'paymentMethod'));
    }

    /**
     * Process the payment.
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:internet_packages,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'pin' => 'required|string|size:6',
            'promo_code' => 'nullable|string'
        ]);

        $user = Auth::user();
        $package = Package::findOrFail($request->package_id);
        $paymentMethod = PaymentMethod::findOrFail($request->payment_method_id);

        // Verify ownership
        if ($paymentMethod->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Metode pembayaran tidak valid.'], 403);
        }

        // Verify PIN
        if (!Hash::check($request->pin, $paymentMethod->pin)) {
            return response()->json(['success' => false, 'message' => 'PIN salah! Silakan coba lagi.'], 422);
        }

        try {
            // Apply Promo Discount
            $discountPercent = 0;
            $appliedPromoCode = null;
            $appliedPromoDiscount = null;
            $promoNote = '';

            $promoCode = $request->input('promo_code') ?: session('active_promo_code');

            if (!empty($promoCode)) {
                $article = \App\Models\Article::where('promo_code', strtoupper($promoCode))->first();
                
                if (!$article || !$article->isAccessible()) {
                    return response()->json(['success' => false, 'message' => 'Kode voucher tidak valid atau sudah kadaluarsa.'], 422);
                }

                // Check if user already used this promo successfully
                $alreadyUsed = Transaction::where('user_id', $user->id)
                    ->where('promo_code', $article->promo_code)
                    ->where('status', 'success')
                    ->exists();

                if ($alreadyUsed) {
                    return response()->json(['success' => false, 'message' => 'Anda sudah pernah menggunakan kode voucher ini.'], 422);
                }

                if ($article->promo_max_uses !== null) {
                    // Check if user already has a reservation (don't double-count)
                    $hasReservation = Transaction::where('user_id', $user->id)
                        ->where('promo_code', $article->promo_code)
                        ->where('status', 'pending')
                        ->exists();

                    if (!$hasReservation) {
                        $currentUses = Transaction::where('promo_code', $article->promo_code)
                            ->whereIn('status', ['success', 'pending'])
                            ->count();
                            
                        if ($currentUses >= $article->promo_max_uses) {
                            return response()->json(['success' => false, 'message' => 'Maaf, kuota penggunaan voucher ini sudah habis.'], 422);
                        }
                    }
                }

                $discountPercent = $article->promo_discount_percent;
                $appliedPromoCode = $article->promo_code;
                $appliedPromoDiscount = $article->promo_discount_percent;
                $promoNote = ' [Promo: ' . $article->promo_code . ' -' . $discountPercent . '%]';
            }

            // Calculate prices consistently:
            // Discount applied to base price, then tax added on discounted price
            $basePrice = $package->price;
            $discountAmount = $basePrice * ($discountPercent / 100);
            $finalBasePrice = $basePrice - $discountAmount;
            $finalTotal = $finalBasePrice * 1.11; // Add 11% PPN

            // Generate transaction code
            $transactionCode = 'TRX-' . strtoupper(Str::random(8));

            // Find existing reserved transaction or create a new one
            $existingReservation = Transaction::where('user_id', $user->id)
                ->where('promo_code', $appliedPromoCode)
                ->where('status', 'pending')
                ->first();

            if ($existingReservation) {
                // Finalize the reserved transaction
                $existingReservation->update([
                    'package_id' => $package->id,
                    'transaction_code' => $transactionCode,
                    'amount' => $finalBasePrice,
                    'payment_method' => ucfirst($paymentMethod->type) . ' - ' . $paymentMethod->provider . $promoNote,
                    'status' => 'success',
                    'transaction_date' => now(),
                ]);
                $transaction = $existingReservation;
            } else {
                // Create new transaction
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'package_id' => $package->id,
                    'transaction_code' => $transactionCode,
                    'amount' => $finalBasePrice,
                    'promo_code' => $appliedPromoCode,
                    'promo_discount' => $appliedPromoDiscount,
                    'payment_method' => ucfirst($paymentMethod->type) . ' - ' . $paymentMethod->provider . $promoNote,
                    'status' => 'success',
                    'transaction_date' => now(),
                ]);
            }

            // Create service — AUTO ACTIVATED immediately after payment
            Service::create([
                'user_id'    => $user->id,
                'package_id' => $package->id,
                'status'     => 'active',
                'start_date' => now(),
                'end_date'   => now()->addDays(30),
                'monthly_fee' => $finalBasePrice,
                'notes' => 'Pembelian paket ' . $package->package_name . ' via ' . $paymentMethod->provider . '. Kode transaksi: ' . $transactionCode
                    . ($appliedPromoCode ? ' [Promo: ' . $appliedPromoCode . ' -' . $appliedPromoDiscount . '%]' : ''),
            ]);

            // Send notification with correct discounted amount
            $notifAmount = number_format($finalTotal, 0, ',', '.');
            $notifMessage = 'Pembayaran paket ' . $package->package_name . ' sebesar Rp ' . $notifAmount . ' berhasil.';
            if ($appliedPromoCode) {
                $notifMessage .= ' (Diskon ' . $appliedPromoDiscount . '% dengan kode ' . $appliedPromoCode . ')';
            }
            $notifMessage .= ' Kode: ' . $transactionCode;

            $user->notify(new CustomerNotification(
                'payment',
                'Pembayaran Berhasil',
                $notifMessage,
                route('customer.transactions')
            ));

            // Clear promo session after successful checkout
            session()->forget(['active_promo_code', 'active_promo_discount']);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil! Layanan Anda kini aktif.',
                'transaction_code' => $transactionCode,
            ]);
        } catch (\Exception $e) {
            \Log::error('Payment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses pembayaran: ' . $e->getMessage(),
            ], 500);
        }
    }
}
