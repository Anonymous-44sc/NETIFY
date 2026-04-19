<div class="admin-sidebar">
    <!-- Logo -->
    <div class="text-center py-4" style="border-bottom: 1px solid rgba(80, 140, 255, 0.1);">
        <div class="d-flex align-items-center justify-content-center gap-2">
            <img src="{{ asset('img/Netify-logo.png') }}" alt="Logo" style="height: 32px;">
            <span class="fw-bold fs-5" style="background: linear-gradient(135deg, #93b8ff, #22d3ee); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: 0.05em;">
                NETIFY
            </span>
        </div>
        <div class="mt-2" style="color: rgba(140, 160, 200, 0.5); font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase;">Admin Panel</div>
    </div>

    <!-- Menu -->
    <nav class="py-4">
        <ul class="list-unstyled px-3">
            <li class="mb-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="mb-2">
                <a href="{{ route('admin.users') }}"
                    class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Pengguna</span>
                    <span class="ms-auto badge" style="background: rgba(51, 65, 85, 0.5); color: rgba(148, 163, 184, 0.9);">{{ App\Models\User::where('role', 'customer')->count() }}</span>
                </a>
            </li>

            <!-- Manajemen Layanan Dropdown -->
            <li class="mb-2">
                <a href="#serviceSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('admin.packages*') || request()->routeIs('admin.services*') ? 'true' : 'false' }}" 
                   class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link dropdown-toggle-link {{ request()->routeIs('admin.packages*') || request()->routeIs('admin.services*') ? 'active' : '' }}">
                    <i class="bi bi-hdd-network"></i>
                    <span>Manajemen Layanan</span>
                    <i class="bi bi-chevron-down ms-auto" style="font-size: 0.8em; transition: transform 0.3s;"></i>
                </a>
                <ul class="collapse list-unstyled ps-4 mt-1 {{ request()->routeIs('admin.packages*') || request()->routeIs('admin.services*') ? 'show' : '' }}" id="serviceSubmenu">
                    <li class="mb-1">
                        <a href="{{ route('admin.packages') }}" class="d-flex align-items-center gap-2 px-3 py-2 rounded text-white-50 text-decoration-none sidebar-sublink {{ request()->routeIs('admin.packages*') ? 'active' : '' }}">
                            <i class="bi bi-wifi small"></i>
                            <span>Paket Internet</span>
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="{{ route('admin.services') }}" class="d-flex align-items-center gap-2 px-3 py-2 rounded text-white-50 text-decoration-none sidebar-sublink {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                            <i class="bi bi-gear small"></i>
                            <span>Layanan Tambahan</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- Manajemen Konten Dropdown -->
            <li class="mb-2">
                <a href="#contentSubmenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('admin.articles*') || request()->routeIs('admin.galleries*') ? 'true' : 'false' }}" 
                   class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link dropdown-toggle-link {{ request()->routeIs('admin.articles*') || request()->routeIs('admin.galleries*') ? 'active' : '' }}">
                    <i class="bi bi-collection"></i>
                    <span>Manajemen Konten</span>
                    <i class="bi bi-chevron-down ms-auto" style="font-size: 0.8em; transition: transform 0.3s;"></i>
                </a>
                <ul class="collapse list-unstyled ps-4 mt-1 {{ request()->routeIs('admin.articles*') || request()->routeIs('admin.galleries*') ? 'show' : '' }}" id="contentSubmenu">
                    <li class="mb-1">
                        <a href="{{ route('admin.articles.index') }}" class="d-flex align-items-center gap-2 px-3 py-2 rounded text-white-50 text-decoration-none sidebar-sublink {{ request()->routeIs('admin.articles*') ? 'active' : '' }}">
                            <i class="bi bi-journal-text small"></i>
                            <span>Artikel & Berita</span>
                        </a>
                    </li>
                    <li class="mb-1">
                        <a href="{{ route('admin.galleries.index') }}" class="d-flex align-items-center gap-2 px-3 py-2 rounded text-white-50 text-decoration-none sidebar-sublink {{ request()->routeIs('admin.galleries*') ? 'active' : '' }}">
                            <i class="bi bi-images small"></i>
                            <span>Galeri Foto</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="mb-2">
                <a href="{{ route('admin.transactions') }}"
                    class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link {{ request()->routeIs('admin.transactions*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>
                    <span>Transaksi</span>
                    <span class="ms-auto badge" style="background: rgba(51, 65, 85, 0.5); color: rgba(148, 163, 184, 0.9);">{{ App\Models\Transaction::count() }}</span>
                </a>
            </li>

            <li class="mb-2">
                <a href="{{ route('admin.promo_history') }}"
                    class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link {{ request()->routeIs('admin.promo_history') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated"></i>
                    <span>Riwayat Promo</span>
                </a>
            </li>

            <li class="mb-2">
                <a href="{{ route('admin.support.tickets') }}"
                    class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link {{ request()->routeIs('admin.support*') ? 'active' : '' }}">
                    <i class="bi bi-headset"></i>
                    <span>Tiket Dukungan</span>
                    <span class="ms-auto badge" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.4);">{{ App\Models\SupportTicket::where('status', 'open')->count() }}</span>
                </a>
            </li>

            <li class="mt-5 pt-4" style="border-top: 1px solid rgba(59, 130, 246, 0.15);">
                <a href="{{ route('home') }}"
                    class="d-flex align-items-center gap-3 px-3 py-3 rounded text-white text-decoration-none sidebar-link">
                    <i class="bi bi-house"></i>
                    <span>Kembali ke Situs</span>
                </a>
            </li>

            <li>
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="d-flex align-items-center gap-3 px-3 py-3 rounded text-decoration-none sidebar-link" style="color: #f87171;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>
        </ul>
    </nav>
</div>
