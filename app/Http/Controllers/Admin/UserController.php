<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Gunakan eager loading dengan relasi activeService yang baru
        $customers = User::where('role', 'customer')
            ->with(['activeService.package', 'customPackages']) // Pakai relasi baru + custom packages
            ->latest()
            ->get();

        return view('admin.users.index', compact('customers'));
    }

    public function show(User $user)
    {
        // Load user dengan semua relasi yang diperlukan
        $user->load(['services.package', 'activeService.package', 'transactions', 'bills', 'supportTickets']);
        
        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(User $user)
    {
        // Cek apakah user memiliki data terkait
        if ($user->services()->exists() || $user->transactions()->exists()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Cannot delete customer with existing services or transactions.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Customer deleted successfully.');
    }
}