<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Transaction;

class PromoController extends Controller
{
    /**
     * Validate a promo code and return the discount percentage.
     */
    public function apply(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string',
        ]);

        $code = strtoupper($request->promo_code);

        // Find an active article that has this promo code
        $article = Article::where('promo_code', $code)->first();

        if (!$article) {
            return response()->json([
                'success' => false,
                'message' => 'Kode voucher tidak ditemukan.'
            ]);
        }

        // Check if the article is currently published/accessible based on dates
        if (!$article->isAccessible()) {
            return response()->json([
                'success' => false,
                'message' => 'Kode voucher sudah kadaluarsa atau belum aktif.'
            ]);
        }

        // Check if user already used this promo code successfully (prevent duplicate usage)
        $alreadyUsed = Transaction::where('user_id', auth()->id())
            ->where('promo_code', $code)
            ->where('status', 'success')
            ->exists();

        if ($alreadyUsed) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah pernah menggunakan kode voucher ini.'
            ]);
        }

        // Before reserving, check if the user already has a pending reservation (any promo)
        $existingReservation = Transaction::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->whereNotNull('promo_code')
            ->first();

        // Check max uses limit if set
        if ($article->promo_max_uses !== null) {
            $currentUsesQuery = Transaction::where('promo_code', $code)
                ->whereIn('status', ['success', 'pending']);
                
            if ($existingReservation && $existingReservation->promo_code === $code) {
                // Ignore the user's existing reservation to avoid locking out legitimate quota usage
                $currentUsesQuery->where('id', '!=', $existingReservation->id);
            }
            
            $currentUses = $currentUsesQuery->count();
                
            if ($currentUses >= $article->promo_max_uses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, kuota penggunaan voucher ini sudah habis.'
                ]);
            }
        }

        if ($existingReservation) {
            // Un-reserve the old one to free up quota
            $existingReservation->delete();
        }

        // Lock/Reserve the quota by inserting a skeleton transaction
        Transaction::create([
            'user_id' => auth()->id(),
            'transaction_code' => 'RES-' . strtoupper(\Illuminate\Support\Str::random(8)),
            'amount' => 0,
            'payment_method' => 'Promo Reserved',
            'promo_code' => $article->promo_code,
            'promo_discount' => $article->promo_discount_percent,
            'status' => 'pending',
            'transaction_date' => now(),
        ]);

        // Store active promo in session for persistence
        session(['active_promo_code' => $article->promo_code]);
        session(['active_promo_discount' => $article->promo_discount_percent]);

        return response()->json([
            'success' => true,
            'message' => 'Voucher berhasil digunakan! Kuota berhasil diklaim.',
            'discount_percent' => $article->promo_discount_percent,
            'promo_code' => $article->promo_code
        ]);
    }

    /**
     * Clear the currently active promo code session.
     */
    public function clear(Request $request)
    {
        // Free up the reserved quota — fix: use 'pending' status (consistent with apply)
        $existingReservation = Transaction::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->whereNotNull('promo_code')
            ->first();

        if ($existingReservation) {
            $existingReservation->delete();
        }

        session()->forget('active_promo_code');
        session()->forget('active_promo_discount');
        
        return response()->json([
            'success' => true,
            'message' => 'Voucher berhasil dihapus, kuota dikembalikan.'
        ]);
    }
}
