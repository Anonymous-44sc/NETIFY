@extends('layouts.app')

@section('title', 'Riwayat Aktivitas - Netify')

@section('content')
<div class="customer-activity">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-clock-history"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Riwayat Aktivitas</h1>
            <p class="cust-page-header-sub">Log aktivitas akun dan transaksi terakhir Anda</p>
        </div>
    </div>

    <!-- ACTIVITY TIMELINE -->
    <div class="activity-container">
        @if($recentTransactions->count() > 0)
            <div class="timeline">
                @foreach($recentTransactions as $transaction)
                    <div class="timeline-item">
                        <div class="timeline-marker {{ $transaction->status == 'success' ? 'success' : 'warning' }}"></div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <span class="timeline-title">Pembayaran Tagihan</span>
                                <span class="timeline-date">{{ $transaction->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="timeline-body">
                                <p>
                                    Pembayaran sebesar <strong>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</strong>
                                    via {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}
                                    <span class="status-badge {{ $transaction->status }}">
                                        {{ $transaction->status == 'success' ? 'Berhasil' : ucfirst($transaction->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Mock System Activities to fill the timeline -->
                <div class="timeline-item">
                    <div class="timeline-marker info"></div>
                    <div class="timeline-content">
                        <div class="timeline-header">
                            <span class="timeline-title">Login Terdeteksi</span>
                            <span class="timeline-date">{{ now()->subHours(2)->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="timeline-body">
                            <p>Login berhasil dari perangkat Windows menggunakan Chrome.</p>
                        </div>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-marker primary"></div>
                    <div class="timeline-content">
                        <div class="timeline-header">
                            <span class="timeline-title">Pembaruan Sistem</span>
                            <span class="timeline-date">{{ now()->subDays(2)->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="timeline-body">
                            <p>Router Anda telah menerima pembaruan firmware otomatis ke v2.4.1.</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-clock"></i>
                </div>
                <h3>Belum Ada Aktivitas</h3>
                <p>Belum ada aktivitas transaksi yang tercatat.</p>
            </div>
        @endif
    </div>
</div>

<style>
    .customer-activity {
        width: 100%;
        padding: 0 0 20px 50px;
    }



    .activity-container {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 40px;
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 9px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: rgba(255, 255, 255, 0.1);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: -34px;
        top: 5px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 4px solid #151521; /* Match background color */
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.1);
    }

    .timeline-marker.success { background: #10b981; box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3); }
    .timeline-marker.warning { background: #f59e0b; box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.3); }
    .timeline-marker.info { background: #06b6d4; box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.3); }
    .timeline-marker.primary { background: #4f9cff; box-shadow: 0 0 0 2px rgba(79, 156, 255, 0.3); }

    .timeline-content {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .timeline-content:hover {
        background: rgba(255, 255, 255, 0.04);
        transform: translateX(5px);
    }

    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .timeline-title {
        color: white;
        font-weight: 600;
        font-size: 16px;
    }

    .timeline-date {
        color: #9ca3af;
        font-size: 13px;
    }

    .timeline-body p {
        color: #cbd5e1;
        margin: 0;
        font-size: 14px;
        line-height: 1.5;
    }

    .status-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        margin-left: 8px;
    }

    .status-badge.success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .status-badge.pending { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .status-badge.failed { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
</style>
@endsection
