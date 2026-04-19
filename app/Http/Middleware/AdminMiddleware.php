<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // PERBAIKI: Gunakan role check yang sesuai
        if (Auth::user()->role !== 'admin') { // <-- Ganti ini
            return redirect()->route('dashboard.public')->with('error', 'Access denied. Admin only.');
        }
        
        return $next($request);
    }
}