<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\HomeController as CustomerHomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Customer\BillingController as CustomerBillingController;
use App\Http\Controllers\Customer\SupportController as CustomerSupportController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Package;
use App\Models\SupportTicket;
use App\Models\Service;
use App\Models\Bill;
use App\Models\Transaction;
use App\Models\Article;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;
use App\Models\Gallery;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ==============================
// PUBLIC ROUTES (Everyone can access)
// ==============================

// Homepage (Public Landing Page)
// Homepage (Public Landing Page)
Route::get('/', function () {
    $packages = Package::where('is_active', true)->where('is_public', true)->orderBy('sort_order', 'asc')->get();
    $articles = Article::where('is_featured', true)->where(function($query) { $query->whereNull('publish_to')->orWhere('publish_to', '>=', now()->toDateString()); })->latest()->take(12)->get();
    $galleries = Gallery::where('is_active', true)->where('is_featured', true)->latest()->take(6)->get();
    $heroImage = \App\Models\Setting::where('key', 'hero_image')->value('value');
    return view('dashboard', compact('packages', 'articles', 'galleries', 'heroImage')); // PUBLIC landing page
})->name('home');

// Public Dashboard (Same as home) - BISA DIAKSES TANPA LOGIN
Route::get('/dashboard', function () {
    $packages = Package::where('is_active', true)->where('is_public', true)->orderBy('sort_order', 'asc')->get();
    $articles = Article::where('is_featured', true)->where(function($query) { $query->whereNull('publish_to')->orWhere('publish_to', '>=', now()->toDateString()); })->latest()->take(12)->get();
    $galleries = Gallery::where('is_active', true)->where('is_featured', true)->latest()->take(6)->get();
    $heroImage = \App\Models\Setting::where('key', 'hero_image')->value('value');
    return view('dashboard', compact('packages', 'articles', 'galleries', 'heroImage')); // PUBLIC landing page
})->name('dashboard.public');

// Article Detail Route
Route::get('/article/{article:slug}', function (Article $article) {
    if (!$article->isAccessible()) {
        abort(404);
    }
    return view('article', compact('article'));
})->name('article.show');

// Gallery Detail Route
Route::get('/gallery/{gallery:slug}', function (Gallery $gallery) {
    if (!$gallery->is_active) {
        abort(404);
    }
    return view('gallery', compact('gallery'));
})->name('gallery.show');

// Pusat Legal & Bantuan (Publicly Accessible)
Route::get('/legal', function () {
    return view('legal');
})->name('customer.legal');

// Public Contact Page (Accessible without login)
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Dedicated About Us Page
Route::get('/about', function () {
    return view('about');
})->name('about');


// Handle Public Contact Form Submission
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'subject' => 'required|string|max:100',
        'message' => 'required|string|max:2000',
    ]);

    // Here you could store the message in DB or send an email notification
    // For now, we just flash a success message
    return redirect()->route('contact')->with('success', 'Thank you! Your message has been sent successfully. We will get back to you shortly.');
})->name('contact.submit');

// ==============================
// AUTHENTICATION ROUTES
// ==============================

// Show login form
Route::get('/login', function () {
    return view('auth.authentic');
})->name('login');

// Handle login
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt($credentials, $request->remember)) {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        // Check if user has PIN set
        if (!$user->pin) {
            // Legacy user — needs to create PIN first
            $request->session()->regenerate();
            return redirect()->route('set-pin');
        }

        // Verify PIN
        $pin = $request->input('pin', '');
        if (!$pin || !\Illuminate\Support\Facades\Hash::check($pin, $user->pin)) {
            \Illuminate\Support\Facades\Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()
                ->withInput($request->only('email'))
                ->with('pin_error', 'PIN salah! Silakan coba lagi.');
        }

        $request->session()->regenerate();

        // Redirect based on role
        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }
        
        // Customer goes to CUSTOMER HOME sebagai homepage
        return redirect()->route('customer.home');
    }

    return back()->withErrors([
        'email' => 'Invalid credentials.',
    ])->onlyInput('email');
});

// Show register form  
Route::get('/register', function () {
    return view('auth.authentic');
})->name('register');

