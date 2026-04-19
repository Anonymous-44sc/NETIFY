@php
    $currentRoute = Route::currentRouteName();
@endphp

<!-- Mobile Toggle Button -->
<button class="csb-toggle" id="csbToggle">
    <i class="bi bi-list"></i>
</button>

<!-- Sidebar Overlay (mobile) -->
<div class="csb-overlay" id="csbOverlay"></div>

<!-- Customer Sidebar -->
<aside class="csb-sidebar" id="csbSidebar">
    <!-- Brand -->
    <div class="csb-brand">
        <a href="{{ route('customer.home') }}" class="csb-brand-link">
            <img src="{{ asset('img/Netify-logo-white.png') }}" alt="Netify" class="csb-brand-logo">
            <span class="csb-brand-text">NETIFY</span>
        </a>
    </div>

    <!-- Main Navigation -->
    <nav class="csb-nav">
        <div class="csb-nav-label">Menu</div>

        <a href="{{ route('customer.home') }}" class="csb-nav-item {{ $currentRoute == 'customer.home' ? 'active' : '' }}">
            <i class="bi bi-house-door"></i>
            <span>Beranda</span>
        </a>

        <a href="{{ route('customer.packages.list') }}" class="csb-nav-item {{ $currentRoute == 'customer.packages.list' ? 'active' : '' }}">
            <i class="bi bi-wifi"></i>
            <span>Paket Internet</span>
        </a>

        <a href="{{ route('customer.network') }}" class="csb-nav-item {{ $currentRoute == 'customer.network' ? 'active' : '' }}">
            <i class="bi bi-activity"></i>
            <span>Status Jaringan</span>
        </a>

        <a href="{{ route('customer.usage') }}" class="csb-nav-item {{ $currentRoute == 'customer.usage' ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i>
            <span>Penggunaan Data</span>
        </a>

        <a href="{{ route('customer.network.settings') }}" class="csb-nav-item {{ $currentRoute == 'customer.network.settings' ? 'active' : '' }}">
            <i class="bi bi-router"></i>
            <span>Pengaturan Router</span>
        </a>

        <a href="{{ route('customer.advanced.tools') }}" class="csb-nav-item {{ $currentRoute == 'customer.advanced.tools' ? 'active' : '' }}">
            <i class="bi bi-tools"></i>
            <span>Alat Lanjutan</span>
        </a>

        <a href="{{ route('customer.articles') }}" class="csb-nav-item {{ $currentRoute == 'customer.articles' ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i>
            <span>Berita & Promo</span>
        </a>
    </nav>

    <!-- Bottom Section -->
    <div class="csb-bottom">
        <div class="csb-nav-label">Lainnya</div>

        <a href="{{ route('customer.support') }}" class="csb-nav-item {{ Str::startsWith($currentRoute, 'customer.support') ? 'active' : '' }}">
            <i class="bi bi-headset"></i>
            <span>Pusat Bantuan</span>
        </a>

        <a href="{{ route('customer.transactions') }}" class="csb-nav-item {{ $currentRoute == 'customer.transactions' ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Transaksi</span>
        </a>

        <!-- Divider -->
        <div class="csb-divider"></div>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST" class="csb-logout-form">
            @csrf
            <button type="submit" class="csb-nav-item csb-logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>

<!-- FAB (Floating Action Button) -->
<div class="csb-fab-container" id="csbFab">
    <button class="csb-fab-btn" id="csbFabBtn" title="Menu Cepat">
        <i class="bi bi-plus-lg"></i>
    </button>
    <div class="csb-fab-menu" id="csbFabMenu">
        <a href="{{ route('customer.billing') }}" class="csb-fab-item">
            <span class="csb-fab-label">Tagihan & Pembayaran</span>
            <span class="csb-fab-icon"><i class="bi bi-receipt-cutoff"></i></span>
        </a>
        <a href="{{ route('customer.payment-methods') }}" class="csb-fab-item">
            <span class="csb-fab-label">Metode Pembayaran</span>
            <span class="csb-fab-icon"><i class="bi bi-wallet2"></i></span>
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fabBtn = document.getElementById('csbFabBtn');
    const fabMenu = document.getElementById('csbFabMenu');
    const fabContainer = document.getElementById('csbFab');

    if (fabBtn) {
        fabBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            fabContainer.classList.toggle('open');
        });

        document.addEventListener('click', function(e) {
            if (!fabContainer.contains(e.target)) {
                fabContainer.classList.remove('open');
            }
        });
    }
});
</script>
