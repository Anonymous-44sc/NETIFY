<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PromoHistoryController extends Controller
{
    /**
     * Display a listing of redeemed promo codes.
     */
    public function index()
    {
        // Fetch transactions where promo_code is not null
        $transactions = Transaction::whereNotNull('promo_code')
            ->whereIn('status', ['success', 'pending'])
            ->with(['user', 'package'])
            ->orderBy('transaction_date', 'desc')
            ->paginate(15);

        return view('admin.promo-history.index', compact('transactions'));
    }
}