// Handle registration
Route::post('/register', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'phone' => 'required|string|max:20',
        'nik' => 'required|string|max:20',
        'birth_date' => 'required|date',
        'pin' => 'required|string|size:6',
    ]);

    // Create user with hashed PIN
    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        'phone' => $validated['phone'],
        'nik' => $validated['nik'],
        'birth_date' => $validated['birth_date'],
        'role' => 'customer',
        'pin' => \Illuminate\Support\Facades\Hash::make($validated['pin']),
    ]);

    // Auto login after registration
    \Illuminate\Support\Facades\Auth::login($user);

    // Redirect to CUSTOMER HOME sebagai homepage
    return redirect()->route('customer.home')->with('success', 'Registration successful! Welcome to Netify!');
});

// Logout
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Set PIN page (for legacy users who don't have PIN)
Route::get('/set-pin', function () {
    if (!\Illuminate\Support\Facades\Auth::check()) {
        return redirect()->route('login');
    }
    $user = \Illuminate\Support\Facades\Auth::user();
    if ($user->pin) {
        return redirect($user->role == 'admin' ? route('admin.dashboard') : route('customer.home'));
    }
    return view('auth.set-pin');
})->name('set-pin');

// Handle set PIN
Route::post('/set-pin', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'pin' => 'required|string|size:6',
    ]);
    
    $user = \Illuminate\Support\Facades\Auth::user();
    $user->update([
        'pin' => \Illuminate\Support\Facades\Hash::make($request->pin),
    ]);

    if ($user->role == 'admin') {
        return redirect()->route('admin.dashboard')->with('success', 'PIN berhasil dibuat!');
    }
    return redirect()->route('customer.home')->with('success', 'PIN berhasil dibuat!');
});

// ==============================
// PROTECTED ROUTES (Need Authentication)
// ==============================

