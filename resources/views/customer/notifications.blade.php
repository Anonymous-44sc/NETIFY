@extends('layouts.app')

@section('title', 'Notifikasi - Netify')

@section('content')
<div class="customer-notifications">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-bell"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Notifikasi</h1>
            <p class="cust-page-header-sub">Pembaruan penting mengenai akun dan layanan Anda</p>
        </div>
        @if($notifications->where('read_at', null)->count() > 0)
            <form action="{{ route('customer.notifications.read-all') }}" method="POST" style="margin-left:auto;">
                @csrf
                <button type="submit" class="btn-outline small">
                    <i class="bi bi-check-all"></i> Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="notifications-list">
        @forelse($notifications as $notification)
            @php
                $type = $notification->data['type'] ?? 'info';
                $title = $notification->data['title'] ?? 'Notifikasi';
                $message = $notification->data['message'] ?? '';
                $url = $notification->data['url'] ?? '#';
                
                // Map type to icon and color class
                $iconMap = [
                    'ticket'  => ['icon' => 'bi-chat-left-text-fill', 'class' => 'primary'],
                    'payment' => ['icon' => 'bi-check-circle-fill',   'class' => 'success'],
                    'warning' => ['icon' => 'bi-exclamation-triangle-fill', 'class' => 'warning'],
                    'info'    => ['icon' => 'bi-info-circle-fill',    'class' => 'info'],
                ];
                $icon = $iconMap[$type]['icon'] ?? 'bi-bell-fill';
                $colorClass = $iconMap[$type]['class'] ?? 'info';
            @endphp
            <a href="{{ $url }}" class="notification-item text-decoration-none {{ is_null($notification->read_at) ? 'unread' : '' }}">
                <div class="notification-icon {{ $colorClass }}">
                    <i class="bi {{ $icon }}"></i>
                </div>
                <div class="notification-content">
                    <div class="notif-header">
                        <h4>{{ $title }}</h4>
                        <span class="time">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    <p>{{ $message }}</p>
                </div>
            </a>
        @empty
            <div class="notification-empty" style="text-align:center; padding:60px 20px;">
                <i class="bi bi-bell-slash" style="font-size:48px; color:#475569; margin-bottom:16px; display:block;"></i>
                <h4 style="color:white; margin-bottom:8px;">Tidak ada notifikasi</h4>
                <p style="color:#94a3b8; font-size:14px;">Semua notifikasi akan muncul di sini ketika tersedia.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div style="margin-top: 20px;">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

<style>
    .customer-notifications {
        width: 100%;
        padding: 0 0 20px 50px;
    }



    .notifications-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .notification-item {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        gap: 20px;
        transition: all 0.3s;
        position: relative;
    }

    .notification-item:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateX(5px);
    }

    .notification-item.unread {
        background: rgba(255, 255, 255, 0.08); /* Slightly lighter for unread */
        border-left: 4px solid #4f9cff;
    }

    .notification-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .notification-icon.success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .notification-icon.warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .notification-icon.info { background: rgba(6, 182, 212, 0.1); color: #06b6d4; }
    .notification-icon.primary { background: rgba(79, 156, 255, 0.1); color: #4f9cff; }

    .notification-content {
        flex: 1;
    }

    .notif-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 5px;
    }

    .notif-header h4 {
        color: white;
        font-size: 16px;
        margin: 0;
        font-weight: 600;
    }

    .time {
        color: #9ca3af;
        font-size: 12px;
    }

    .notification-content p {
        color: #cbd5e1;
        font-size: 14px;
        margin: 0;
        line-height: 1.5;
    }

    .notification-action {
        display: flex;
        align-items: center;
    }

    .btn-icon.small {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        border: none;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .btn-icon.small:hover {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .btn-link {
        color: #4f9cff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-link:hover {
        text-decoration: underline;
    }

    .btn-outline.small {
        border-color: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        background: transparent;
        transition: all 0.2s;
    }

    .btn-outline.small:hover {
        background: rgba(255, 255, 255, 0.1);
    }
</style>
@endsection
