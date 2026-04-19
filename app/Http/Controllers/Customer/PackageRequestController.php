<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PackageRequest;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Notifications\CustomerNotification;

class PackageRequestController extends Controller
{
    /**
     * Calculate pricing for a custom package.
     */
    private function calculatePrice(int $speed, string $serviceType): array
    {
        $serviceCosts = [
            'basic'    => 50000,
            'pro'      => 100000,
            'premium'  => 200000,
            'business' => 450000,
        ];

        $basePrice   = $speed * 11000;
        $serviceCost = $serviceCosts[$serviceType] ?? 50000;
        $totalPrice  = $basePrice + $serviceCost;

        return [
            'base'    => $basePrice,
            'service' => $serviceCost,
            'total'   => $totalPrice,
        ];
    }

    /**
     * Store a custom package request and redirect to checkout.
     * This replaces the old "kirim request" flow with a direct payment flow.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'speed_mbps'   => 'required|integer|min:10|max:10000000',
            'service_type' => 'required|in:basic,pro,premium,business',
        ]);

        $speed       = (int) $request->speed_mbps;
        $serviceType = $request->service_type;
        $pricing     = $this->calculatePrice($speed, $serviceType);

        // Save as a draft PackageRequest to persist across redirect
        $pkgRequest = PackageRequest::create([
            'user_id'      => Auth::id(),
            'speed_mbps'   => $speed,
            'service_type' => $serviceType,
            'price'        => $pricing['total'],
            'status'       => 'draft',
        ]);

        return redirect()->route('customer.custom.pay', $pkgRequest->id);
    }

    /**
     * Show the custom package checkout page.
     */
    public function showCheckout(PackageRequest $packageRequest)
    {
        $user = Auth::user();

        // Only the owner can view
        if ($packageRequest->user_id !== $user->id) {
            abort(403);
        }

        // Build a "virtual package" object for the checkout view
        $package = (object) [
            'id'           => null,
            'package_name' => 'Custom Package — ' . $this->formatSpeed($packageRequest->speed_mbps) . ' ' . ucfirst($packageRequest->service_type),
            'speed_mbps'   => $packageRequest->speed_mbps,
            'price'        => $packageRequest->price,
            'type'         => $packageRequest->service_type,
            'features'     => $this->getFeatures($packageRequest->service_type),
            'duration'     => 30,
        ];

        $cards   = $user->paymentMethods()->where('type', 'card')->get();
        $wallets = $user->paymentMethods()->where('type', 'wallet')->get();

        $supportedWallets = [
            ['id' => 'gopay',     'name' => 'GoPay',     'icon' => 'bi-wallet2', 'color' => '#00AED6'],
            ['id' => 'dana',      'name' => 'Dana',      'icon' => 'bi-wallet2', 'color' => '#108EE9'],
            ['id' => 'ovo',       'name' => 'OVO',       'icon' => 'bi-wallet2', 'color' => '#4C3494'],
            ['id' => 'shopeepay', 'name' => 'ShopeePay', 'icon' => 'bi-wallet2', 'color' => '#EE4D2D'],
            ['id' => 'linkaja',   'name' => 'LinkAja',   'icon' => 'bi-wallet2', 'color' => '#E82529'],
        ];

        $userWalletProviders = $wallets->pluck('provider')->map(fn($p) => strtolower($p))->toArray();
        foreach ($supportedWallets as &$wallet) {
            $wallet['is_active'] = in_array($wallet['id'], $userWalletProviders);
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

        return view('customer.custom-checkout', compact('package', 'packageRequest', 'cards', 'wallets', 'supportedWallets', 'activePromoCode'));
    }

    /**
     * Show the e-wallet payment page for a custom package.
     */
    public function ewalletPayment(PackageRequest $packageRequest, PaymentMethod $paymentMethod)
    {
        $user = Auth::user();

        if ($packageRequest->user_id !== $user->id) {
            abort(403);
        }
        if ($paymentMethod->user_id !== $user->id || $paymentMethod->type !== 'wallet') {
            return redirect()->route('customer.custom.pay', $packageRequest->id)
                ->with('error', 'Metode pembayaran tidak valid.');
        }

        // Build virtual package object
        $package = (object) [
            'id'           => null,
            'package_name' => 'Custom Package — ' . $this->formatSpeed($packageRequest->speed_mbps) . ' ' . ucfirst($packageRequest->service_type),
            'speed_mbps'   => $packageRequest->speed_mbps,
            'price'        => $packageRequest->price,
            'type'         => $packageRequest->service_type,
            'duration'     => 30,
        ];

        return view('customer.custom-ewallet-payment', compact('package', 'packageRequest', 'paymentMethod'));
    }

    /**
     * Process payment for a custom package.
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'package_request_id' => 'required|exists:package_requests,id',
            'payment_method_id'  => 'required|exists:payment_methods,id',
            'pin'                => 'required|string|size:6',
            'promo_code'         => 'nullable|string'
        ]);

        $user           = Auth::user();
        $pkgRequest     = PackageRequest::findOrFail($request->package_request_id);
        $paymentMethod  = PaymentMethod::findOrFail($request->payment_method_id);

        if ($pkgRequest->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Tidak diizinkan.'], 403);
        }
        if ($paymentMethod->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Metode pembayaran tidak valid.'], 403);
        }
        if (!Hash::check($request->pin, $paymentMethod->pin)) {
            return response()->json(['success' => false, 'message' => 'PIN salah! Silakan coba lagi.'], 422);
        }

        try {
            // Apply Promo Discount
            $discountAmount = 0;
            $promoNote = '';
            
            $appliedPromoCode = null;
            $appliedPromoDiscount = null;
            
            $promoCode = $request->input('promo_code') ?: session('active_promo_code');
            
            if (!empty($promoCode)) {
                $article = \App\Models\Article::where('promo_code', strtoupper($promoCode))->first();
                if ($article && $article->isAccessible()) {
                    $originalTotal = $pkgRequest->price * 1.11; // including tax
                    $discountAmount = $originalTotal * ($article->promo_discount_percent / 100);
                    $promoNote = ' [Promo: ' . $article->promo_code . ' -' . $article->promo_discount_percent . '%]';
                    $appliedPromoCode = $article->promo_code;
                    $appliedPromoDiscount = $article->promo_discount_percent;
                }
            }

            $finalPrice = $pkgRequest->price - $discountAmount; // Storing base price roughly, or we can store exact total
            $finalBasePrice = $pkgRequest->price - ($pkgRequest->price * ($appliedPromoDiscount ? $appliedPromoDiscount / 100 : 0));

            $transactionCode = 'TRX-' . strtoupper(Str::random(8));
            $speedLabel      = $this->formatSpeed($pkgRequest->speed_mbps);
            $packageName     = 'Custom Package — ' . $speedLabel . ' ' . ucfirst($pkgRequest->service_type);

            // Find existing reserved transaction or create a new one
            $existingReservation = Transaction::where('user_id', $user->id)
                ->where('promo_code', $appliedPromoCode)
                ->where('status', 'pending')
                ->first();
                
            if ($existingReservation) {
                // Finalize the reserved transaction
                $existingReservation->update([
                    'package_id' => null,
                    'transaction_code' => $transactionCode,
                    'amount' => $finalBasePrice,
                    'payment_method' => ucfirst($paymentMethod->type) . ' - ' . $paymentMethod->provider . $promoNote,
                    'status' => 'success',
                    'transaction_date' => now(),
                ]);
            } else {
                Transaction::create([
                    'user_id'          => $user->id,
                    'package_id'       => null,
                    'transaction_code' => $transactionCode,
                    'amount'           => $finalBasePrice,
                    'promo_code'       => $appliedPromoCode,
                    'promo_discount'   => $appliedPromoDiscount,
                    'payment_method'   => ucfirst($paymentMethod->type) . ' - ' . $paymentMethod->provider . $promoNote,
                    'status'           => 'success',
                    'transaction_date' => now(),
                ]);
            }

            // Auto-activate service immediately
            Service::create([
                'user_id'     => $user->id,
                'package_id'  => null,
                'status'      => 'active',
                'start_date'  => now(),
                'end_date'    => now()->addDays(30),
                'monthly_fee' => $finalBasePrice,
                'notes'       => 'Custom: ' . $speedLabel . ', Tipe: ' . ucfirst($pkgRequest->service_type) . '. Kode: ' . $transactionCode . $promoNote,
            ]);

            // Mark request as paid
            $pkgRequest->update(['status' => 'paid']);

            $user->notify(new CustomerNotification(
                'payment',
                'Paket Custom Aktif!',
                'Paket custom ' . $speedLabel . ' (' . ucfirst($pkgRequest->service_type) . ') sebesar Rp ' . number_format(($finalBasePrice) * 1.11, 0, ',', '.') . ' berhasil & langsung aktif. Kode: ' . $transactionCode,
                route('customer.transactions')
            ));
            
            // Clear promo session after successful checkout
            session()->forget(['active_promo_code', 'active_promo_discount']);

            return response()->json([
                'success'          => true,
                'message'          => 'Pembayaran berhasil! Paket custom Anda kini aktif.',
                'transaction_code' => $transactionCode,
            ]);
        } catch (\Exception $e) {
            \Log::error('Custom payment error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Format Mbps → Gbps → Tbps smartly.
     */
    public static function formatSpeed(int $mbps): string
    {
        if ($mbps >= 1_000_000) {
            $val = $mbps / 1_000_000;
            return ($val == floor($val) ? (int)$val : round($val, 2)) . ' Tbps';
        }
        if ($mbps >= 1_000) {
            $val = $mbps / 1_000;
            return ($val == floor($val) ? (int)$val : round($val, 2)) . ' Gbps';
        }
        return $mbps . ' Mbps';
    }

    /**
     * Return feature list per service type.
     */
    private function getFeatures(string $serviceType): array
    {
        $features = [
            'basic'    => ['Koneksi Stabil', 'Support 24/7', 'IP Dinamis'],
            'pro'      => ['Koneksi Stabil', 'Support Prioritas', 'IP Statis', 'Backup Link'],
            'premium'  => ['Koneksi Dedicated', 'Support VIP 24/7', 'IP Statis', 'SLA 99.9%', 'Backup Link'],
            'business' => ['Dedicated Line', 'Account Manager', 'IP Blok /29', 'SLA 99.99%', 'BGP Routing', 'Backup Redundant'],
        ];
        return $features[$serviceType] ?? $features['basic'];
    }
}