// CUSTOMER ROUTES (Only for logged in customers)
Route::middleware(['auth'])->group(function () {
    Route::prefix('customer')->name('customer.')->group(function () {
        // Private Customer Home (HOMEPAGE CUSTOMER)
        Route::get('/home', [CustomerHomeController::class, 'index'])->name('home');
        
        // Customer Profile - Menggunakan Controller
        Route::get('/profile', [CustomerProfileController::class, 'index'])->name('profile');
        Route::put('/profile/update', [CustomerProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/avatar', [CustomerProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
        
        // Email Verification (Demo)
        Route::get('/verify-email', function () {
            if (auth()->user()->email_verified_at) {
                return redirect()->route('customer.home');
            }
            return view('customer.verify-email');
        })->name('verify.show');

        Route::post('/verify-email/send', function () {
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            session(['email_otp' => $otp, 'email_otp_expires' => now()->addMinutes(10)]);
            return redirect()->route('customer.verify.show')
                ->with('otp_sent', true)
                ->with('otp_code', $otp);
        })->name('verify.send');

        Route::post('/verify-email/confirm', function (\Illuminate\Http\Request $request) {
            $inputOtp = implode('', $request->input('otp', []));
            $sessionOtp = session('email_otp');
            $expires = session('email_otp_expires');

            if (!$sessionOtp || !$expires || now()->gt($expires)) {
                return redirect()->route('customer.verify.show')
                    ->with('otp_sent', true)
                    ->with('otp_code', $sessionOtp ?? '------')
                    ->with('otp_error', 'Kode verifikasi sudah kedaluwarsa. Silakan kirim ulang.');
            }

            if ($inputOtp !== $sessionOtp) {
                return redirect()->route('customer.verify.show')
                    ->with('otp_sent', true)
                    ->with('otp_code', $sessionOtp)
                    ->with('otp_error', 'Kode verifikasi salah. Silakan coba lagi.');
            }

            // Success - verify email
            $user = auth()->user();
            $user->email_verified_at = now();
            $user->save();

            session()->forget(['email_otp', 'email_otp_expires']);

            return redirect()->route('customer.verify.show')
                ->with('verified_success', true);
        })->name('verify.confirm');
        // Customer PIN change
        Route::put('/profile/pin', function (\Illuminate\Http\Request $request) {
            $request->validate([
                'current_pin' => 'required|string|size:6',
                'new_pin' => 'required|string|size:6',
            ]);

            $user = auth()->user();

            if (!$user->pin || !\Illuminate\Support\Facades\Hash::check($request->current_pin, $user->pin)) {
                return back()->with('pin_error', 'PIN saat ini salah!');
            }

            $user->update([
                'pin' => \Illuminate\Support\Facades\Hash::make($request->new_pin),
            ]);

            return back()->with('pin_success', 'PIN berhasil diubah!');
        })->name('profile.pin');

        // Customer Password Change
        Route::put('/profile/password', function (\Illuminate\Http\Request $request) {
            $request->validate([
                'current_password' => 'required',
                'new_password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                    'regex:/[A-Z]/',      // Uppercase
                    'regex:/[0-9]/',      // Number
                    'regex:/[!@#$%^&*(),.?":{}|<>]/', // Special character
                ],
            ], [
                'new_password.regex' => 'Password baru harus memiliki huruf besar, angka, dan karakter spesial.',
            ]);

            $user = auth()->user();

            if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah!']);
            }

            $user->update([
                'password' => \Illuminate\Support\Facades\Hash::make($request->new_password),
            ]);

            return back()->with('password_success', 'Password berhasil diubah!');
        })->name('profile.password');

        // Customer Custom Package — Build & Pay flow
        Route::post('/package/custom/checkout', [App\Http\Controllers\Customer\PackageRequestController::class, 'checkout'])->name('custom.checkout');
        Route::get('/package/custom/{packageRequest}/pay', [App\Http\Controllers\Customer\PackageRequestController::class, 'showCheckout'])->name('custom.pay');
        Route::post('/package/custom/pay', [App\Http\Controllers\Customer\PackageRequestController::class, 'processPayment'])->name('custom.pay.process');
        Route::get('/package/custom/{packageRequest}/ewallet/{paymentMethod}', [App\Http\Controllers\Customer\PackageRequestController::class, 'ewalletPayment'])->name('custom.ewallet');

        // Customer Preferences logic

        // Customer Preferences
        Route::put('/profile/preferences', function (\Illuminate\Http\Request $request) {
            $user = auth()->user();
            
            // Default preferences if not provided (checkboxes unchecked)
            $preferences = [
                'email_notification' => $request->has('preferences.email_notification'),
                'wa_notification' => $request->has('preferences.wa_notification'),
            ];

            $user->update([
                'preferences' => $preferences,
            ]);

            return back()->with('success', 'Preferensi notifikasi berhasil disimpan!');
        })->name('profile.preferences');
        
        // Customer Billing - Route baru untuk billing & payments
        Route::get('/billing', [CustomerBillingController::class, 'index'])->name('billing');
        Route::post('/billing/pay/{bill}', [CustomerBillingController::class, 'pay'])->name('billing.pay');
        Route::get('/billing/history', [CustomerBillingController::class, 'history'])->name('billing.history');

        // Customer Payment Methods
        Route::controller(App\Http\Controllers\Customer\PaymentMethodController::class)->prefix('payment-methods')->name('payment-methods')->group(function () {
            Route::get('/', 'index')->name('');
            Route::post('/', 'store')->name('.store');
            Route::delete('/{paymentMethod}', 'destroy')->name('.destroy');
        });
        
        // Customer Support - Route baru untuk support tickets
        Route::get('/support', [CustomerSupportController::class, 'index'])->name('support');
        Route::post('/support/ticket', [CustomerSupportController::class, 'createTicket'])->name('support.ticket.create');
        Route::get('/support/ticket/{ticket}', [CustomerSupportController::class, 'showTicket'])->name('support.ticket.show');
        Route::post('/support/ticket/{ticket}/reply', [CustomerSupportController::class, 'replyTicket'])->name('support.ticket.reply');
        
        // Message Actions
        Route::patch('/support/message/{message}', [CustomerSupportController::class, 'updateMessage'])->name('support.message.update');
        Route::delete('/support/message/{message}', [CustomerSupportController::class, 'deleteMessage'])->name('support.message.delete');
        
        // Customer Activity - Route baru untuk recent activity
        Route::get('/activity', function () {
            $recentTransactions = auth()->user()->transactions()->latest()->take(20)->get();
            return view('customer.activity', compact('recentTransactions'));
        })->name('activity');
        
        // Network Monitoring - NEW PAGE
        Route::get('/network', function () {
            $user = Auth::user();
            $activeService = $user->activeService;
            return view('customer.network', compact('activeService'));
        })->name('network');
        
        // Data Usage - NEW PAGE dengan data
        Route::get('/usage', function () {
            $user = Auth::user();
            $activeService = $user->activeService;
            return view('customer.usage', compact('activeService'));
        })->name('usage');
        
        // Service Details - NEW PAGE
        Route::get('/service-details', function () {
            $user = Auth::user();
            $activeService = $user->activeService;
            
            if (!$activeService) {
                return redirect()->route('customer.home')->with('error', 'No active service found.');
            }
            
            return view('customer.service-details', compact('activeService'));
        })->name('service.details');
        
        // Package List (for ordering)
        Route::get('/packages', function () {
            $packages = Package::where('is_active', true)->orderBy('sort_order', 'asc')->get();
            return view('customer.packages', compact('packages'));
        })->name('packages.list');
        
        // Promo Code
        Route::post('/promo/apply', [App\Http\Controllers\Customer\PromoController::class, 'apply'])->name('promo.apply');
        Route::post('/promo/clear', [App\Http\Controllers\Customer\PromoController::class, 'clear'])->name('promo.clear');

        // Articles / Berita
        Route::get('/articles', function () {
            $articles = Article::where(function($q) {
                $q->whereNull('publish_to')->orWhere('publish_to', '>=', now()->toDateString());
            })->latest()->get();
            return view('customer.articles', compact('articles'));
        })->name('articles');

        // Checkout & Payment
        Route::get('/checkout/{package}', [App\Http\Controllers\Customer\CheckoutController::class, 'show'])->name('checkout');
        Route::get('/checkout/{package}/ewallet/{paymentMethod}', [App\Http\Controllers\Customer\CheckoutController::class, 'ewalletPayment'])->name('checkout.ewallet');
        Route::post('/checkout/pay', [App\Http\Controllers\Customer\CheckoutController::class, 'processPayment'])->name('checkout.pay');
        
        // Legacy order route (redirect to checkout)
        Route::get('/order/{package}', function (Package $package) {
            return redirect()->route('customer.checkout', $package);
        })->name('package.order');
        
        // Network Settings - Route untuk router settings
        Route::get('/network-settings', function () {
            $user = Auth::user();
            $activeService = $user->activeService;
            return view('customer.network-settings', compact('activeService'));
        })->name('network.settings');

        // Advanced Tools - Route untuk fitur tambahan (Parental, Port, QoS)
        Route::get('/advanced-tools', function () {
            // Note: Data aktif atau konfigurasi advanced bisa diload dari sini
            return view('customer.advanced-tools');
        })->name('advanced.tools');
        
        // Notifications - Route untuk notifikasi
        Route::get('/notifications', function () {
            $notifications = Auth::user()->notifications()->latest()->paginate(20);
            return view('customer.notifications', compact('notifications'));
        })->name('notifications');

        // Transaction History
        Route::get('/transactions', [App\Http\Controllers\Customer\TransactionController::class, 'index'])->name('transactions');

        // Mark all notifications as read
        Route::post('/notifications/read-all', function () {
            Auth::user()->unreadNotifications->markAsRead();
            return back();
        })->name('notifications.read-all');
    });
});

