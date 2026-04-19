@php
    $currentRoute = Route::currentRouteName();
    $showNav = !in_array($currentRoute, ['register']);
    $showBtn = !in_array($currentRoute, ['login','register']);
    
    // Cek login status
    $isLoggedIn = Auth::check();
    $isCustomer = $isLoggedIn && Auth::user()->role == 'customer';
    $isAdmin = $isLoggedIn && Auth::user()->role == 'admin';
    
    // Cek apakah sedang di halaman customer (semua route customer.*)
    $isCustomerPage = $isCustomer && Str::startsWith($currentRoute, 'customer.');
    
    // Tentukan route home berdasarkan user role
    $homeRoute = $isCustomer ? route('customer.home') : 
                 ($isAdmin ? route('admin.dashboard') : route('login'));
    
    // Tentukan apakah sedang di halaman customer home
    $isCustomerHome = $currentRoute == 'customer.home';
    $isPublicDashboard = $currentRoute == 'home' || $currentRoute == 'dashboard.public';
@endphp

@if ($showNav)
    <nav class="navbar">
        <div class="nav-container">

            <!-- LEFT GROUP -->
            <div class="nav-left">
                <a href="{{ $isCustomerPage ? route('dashboard.public') : route('dashboard.public') }}" class="navbar-brand">
                    <img src="{{ asset('img/Netify-logo-white.png') }}" alt="Logo Netify" class="logo-img">
                    <span class="navbar-title">NETIFY</span>
                </a>
            </div>

            <!-- CENTER GROUP -->
            <ul class="nav-menu">
                    <!-- Mobile Profile & Language (Visible Only on Mobile) -->
                    <li class="d-md-none w-100 mb-3" style="border-bottom: 1px dashed rgba(255,255,255,0.1); padding-bottom: 20px;">
                        @if($isLoggedIn)
                            @if($isAdmin)
                                <div class="d-flex align-items-center gap-3 w-100" style="padding: 12px 16px; background: rgba(255,255,255,0.05); border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px;">
                                    <div style="width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #4f9cff, #8b5cf6); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 16px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <div class="d-flex flex-column" style="overflow: hidden; max-width: calc(100% - 60px);">
                                        <span class="fw-bold text-white text-truncate" style="font-size: 15px;">{{ Auth::user()->name }}</span>
                                        <span class="text-secondary" style="font-size: 12px;">Administrator</span>
                                    </div>
                                </div>
                            @elseif($isCustomer)
                                <a href="{{ route('customer.profile') }}" class="d-flex align-items-center gap-3 w-100" style="padding: 12px 16px; text-decoration: none; background: rgba(255,255,255,0.05); border-radius: 12px; margin-bottom: 20px; transition: all 0.3s ease;">
                                    @if(Auth::user()->profile_picture)
                                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover;">
                                    @else
                                        <div style="width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #4f9cff, #8b5cf6); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 16px;">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="d-flex flex-column" style="overflow: hidden; max-width: calc(100% - 60px);">
                                        <span class="fw-bold text-white text-truncate" style="font-size: 15px;">{{ Auth::user()->name }}</span>
                                        <span class="text-secondary" style="font-size: 12px;">Profil Saya</span>
                                    </div>
                                </a>
                            @endif
                        @endif

                        <!-- Mobile Language Selection -->
                        <div class="px-2">
                            <span class="text-secondary small d-block mb-3" style="font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px;">Ganti Bahasa</span>
                            <div class="d-flex gap-2 pb-2" style="overflow-x: auto; scrollbar-width: none;">
                                <style> /* Hide scrollbar for webkit */ .d-flex::-webkit-scrollbar { display: none; } </style>
                                <button onclick="setLanguage('id', 'id', 'ID')" class="btn btn-sm m-0" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 8px 14px;">
                                    <img src="https://flagcdn.com/w20/id.png" width="18" class="rounded-1"> ID
                                </button>
                                <button onclick="setLanguage('en', 'gb', 'EN')" class="btn btn-sm m-0" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 8px 14px;">
                                    <img src="https://flagcdn.com/w20/gb.png" width="18" class="rounded-1"> EN
                                </button>
                                <button onclick="setLanguage('ru', 'ru', 'RU')" class="btn btn-sm m-0" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 8px 14px;">
                                    <img src="https://flagcdn.com/w20/ru.png" width="18" class="rounded-1"> RU
                                </button>
                                <button onclick="setLanguage('de', 'de', 'DE')" class="btn btn-sm m-0" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 8px 14px;">
                                    <img src="https://flagcdn.com/w20/de.png" width="18" class="rounded-1"> DE
                                </button>
                                <button onclick="setLanguage('fr', 'fr', 'FR')" class="btn btn-sm m-0" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 8px 14px;">
                                    <img src="https://flagcdn.com/w20/fr.png" width="18" class="rounded-1"> FR
                                </button>
                                <button onclick="setLanguage('ar', 'sa', 'AR')" class="btn btn-sm m-0" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 8px 14px;">
                                    <img src="https://flagcdn.com/w20/sa.png" width="18" class="rounded-1"> AR
                                </button>
                                <button onclick="setLanguage('zh-CN', 'cn', 'ZH')" class="btn btn-sm m-0" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 8px 14px;">
                                    <img src="https://flagcdn.com/w20/cn.png" width="18" class="rounded-1"> ZH
                                </button>
                            </div>
                        </div>
                    </li>

                    <!-- Home link -->
                    @auth
                        <li><a href="{{ $homeRoute }}">Beranda</a></li>
                    @endauth
                    
                    <!-- Paket: customer → customer packages, public → dashboard #packages -->
                    <li><a href="{{ $isCustomerPage ? route('customer.packages.list') : route('dashboard.public') . '#packages' }}">Paket</a></li>
                    
                    <!-- Artikel, Galeri, Kontak: hidden on customer pages -->
                    @if(!$isCustomerPage)
                        <li><a href="{{ route('dashboard.public') }}#articles">Artikel</a></li>
                        <li><a href="{{ route('dashboard.public') }}#gallery">Galeri</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    @endif
                    
                    <!-- Admin Panel - hanya untuk admin -->
                    @if($isAdmin)
                        <li><a href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                    @endif

                    <!-- Mobile Auth Actions (Visible Only on Mobile) -->
                    <li class="mobile-auth-actions">
                        @if($isLoggedIn)
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-nav-register small" style="width: 100%;">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-nav-login small">Login</a>
                            <a href="{{ route('register') }}" class="btn-nav-register small">Register</a>
                        @endif
                    </li>
                </ul>

            <!-- RIGHT -->
            @if ($showBtn)
                <div class="nav-actions">
                    <!-- TRANSLATOR DROPDOWN -->
                    <div class="profile-dropdown lang-wrap">
                        <button class="profile-trigger lang-trigger" style="padding-left: 14px; padding-right: 14px; height: 40px;">
                            <span class="current-lang fw-bold" style="font-size: 13px;">ID</span>
                            <img src="https://flagcdn.com/w20/id.png" class="current-flag ms-2 rounded-1" width="20" alt="flag">
                            <i class="bi bi-chevron-down ms-2" style="font-size: 10px;"></i>
                        </button>
                        
                        <div class="profile-dropdown-menu lang-dropdown-menu" style="width: 170px; right: 0;">
                            <a href="javascript:void(0)" onclick="setLanguage('id', 'id', 'ID')" class="dropdown-item d-flex justify-content-between">
                                <span>Indonesian</span> <img src="https://flagcdn.com/w20/id.png" width="20" class="rounded-1" alt="ID">
                            </a>
                            <a href="javascript:void(0)" onclick="setLanguage('en', 'gb', 'EN')" class="dropdown-item d-flex justify-content-between">
                                <span>English</span> <img src="https://flagcdn.com/w20/gb.png" width="20" class="rounded-1" alt="GB">
                            </a>
                            <a href="javascript:void(0)" onclick="setLanguage('ru', 'ru', 'RU')" class="dropdown-item d-flex justify-content-between">
                                <span>Russian</span> <img src="https://flagcdn.com/w20/ru.png" width="20" class="rounded-1" alt="RU">
                            </a>
                            <a href="javascript:void(0)" onclick="setLanguage('de', 'de', 'DE')" class="dropdown-item d-flex justify-content-between">
                                <span>German</span> <img src="https://flagcdn.com/w20/de.png" width="20" class="rounded-1" alt="DE">
                            </a>
                            <a href="javascript:void(0)" onclick="setLanguage('fr', 'fr', 'FR')" class="dropdown-item d-flex justify-content-between">
                                <span>French</span> <img src="https://flagcdn.com/w20/fr.png" width="20" class="rounded-1" alt="FR">
                            </a>
                            <a href="javascript:void(0)" onclick="setLanguage('ar', 'sa', 'AR')" class="dropdown-item d-flex justify-content-between">
                                <span>Arab</span> <img src="https://flagcdn.com/w20/sa.png" width="20" class="rounded-1" alt="SA">
                            </a>
                            <a href="javascript:void(0)" onclick="setLanguage('zh-CN', 'cn', 'ZH')" class="dropdown-item d-flex justify-content-between">
                                <span>Mandarin</span> <img src="https://flagcdn.com/w20/cn.png" width="20" class="rounded-1" alt="CN">
                            </a>
                        </div>
                    </div>

                    @if($isLoggedIn)
                        {{-- NOTIFICATION BELL for customers --}}
                        @if($isCustomer)
                        <div class="notif-bell-wrap">
                            <button class="notif-bell-btn" id="notifBellBtn">
                                <i class="bi bi-bell"></i>
                                @if(auth()->user()->unreadNotifications->count() > 0)
                                    <span class="notif-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                                @endif
                            </button>
                            <div class="notif-dropdown" id="notifDropdown">
                                <div class="notif-dropdown-header">
                                    <span>Notifikasi</span>
                                    @if(auth()->user()->unreadNotifications->count() > 0)
                                        <form action="{{ route('customer.notifications.read-all') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="notif-mark-read">Tandai dibaca</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="notif-dropdown-body">
                                    @forelse(auth()->user()->notifications->take(8) as $notification)
                                        <a href="{{ $notification->data['url'] ?? '#' }}" class="notif-item {{ is_null($notification->read_at) ? 'notif-unread' : '' }}">
                                            <div class="notif-item-icon {{ $notification->data['type'] ?? 'info' }}">
                                                @if(($notification->data['type'] ?? '') === 'payment')
                                                    <i class="bi bi-wallet2"></i>
                                                @elseif(($notification->data['type'] ?? '') === 'ticket')
                                                    <i class="bi bi-envelope-fill"></i>
                                                @else
                                                    <i class="bi bi-bell-fill"></i>
                                                @endif
                                            </div>
                                            <div class="notif-item-content">
                                                <div class="notif-item-title">{{ $notification->data['title'] }}</div>
                                                <div class="notif-item-msg">{{ $notification->data['message'] }}</div>
                                                <div class="notif-item-time">{{ \Carbon\Carbon::parse($notification->data['created_at'])->diffForHumans() }}</div>
                                            </div>
                                            @if(is_null($notification->read_at))
                                                <span class="notif-unread-dot"></span>
                                            @endif
                                        </a>
                                    @empty
                                        <div class="notif-empty">
                                            <i class="bi bi-bell-slash"></i>
                                            <span>Tidak ada notifikasi</span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($isCustomer)
                        {{-- PROFILE DROPDOWN FOR CUSTOMERS --}}
                        <div class="profile-dropdown">
                            <button class="profile-trigger">
                                @if(Auth::user()->profile_picture)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" class="profile-pic">
                                @else
                                    <div class="profile-pic-initial">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <span class="profile-name">{{ Auth::user()->name }}</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            
                            <div class="profile-dropdown-menu">
                                <a href="{{ route('customer.profile') }}" class="dropdown-item">
                                    <i class="bi bi-person"></i>
                                    <span>Profil</span>
                                </a>
                                
                                <div class="dropdown-divider"></div>
                                
                                <form action="{{ route('logout') }}" method="POST" class="dropdown-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item logout-btn">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @elseif($isAdmin)
                        {{-- ADMIN PROFILE DROPDOWN (ONLY LOGOUT) --}}
                        <div class="profile-dropdown">
                            <button class="profile-trigger">
                                <div class="profile-pic-initial" style="width: 32px; height: 32px; font-size: 13px;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="profile-name">{{ Auth::user()->name }}</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            
                            <div class="profile-dropdown-menu">
                                <form action="{{ route('logout') }}" method="POST" class="dropdown-form">
                                    @csrf
                                    <button type="submit" class="dropdown-item logout-btn">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif
                    @else
                        <!-- User is not logged in -->
                        <a href="{{ route('login') }}" class="btn-nav-login">Login</a>
                        <a href="{{ route('register') }}" class="btn-nav-register">Register</a>
                    @endif
                </div>
            @endif

        <!-- HAMBURGER BTN -->
        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="bi bi-list"></i>
        </button>
        </div>
    </nav>

    <!-- Profile Dropdown Styles & Scripts -->
    <style>
        /* Auth Nav Buttons */
        .btn-nav-login, .btn-nav-register {
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Login & Register (Matches Sidebar/Menu Style exactly) */
        .btn-nav-login, .btn-nav-register {
            background-color: transparent;
            color: #cbd5e1;
            border: 1px solid transparent;
        }

        .btn-nav-login:hover, .btn-nav-register:hover {
            background-color: rgba(211, 230, 255, 0.85);
            color: #010024ff;
            transform: translateY(-3px);
        }
        
        .btn-nav-login, .btn-nav-register {
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Mobile Auth Actions hidden by default */
        .mobile-auth-actions {
            display: none;
            width: 100%;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-trigger:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .profile-pic {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-pic-initial {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f9cff, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 500;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-trigger i {
            font-size: 12px;
            transition: transform 0.3s ease;
        }

        .profile-dropdown.active .profile-trigger i {
            transform: rotate(180deg);
        }

        .profile-dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 220px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 8px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .profile-dropdown.active .profile-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .dropdown-item:hover {
            background: rgba(79, 156, 255, 0.1);
            color: #fff;
        }

        .dropdown-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .dropdown-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 8px 0;
        }

        .dropdown-form {
            width: 100%;
        }

        .logout-btn {
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            color: #ef4444;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        /* NOTIFICATION BELL */
        .notif-bell-wrap { position: relative; }
        .notif-bell-btn {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #cbd5e1;
            font-size: 18px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            position: relative;
            transition: all 0.3s;
        }
        .notif-bell-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .notif-badge {
            position: absolute; top: -2px; right: -2px;
            background: #ef4444; color: white;
            font-size: 10px; font-weight: 700;
            min-width: 18px; height: 18px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            padding: 0 4px;
        }

        .notif-dropdown {
            position: absolute; top: calc(100% + 10px); right: 0;
            width: 340px;
            background: rgba(15,23,42,0.97);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.4);
            z-index: 1100;
            opacity: 0; visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
        }
        .notif-bell-wrap.active .notif-dropdown {
            opacity: 1; visibility: visible; transform: translateY(0);
        }

        .notif-dropdown-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .notif-dropdown-header span { color: #f1f5f9; font-weight: 600; font-size: 14px; }
        .notif-mark-read {
            background: none; border: none;
            color: #6366f1; font-size: 12px; cursor: pointer;
        }
        .notif-mark-read:hover { color: #818cf8; }

        .notif-dropdown-body { max-height: 360px; overflow-y: auto; padding: 4px 0; }

        .notif-item {
            display: flex; gap: 12px; padding: 12px 16px;
            text-decoration: none; transition: background 0.2s;
        }
        .notif-item:hover { background: rgba(99,102,241,0.08); }

        .notif-item-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .notif-item-icon.payment { background: rgba(16,185,129,0.15); color: #10b981; }
        .notif-item-icon.ticket { background: rgba(245,158,11,0.15); color: #f59e0b; }
        .notif-item-icon.info { background: rgba(99,102,241,0.15); color: #818cf8; }

        .notif-item-content { flex: 1; min-width: 0; }
        .notif-item-title { color: #e2e8f0; font-weight: 600; font-size: 13px; margin-bottom: 2px; }
        .notif-item-msg { color: #94a3b8; font-size: 12px; line-height: 1.4; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .notif-item-time { color: #475569; font-size: 11px; margin-top: 4px; }

        /* Read vs Unread styles */
        .notif-item { position: relative; }
        .notif-item:not(.notif-unread) { opacity: 0.6; }
        .notif-item.notif-unread { background: rgba(99,102,241,0.04); }
        .notif-unread-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #6366f1;
            flex-shrink: 0;
            align-self: center;
        }

        .notif-empty {
            display: flex; flex-direction: column; align-items: center;
            padding: 30px 16px; color: #475569; gap: 8px;
        }
        .notif-empty i { font-size: 28px; }
        .notif-empty span { font-size: 13px; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const notifWrap = document.querySelector('.notif-bell-wrap');
            const notifBtn = document.getElementById('notifBellBtn');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const navContainer = document.querySelector('.nav-container');
            const icon = mobileMenuBtn ? mobileMenuBtn.querySelector('i') : null;

            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', function() {
                    navContainer.classList.toggle('mobile-active');
                    if (navContainer.classList.contains('mobile-active')) {
                        icon.classList.remove('bi-list');
                        icon.classList.add('bi-x-lg');
                    } else {
                        icon.classList.remove('bi-x-lg');
                        icon.classList.add('bi-list');
                    }
                });
            }

            // Handle multiple profile triggers (Language and User Profile)
            const profileTriggers = document.querySelectorAll('.profile-trigger');
            profileTriggers.forEach(trigger => {
                trigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    
                    // Find the parent dropdown wrapper
                    const dropdown = this.closest('.profile-dropdown');
                    
                    if (dropdown) {
                        // Close other profile dropdowns
                        document.querySelectorAll('.profile-dropdown').forEach(d => {
                            if (d !== dropdown) d.classList.remove('active');
                        });
                        
                        // Toggle the current one
                        dropdown.classList.toggle('active');
                    }
                    
                    if (notifWrap) notifWrap.classList.remove('active');
                });
            });

            if (notifBtn) {
                notifBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notifWrap.classList.toggle('active');
                    
                    // Close other dropdowns
                    document.querySelectorAll('.profile-dropdown').forEach(d => {
                        d.classList.remove('active');
                    });
                });
            }
                
            // Close all dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                document.querySelectorAll('.profile-dropdown').forEach(dropdown => {
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.remove('active');
                    }
                });
                
                if (notifWrap && !notifWrap.contains(e.target)) {
                    notifWrap.classList.remove('active');
                }
            });
                
            // Close on Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.profile-dropdown').forEach(d => d.classList.remove('active'));
                    if (notifWrap) notifWrap.classList.remove('active');
                }
            });
        });
    </script>
@endif
