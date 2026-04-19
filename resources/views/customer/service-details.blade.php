@extends('layouts.app')

@section('title', 'Detail Layanan - Netify')

@section('content')
<div class="customer-service">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-box-seam"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Detail Layanan</h1>
            <p class="cust-page-header-sub">Informasi lengkap mengenai paket dan layanan internet Anda</p>
        </div>
    </div>

    @if($activeService)
        <div class="service-layout">
            <!-- MAIN SERVICE CARD -->
            <div class="service-card main">
                <div class="service-header">
                    <div class="service-identity">
                        <span class="service-label">Paket Saat Ini</span>
                        <h2 class="service-name">{{ $activeService->package->package_name ?? 'Custom Package' }}</h2>
                    </div>
                    <div class="service-status active">
                        <i class="bi bi-check-circle-fill"></i> Aktif
                    </div>
                </div>

                <div class="service-speed-display">
                    <div class="speed-item">
                        <span class="speed-value">{{ $activeService->package->speed_mbps ?? 0 }}</span>
                        <div class="speed-meta">
                            <span class="speed-unit">Mbps</span>
                            <span class="speed-label">Kecepatan Download</span>
                        </div>
                    </div>
                    <div class="speed-divider"></div>
                    <div class="speed-item">
                        <span class="speed-value">{{ ceil(($activeService->package->speed_mbps ?? 0) / 2) }}</span>
                        <div class="speed-meta">
                            <span class="speed-unit">Mbps</span>
                            <span class="speed-label">Kecepatan Upload</span>
                        </div>
                    </div>
                </div>

                <div class="service-dates">
                    <div class="date-item">
                        <i class="bi bi-calendar-check"></i>
                        <div class="date-info">
                            <span class="label">Tanggal Aktivasi</span>
                            <span class="value">{{ \Carbon\Carbon::parse($activeService->created_at)->format('d F Y') }}</span>
                        </div>
                    </div>
                    <div class="date-item">
                        <i class="bi bi-calendar-event"></i>
                        <div class="date-info">
                            <span class="label">Perpanjangan Berikutnya</span>
                            <span class="value">{{ \Carbon\Carbon::parse($activeService->next_billing_date)->format('d F Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FEATURES & COST -->
            <div class="service-grid">
                <div class="info-card">
                    <h3><i class="bi bi-star"></i> Fitur Paket</h3>
                    <ul class="feature-list">
                        @if ($activeService->package && $activeService->package->features)
                            @foreach ($activeService->package->features as $feature)
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        @else
                            <li><i class="bi bi-check-circle-fill"></i> Internet Unlimited</li>
                            <li><i class="bi bi-check-circle-fill"></i> Support 24/7</li>
                        @endif
                    </ul>
                </div>

                <div class="info-card">
                    <h3><i class="bi bi-wallet2"></i> Informasi Tagihan</h3>
                    <div class="billing-info">
                        <div class="price-display">
                            <span class="currency">Rp</span>
                            <span class="amount">{{ number_format($activeService->package->price ?? $activeService->monthly_fee, 0, ',', '.') }}</span>
                            <span class="period">/bulan</span>
                        </div>
                        <p class="billing-note">Tagihan dibuat setiap tanggal {{ \Carbon\Carbon::parse($activeService->created_at)->format('d') }}</p>
                        <div class="billing-actions">
                            <a href="{{ route('customer.billing') }}" class="btn-outline w-100">
                                <i class="bi bi-receipt"></i> Lihat Tagihan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CONNECTION INFO -->
            <div class="info-card full-width">
                <h3><i class="bi bi-router"></i> Informasi Teknis</h3>
                <div class="tech-grid">
                    <div class="tech-item">
                        <span class="label">IP Address</span>
                        <span class="value">192.168.100.15 (Dynamic)</span>
                    </div>
                    <div class="tech-item">
                        <span class="label">MAC Address</span>
                        <span class="value">00:1B:44:11:3A:B7</span>
                    </div>
                    <div class="tech-item">
                        <span class="label">Gateway</span>
                        <span class="value">192.168.100.1</span>
                    </div>
                    <div class="tech-item">
                        <span class="label">DNS Primary</span>
                        <span class="value">8.8.8.8</span>
                    </div>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('packages.list') }}" class="btn-primary">
                    <i class="bi bi-arrow-up-circle"></i> Upgrade Paket
                </a>
                <button class="btn-outline danger">
                    <i class="bi bi-x-circle"></i> Berhenti Berlangganan
                </button>
            </div>
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-wifi-off"></i>
            </div>
            <h3>Tidak Ada Layanan Aktif</h3>
            <p>Anda belum berlangganan paket internet apapun saat ini.</p>
            <a href="{{ route('packages.list') }}" class="btn-primary mt-3">
                <i class="bi bi-cart"></i> Pilih Paket
            </a>
        </div>
    @endif
</div>

<style>
    .customer-service {
        width: 100%;
        padding: 0 0 20px 50px;
    }



    .service-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.05), rgba(79, 156, 255, 0.05));
        border: 1px solid rgba(79, 156, 255, 0.2);
        border-radius: 24px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .service-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .service-label {
        color: #4f9cff;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .service-name {
        font-size: 32px;
        color: white;
        margin: 5px 0 0;
        font-weight: 700;
    }

    .service-status {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    .service-status.active {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
    }

    .service-speed-display {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
        margin-bottom: 40px;
    }

    .speed-item {
        text-align: center;
    }

    .speed-value {
        font-size: 56px;
        font-weight: 800;
        color: white;
        line-height: 1;
        background: linear-gradient(135deg, white, #cbd5e1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .speed-meta {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .speed-unit {
        font-size: 20px;
        color: #9ca3af;
        font-weight: 600;
    }

    .speed-label {
        font-size: 14px;
        color: #6b7280;
        margin-top: 4px;
    }

    .speed-divider {
        width: 1px;
        height: 60px;
        background: rgba(255, 255, 255, 0.1);
    }

    .service-dates {
        display: flex;
        justify-content: space-around;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 16px;
        padding: 20px;
    }

    .date-item {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .date-item i {
        font-size: 24px;
        color: #4f9cff;
        background: rgba(79, 156, 255, 0.1);
        padding: 10px;
        border-radius: 12px;
    }

    .date-info {
        display: flex;
        flex-direction: column;
    }

    .date-info .label {
        color: #9ca3af;
        font-size: 13px;
    }

    .date-info .value {
        color: white;
        font-weight: 600;
        font-size: 15px;
    }

    .service-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .service-grid {
            grid-template-columns: 1fr;
        }
    }

    .info-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 25px;
    }

    .info-card h3 {
        font-size: 18px;
        color: white;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    .info-card h3 i {
        color: #4f9cff;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .feature-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #cbd5e1;
        margin-bottom: 12px;
        font-size: 15px;
    }

    .feature-list li i {
        color: #10b981;
    }

    .price-display {
        text-align: center;
        margin-bottom: 15px;
    }

    .price-display .currency {
        color: #9ca3af;
        font-size: 18px;
    }

    .price-display .amount {
        font-size: 32px;
        color: white;
        font-weight: 700;
    }

    .price-display .period {
        color: #9ca3af;
    }

    .billing-note {
        text-align: center;
        color: #9ca3af;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .tech-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .tech-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
        background: rgba(255, 255, 255, 0.02);
        padding: 15px;
        border-radius: 12px;
    }

    .tech-item .label {
        color: #9ca3af;
        font-size: 12px;
        text-transform: uppercase;
    }

    .tech-item .value {
        color: white;
        font-family: monospace;
        font-size: 15px;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
    }

    .btn-outline.danger {
        border-color: rgba(239, 68, 68, 0.5);
        color: #ef4444;
    }

    .btn-outline.danger:hover {
        background: rgba(239, 68, 68, 0.1);
    }
</style>
@endsection