// ADMIN ROUTES (Only for logged in admins)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        // Admin Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/hero-image', [AdminDashboardController::class, 'updateHeroImage'])->name('hero.image.update');
        
        // Quick Actions (Sidebar Features)
        Route::get('/broadcast', function () {
            return view('admin.broadcast.index');
        })->name('broadcast');
        
        Route::get('/export/users', [App\Http\Controllers\Admin\ExportController::class, 'exportUsers'])->name('export.users');
        Route::get('/export/transactions', [App\Http\Controllers\Admin\ExportController::class, 'exportTransactions'])->name('export.transactions');
        
        Route::get('/verification', function () {
            return view('admin.verification.index');
        })->name('verification');
        
        // Customers Management
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        
        // Packages Management
        // Packages Management
        Route::prefix('packages')->name('packages')->group(function () {
            Route::get('/', [PackageController::class, 'index'])->name('');
            Route::post('/', [PackageController::class, 'store'])->name('.store');
            Route::get('/{package}/edit', [PackageController::class, 'edit'])->name('.edit');
            Route::put('/{package}', [PackageController::class, 'update'])->name('.update');
            Route::delete('/{package}', [PackageController::class, 'destroy'])->name('.destroy');
            Route::post('/{package}/toggle-public', [PackageController::class, 'togglePublic'])->name('.toggle-public');
            Route::post('/reorder', [PackageController::class, 'reorder'])->name('.reorder');
        });

        // Articles Management
        Route::post('/articles/{article}/toggle-featured', [ArticleController::class, 'toggleFeatured'])->name('articles.toggle-featured');
        Route::resource('articles', ArticleController::class);

        // Galleries Management
        Route::post('/galleries/{gallery}/toggle-featured', [GalleryController::class, 'toggleFeatured'])->name('galleries.toggle-featured');
        Route::resource('galleries', GalleryController::class);
        
        // Services Management
        Route::get('/services', function () {
            $services = \App\Models\Service::with(['user', 'package'])
                ->latest()
                ->paginate(7);
            $users = \App\Models\User::where('role', 'customer')->orderBy('name')->get();
            $packages = \App\Models\Package::where('is_active', true)->get();
            return view('admin.services.index', compact('services', 'users', 'packages'));
        })->name('services');
        
        Route::post('/services/{service}/approve', function (\App\Models\Service $service) {
            $package = $service->package;
            $startDate = now();
            $endDate = now()->addDays($package->duration ?? 30);
            
            $service->update([
                'status' => 'active',
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);
            
            return redirect()->route('admin.services')->with('success', 'Service activated successfully!');
        })->name('services.approve');
        
        Route::post('/services/{service}/suspend', function (\App\Models\Service $service) {
            $service->update(['status' => 'suspended']);
            return redirect()->route('admin.services')->with('success', 'Service suspended.');
        })->name('services.suspend');
        
        Route::post('/services/{service}/cancel', function (\App\Models\Service $service) {
            $service->update(['status' => 'cancelled']);
            return redirect()->route('admin.services')->with('success', 'Service cancelled.');
        })->name('services.cancel');
        
        Route::delete('/services/{service}', function (\App\Models\Service $service) {
            $service->delete();
            return response()->json(['success' => true]);
        })->name('services.destroy');
        
        // Bills Management
        Route::get('/bills', function () {
            $bills = \App\Models\Bill::with(['service.user'])->get();
            return view('admin.bills.index', compact('bills'));
        })->name('bills');
        
        // Transactions
        Route::get('/transactions', [App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions');

        // Promo History
        Route::get('/promo-history', [App\Http\Controllers\Admin\PromoHistoryController::class, 'index'])->name('promo_history');
        
        // Support Tickets
        Route::controller(App\Http\Controllers\Admin\SupportController::class)->group(function () {
            Route::get('/support-tickets', 'index')->name('support.tickets');
            Route::get('/support-tickets/{ticket}', 'show')->name('support.tickets.show');
            Route::post('/support-tickets/{ticket}/reply', 'reply')->name('support.tickets.reply');
            Route::post('/support-tickets/{ticket}/close', 'close')->name('support.tickets.close');
            
            // Message Actions
            Route::patch('/support-messages/{message}', 'updateMessage')->name('support.messages.update');
            Route::delete('/support-messages/{message}', 'deleteMessage')->name('support.messages.delete');
        });
        
        // Profile & Settings
        Route::get('/profile', function () {
            return view('admin.profile');
        })->name('profile');
        
        Route::get('/settings', function () {
            return view('admin.settings');
        })->name('settings');
    });
});

// Smart Home Redirect - berdasarkan role user
Route::get('/home', function () {
    if (Auth::check()) {
        if (Auth::user()->role == 'customer') {
            return redirect()->route('customer.home');
        } elseif (Auth::user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }
    }
    return redirect()->route('home'); // Redirect ke public home jika belum login
})->name('home.redirect');

// ==============================
// FALLBACK ROUTE (404)
// ==============================
Route::fallback(function () {
    return view('errors.404');
});