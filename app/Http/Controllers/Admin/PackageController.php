<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\User;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with(['services', 'assignedUser'])->orderBy('sort_order')->get();
        $users = User::where('role', 'customer')->orderBy('name')->get();
        return view('admin.packages.index', compact('packages', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_name' => 'required|string|max:255',
            'type' => 'required|in:basic,standard,pro,premium,business,custom',
            'price' => 'required|numeric|min:0',
            'speed_mbps' => 'required|integer|min:1',
            'duration' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:255',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);
        
        // Filter empty features
        $features = array_filter($request->input('features', []), function($f) {
            return !empty(trim($f));
        });
        
        Package::create([
            'package_name' => $validated['package_name'],
            'type' => $validated['type'],
            'price' => $validated['price'],
            'speed_mbps' => $validated['speed_mbps'],
            'duration' => $validated['duration'],
            'description' => $validated['description'],
            'features' => $features,
            'is_active' => $request->has('is_active'),
            'is_public' => $request->has('is_public'), // Handle is_public
            'assigned_user_id' => ($validated['type'] === 'custom' && $request->input('assigned_user_id')) ? $request->input('assigned_user_id') : null,
        ]);
        
        return redirect()->route('admin.packages')->with('success', 'Paket berhasil dibuat!');
    }

    public function edit(Package $package)
    {
        return response()->json($package);
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'package_name' => 'required|string|max:255',
            'type' => 'required|in:basic,standard,pro,premium,business,custom',
            'price' => 'required|numeric|min:0',
            'speed_mbps' => 'required|integer|min:1',
            'duration' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string|max:255',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);
        
        // Filter empty features
        $features = array_filter($request->input('features', []), function($f) {
            return !empty(trim($f));
        });
        
        $package->update([
            'package_name' => $validated['package_name'],
            'type' => $validated['type'],
            'price' => $validated['price'],
            'speed_mbps' => $validated['speed_mbps'],
            'duration' => $validated['duration'],
            'description' => $validated['description'],
            'features' => $features,
            'is_active' => $request->has('is_active'),
            // Note: is_public might not be in the edit form yet, handle gracefully if missing?
            // If checkbox is unchecked, it comes as null. verify if field exists in request?
            // Or assume existing logic uses modal without is_public field yet.
            // I'll add 'is_public' checks if request has it.
        ]);

        if ($request->has('is_public_present')) { // hidden input trick?
             $package->update(['is_public' => $request->has('is_public')]);
        }
        
        return redirect()->route('admin.packages')->with('success', 'Paket berhasil diperbarui!');
    }

    public function destroy(Package $package)
    {
        // Check if package has ANY services
        if ($package->services()->exists()) {
            return response()->json([
                'success' => false, 
                'message' => 'Tidak dapat menghapus paket yang memiliki layanan aktif. Silakan hapus layanan terlebih dahulu.'
            ], 400);
        }
        
        $package->delete();
        return response()->json(['success' => true, 'message' => 'Paket berhasil dihapus!']);
    }

    public function togglePublic(Package $package)
    {
        $package->is_public = !$package->is_public;
        $package->save();

        return response()->json([
            'success' => true, 
            'message' => 'Visibilitas paket diperbarui.',
            'is_public' => $package->is_public
        ]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'exists:internet_packages,id',
        ]);

        foreach ($request->order as $index => $id) {
            Package::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
