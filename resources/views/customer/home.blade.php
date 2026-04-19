@extends('layouts.app')

@section('title', 'Home - Netify Customer')

@section('content')
    <div class="cust-dash">
        <!-- AMBIENT GLOW -->
        <div class="cust-glow cust-glow-1"></div>
        <div class="cust-glow cust-glow-2"></div>

        <!-- Floating Tech Icons -->
        <div class="floating-icons-container">
            <i class="bi bi-wifi float-icon"></i>
            <i class="bi bi-globe2 float-icon"></i>
            <i class="bi bi-hdd-network float-icon"></i>
            <i class="bi bi-diagram-3 float-icon"></i>
            <i class="bi bi-router float-icon"></i>
            <i class="bi bi-broadcast float-icon"></i>
        </div>

        <!-- TOP BAR — Profile & Notifications -->
        <div class="cust-topbar">
            <div class="cust-topbar-right">
                <!-- Notification Bell -->
                <div class="cust-topbar-notif" id="custTopbarNotif">
                    <button class="cust-topbar-bell" id="custTopbarBellBtn">
                        <i class="bi bi-bell"></i>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="cust-topbar-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                        @endif
                    </button>
                    <div class="cust-topbar-notif-dropdown" id="custTopbarNotifDropdown">
                        <div class="cust-topbar-notif-header">
                            <span>Notifikasi</span>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <form action="{{ route('customer.notifications.read-all') }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="cust-topbar-mark-read">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                        <div class="cust-topbar-notif-body">
                            @forelse(auth()->user()->notifications->take(5) as $notification)
                                <a href="{{ $notification->data['url'] ?? '#' }}" class="cust-topbar-notif-item {{ is_null($notification->read_at) ? 'unread' : '' }}">
                                    <div class="cust-topbar-notif-icon {{ $notification->data['type'] ?? 'info' }}">
                                        @if(($notification->data['type'] ?? '') === 'payment')
                                            <i class="bi bi-wallet2"></i>
                                        @elseif(($notification->data['type'] ?? '') === 'ticket')
                                            <i class="bi bi-envelope-fill"></i>
                                        @else
                                            <i class="bi bi-bell-fill"></i>
                                        @endif
                                    </div>
                                    <div class="cust-topbar-notif-content">
                                        <div class="cust-topbar-notif-title">{{ $notification->data['title'] }}</div>
                                        <div class="cust-topbar-notif-msg">{{ $notification->data['message'] }}</div>
                                    </div>
                                </a>
                            @empty
                                <div class="cust-topbar-notif-empty">
                                    <i class="bi bi-bell-slash"></i>
                                    <span>Tidak ada notifikasi</span>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Profile Link -->
                <a href="{{ route('customer.profile') }}" class="cust-topbar-profile">
                    @if(Auth::user()->profile_picture)
                        <img src="{{ asset('storage/' . Auth::user()->profile_picture) }}" alt="Profile" class="cust-topbar-avatar">
                    @else
                        <div class="cust-topbar-avatar-initial">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                </a>
            </div>
        </div>

        <!-- GREETING SECTION -->
        <div class="cust-greeting reveal">
            <h1 class="cust-greeting-title">
                <span>Halo, </span>
                <span class="cust-name-gradient">{{ $user->name }}!</span>
            </h1>
            <p class="cust-greeting-sub">
                <span class="cust-typing-text"></span><span class="cust-cursor">|</span>
            </p>
        </div>

        <!-- SERVICE STATUS CARD -->
        <div class="cust-service-wrapper reveal">
            @if ($activeService)
                <div class="cust-service-card">
                    <div class="cust-service-left">
                        <div class="cust-service-icon cust-pulse">
                            <i class="bi bi-wifi"></i>
                        </div>
                        <div class="cust-service-info">
                            <h3 class="cust-service-plan">{{ $activeService->package->package_name ?? ($activeService->notes ? 'Custom Package' : 'Paket Aktif') }}</h3>
                            <div class="cust-service-badges">
                                <span class="cust-badge-speed"><i class="bi bi-lightning-charge-fill"></i> {{ $activeService->package->speed_mbps ?? 'Custom' }} Mbps</span>
                                <span class="cust-badge-status active"><i class="bi bi-check-circle-fill"></i> Aktif</span>
                            </div>
                            <p class="cust-service-meta">Tagihan berikutnya: <strong>{{ $nextBillDate ? $nextBillDate->format('d M Y') : now()->addMonth()->format('d M Y') }}</strong></p>
                        </div>
                    </div>
                    <div class="cust-service-right">
                        <div class="cust-meter-label">Penggunaan Data</div>
                        <div class="cust-meter-track">
                            <div class="cust-meter-fill" data-width="{{ $usagePercent }}"></div>
                        </div>
                        <div class="cust-meter-details">
                            <span>{{ $usagePercent }}% digunakan</span>
                            <span>{{ 100 - $usagePercent }}% tersisa</span>
                        </div>
                    </div>
                </div>
            @elseif($hasPendingService)
                <div class="cust-service-card cust-card-pending">
                    <div class="cust-service-left">
                        <div class="cust-service-icon cust-icon-pending">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="cust-service-info">
                            <h3 class="cust-service-plan">Layanan Sedang Diproses</h3>
                            <p class="cust-service-meta">Tim kami sedang memproses permintaan Anda</p>
                        </div>
                    </div>
                    <div class="cust-service-right">
                        <div class="cust-progress-steps">
                            <div class="cust-step done"><i class="bi bi-check"></i><span>Pendaftaran</span></div>
                            <div class="cust-step-line done"></div>
                            <div class="cust-step active"><i class="bi bi-arrow-repeat"></i><span>Verifikasi</span></div>
                            <div class="cust-step-line"></div>
                            <div class="cust-step"><i class="bi bi-tools"></i><span>Instalasi</span></div>
                            <div class="cust-step-line"></div>
                            <div class="cust-step"><i class="bi bi-wifi"></i><span>Aktif</span></div>
                        </div>
                    </div>
                </div>
            @else
                <div class="cust-service-card cust-card-inactive">
                    <div class="cust-service-left">
                        <div class="cust-service-icon cust-icon-inactive">
                            <i class="bi bi-wifi-off"></i>
                        </div>
                        <div class="cust-service-info">
                            <h3 class="cust-service-plan">Belum Ada Layanan Aktif</h3>
                            <p class="cust-service-meta">Mulai perjalanan internet Anda hari ini</p>
                        </div>
                    </div>
                    <div class="cust-service-right">
                        <a href="{{ route('customer.packages.list') }}" class="cust-btn-primary">
                            <i class="bi bi-rocket-takeoff-fill"></i> Lihat Paket
                        </a>
                    </div>
                </div>
            @endif
        </div>


        <!-- STATS ROW -->
        <div class="cust-section-header reveal">
            <h2><i class="bi bi-graph-up-arrow"></i> Statistik Langsung</h2>
            <div class="cust-time-filter">
                <button class="cust-time-btn active">Hari Ini</button>
                <button class="cust-time-btn">Minggu</button>
                <button class="cust-time-btn">Bulan</button>
            </div>
        </div>
        <div class="cust-stats-grid">
            @if ($activeService)
                <div class="cust-stat-card">
                    <div class="cust-stat-top">
                        <span>Kecepatan Saat Ini</span>
                        <i class="bi bi-lightning-charge-fill cust-stat-icon-accent"></i>
                    </div>
                    <div class="cust-stat-value">
                        <span class="cust-counter" data-target="{{ $activeService->package->speed_mbps ?? 0 }}">0</span>
                        <span class="cust-stat-unit">Mbps</span>
                    </div>
                    <div class="cust-stat-trend positive">
                        <i class="bi bi-arrow-up-short"></i> Optimal
                    </div>
                </div>
                <div class="cust-stat-card">
                    <div class="cust-stat-top">
                        <span>Tagihan Bulanan</span>
                        <i class="bi bi-cash-coin cust-stat-icon-green"></i>
                    </div>
                    <div class="cust-stat-value">
                        <span class="cust-stat-currency">Rp</span>
                        <span class="cust-counter" data-target="{{ $activeService->package->price ?? $activeService->monthly_fee }}">0</span>
                    </div>
                    <div class="cust-stat-extra">
                        <div class="cust-stat-progress-track">
                            <div class="cust-stat-progress-fill" data-width="{{ $billingCyclePercent }}"></div>
                        </div>
                        <small>{{ $billingCyclePercent }}% dari siklus tagihan</small>
                    </div>
                </div>
            @else
                <div class="cust-stat-card">
                    <div class="cust-stat-top">
                        <span>Kecepatan Saat Ini</span>
                        <i class="bi bi-wifi-off cust-stat-icon-muted"></i>
                    </div>
                    <div class="cust-stat-value"><span>0</span> <span class="cust-stat-unit">Mbps</span></div>
                    <p class="cust-stat-hint">Tidak ada layanan aktif</p>
                </div>
                <div class="cust-stat-card">
                    <div class="cust-stat-top">
                        <span>Tagihan Bulanan</span>
                        <i class="bi bi-cash cust-stat-icon-muted"></i>
                    </div>
                    <div class="cust-stat-value"><span class="cust-stat-currency">Rp</span> <span>0</span></div>
                    <p class="cust-stat-hint">Tidak ada layanan aktif</p>
                </div>
            @endif

            <div class="cust-stat-card">
                <div class="cust-stat-top">
                    <span>Tagihan Belum Dibayar</span>
                    <i class="bi bi-receipt cust-stat-icon-warn"></i>
                </div>
                <div class="cust-stat-value">
                    <span class="cust-counter" data-target="{{ $unpaidBills->count() }}">0</span>
                </div>
                @if ($unpaidBills->count() > 0)
                    <div class="cust-stat-trend negative"><i class="bi bi-exclamation-triangle-fill"></i> Perlu tindakan</div>
                @else
                    <div class="cust-stat-trend positive"><i class="bi bi-check-circle-fill"></i> Lunas</div>
                @endif
            </div>

            <div class="cust-stat-card">
                <div class="cust-stat-top">
                    <span>Pembayaran Terakhir</span>
                    <i class="bi bi-clock-history cust-stat-icon-purple"></i>
                </div>
                <div class="cust-stat-value">
                    <span class="cust-counter" data-target="{{ $recentTransactions->count() }}">0</span>
                </div>
                @if ($recentTransactions->count() > 0)
                    <div class="cust-stat-extra">
                        <small>Terakhir: {{ $recentTransactions->first()->created_at->format('d M') }} — <strong>Rp {{ number_format($recentTransactions->first()->amount, 0, ',', '.') }}</strong></small>
                    </div>
                @else
                    <p class="cust-stat-hint">Belum ada pembayaran</p>
                @endif
            </div>
        </div>

        <!-- TWO-COLUMN DASHBOARD -->
        <div class="cust-dashboard-grid">
            <!-- LEFT: Activity Timeline -->
            <div class="cust-panel">
                <div class="cust-panel-header">
                    <h3><i class="bi bi-clock-history"></i> Aktivitas Terbaru</h3>
                    <a href="{{ route('customer.activity') }}" class="cust-link">Lihat Semua →</a>
                </div>
                <div class="cust-timeline">
                    @if($recentTransactions->count() > 0)
                        @foreach($recentTransactions as $txn)
                            <div class="cust-timeline-item">
                                <div class="cust-tl-icon success"><i class="bi bi-check-lg"></i></div>
                                <div class="cust-tl-body">
                                    <h4>Pembayaran #{{ $txn->id }}</h4>
                                    <span class="cust-tl-time">{{ $txn->created_at->diffForHumans() }}</span>
                                    <p>Pembayaran sebesar Rp {{ number_format($txn->amount, 0, ',', '.') }} berhasil.</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="cust-empty-state">
                            <i class="bi bi-clock-history"></i>
                            <h4>Belum Ada Aktivitas</h4>
                            <p>Belum ada transaksi yang tercatat.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT: Support Tickets -->
            <div class="cust-panel">
                <div class="cust-panel-header">
                    <h3><i class="bi bi-headset"></i> Tiket Bantuan</h3>
                    <a href="{{ route('customer.support') }}" class="cust-btn-sm"><i class="bi bi-plus-lg"></i> Buat Tiket</a>
                </div>
                <div class="cust-tickets-body">
                    @if ($recentTickets->count() > 0)
                        @foreach ($recentTickets as $ticket)
                            <div class="cust-ticket-row">
                                <div class="cust-ticket-info">
                                    <div class="cust-ticket-top">
                                        <span class="cust-ticket-id">#{{ $ticket->id }}</span>
                                        <span class="cust-ticket-badge {{ $ticket->status }}">
                                            @if($ticket->status == 'open') Terbuka
                                            @elseif($ticket->status == 'closed') Ditutup
                                            @else Menunggu @endif
                                        </span>
                                    </div>
                                    <h4>{{ $ticket->subject }}</h4>
                                    <p>{{ Str::limit($ticket->message, 60) }}</p>
                                </div>
                                <div class="cust-ticket-meta">
                                    <span><i class="bi bi-clock"></i> {{ $ticket->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="cust-empty-state">
                            <i class="bi bi-chat-square-check"></i>
                            <h4>Tidak ada tiket terbuka</h4>
                            <p>Semua sistem berjalan lancar!</p>
                        </div>
                    @endif
                </div>
                <div class="cust-panel-footer">
                    <a href="{{ route('customer.support') }}" class="cust-btn-outline-full">Lihat Semua Tiket</a>
                </div>
            </div>
        </div>

        <!-- EXCLUSIVE ARTICLES -->
        @if(isset($exclusiveArticles) && $exclusiveArticles->count() > 0)
            <div class="cust-section-header" style="margin-top: 40px;">
                <h2><i class="bi bi-stars"></i> Update & Acara Eksklusif</h2>
            </div>
            <div class="cust-articles-grid">
                @foreach($exclusiveArticles as $article)
                    <div class="cust-article-card">
                        <div class="cust-article-img">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                            @else
                                <div class="cust-article-noimg"><i class="bi bi-image"></i></div>
                            @endif
                            <div class="cust-article-badge">
                                @if($article->status == 'coming_soon')
                                    <span class="badge-coming">Segera Hadir</span>
                                @else
                                    <span class="badge-exclusive">Eksklusif</span>
                                @endif
                            </div>
                        </div>
                        <div class="cust-article-body">
                            <h4>{{ $article->title }}</h4>
                            @if($article->status == 'coming_soon')
                                <p class="fst-italic text-muted" style="font-size: 0.85rem;"><i class="bi bi-lock-fill me-1" style="color: #64748b;"></i> Konten rahasia, nantikan kejutannya!</p>
                            @else
                                <p>{{ Str::limit(strip_tags($article->content), 100) }}</p>
                            @endif
                            @if($article->status == 'coming_soon')
                                <button class="cust-btn-disabled" disabled>Tidak Tersedia</button>
                            @else
                                <a href="{{ route('article.show', $article->slug) }}" class="cust-btn-outline-sm">Baca Selengkapnya</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif


    </div>

    <style>
        /* ╔══════════════════════════════════════════╗
           ║  NETIFY CUSTOMER DASHBOARD — PREMIUM UI  ║
           ╚══════════════════════════════════════════╝ */

        /* BASE */
        .cust-dash {
            width: 100%;
            height: 100vh;
            padding: 0 0 0 50px;
            position: relative;
            overflow: hidden;
        }

        /* AMBIENT GLOW */
        .cust-glow {
            position: fixed;
            border-radius: 50%;
            filter: blur(150px);
            pointer-events: none;
            z-index: 0;
        }
        .cust-glow-1 {
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.15), transparent 70%);
            top: -200px; right: -100px;
        }
        .cust-glow-2 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.12), transparent 70%);
            bottom: -150px; left: -100px;
        }

        /* TOP BAR */
        .cust-topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 10px 0 0;
            position: relative;
            z-index: 10;
        }
        .cust-topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Notification Bell */
        .cust-topbar-notif { position: relative; }
        .cust-topbar-bell {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #94a3b8;
            font-size: 18px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .cust-topbar-bell:hover { background: rgba(99, 102, 241, 0.15); color: #e2e8f0; border-color: rgba(99, 102, 241, 0.3); }
        .cust-topbar-badge {
            position: absolute; top: -2px; right: -2px;
            background: #ef4444; color: white;
            font-size: 10px; font-weight: 700;
            min-width: 18px; height: 18px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            padding: 0 4px;
        }

        /* Notification Dropdown */
        .cust-topbar-notif-dropdown {
            position: absolute; top: calc(100% + 10px); right: 0;
            width: 320px;
            background: rgba(15, 23, 42, 0.97);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
            z-index: 1100;
            opacity: 0; visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
        }
        .cust-topbar-notif.active .cust-topbar-notif-dropdown {
            opacity: 1; visibility: visible; transform: translateY(0);
        }
        .cust-topbar-notif-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .cust-topbar-notif-header span { color: #f1f5f9; font-weight: 600; font-size: 14px; }
        .cust-topbar-mark-read { background: none; border: none; color: #6366f1; font-size: 12px; cursor: pointer; }
        .cust-topbar-mark-read:hover { color: #818cf8; }
        .cust-topbar-notif-body { max-height: 300px; overflow-y: auto; padding: 4px 0; }
        .cust-topbar-notif-item {
            display: flex; gap: 12px; padding: 12px 16px;
            text-decoration: none; transition: background 0.2s;
        }
        .cust-topbar-notif-item:hover { background: rgba(99, 102, 241, 0.08); }
        .cust-topbar-notif-item.unread { background: rgba(99, 102, 241, 0.04); }
        .cust-topbar-notif-item:not(.unread) { opacity: 0.6; }
        .cust-topbar-notif-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }
        .cust-topbar-notif-icon.payment { background: rgba(16, 185, 129, 0.15); color: #10b981; }
        .cust-topbar-notif-icon.ticket { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
        .cust-topbar-notif-icon.info { background: rgba(99, 102, 241, 0.15); color: #818cf8; }
        .cust-topbar-notif-content { flex: 1; min-width: 0; }
        .cust-topbar-notif-title { color: #e2e8f0; font-weight: 600; font-size: 13px; margin-bottom: 2px; }
        .cust-topbar-notif-msg { color: #94a3b8; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cust-topbar-notif-empty {
            display: flex; flex-direction: column; align-items: center;
            padding: 30px 16px; color: #475569; gap: 8px;
        }
        .cust-topbar-notif-empty i { font-size: 24px; }
        .cust-topbar-notif-empty span { font-size: 13px; }

        /* Profile Avatar Link */
        .cust-topbar-profile {
            display: block;
            text-decoration: none;
            transition: transform 0.2s ease;
        }
        .cust-topbar-profile:hover { transform: scale(1.08); }
        .cust-topbar-avatar {
            width: 42px; height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(99, 102, 241, 0.3);
        }
        .cust-topbar-avatar-initial {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f9cff, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 16px;
            border: 2px solid rgba(99, 102, 241, 0.3);
        }

        /* GREETING */
        .cust-greeting {
            text-align: left;
            padding: 10px 0 24px;
            position: relative;
            z-index: 1;
        }
        .cust-greeting-title {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            color: #e2e8f0;
            margin-bottom: 8px;
        }
        .cust-name-gradient {
            background: linear-gradient(135deg, #3948d3ff 0%, #6575ffff 30%, #fbbf24 70%, #ff8a37ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .cust-greeting-sub {
            color: #64748b;
            font-size: 1.05rem;
            height: 28px;
        }
        .cust-cursor {
            animation: custBlink 1s infinite;
            color: #818cf8;
        }
        @keyframes custBlink { 0%,100%{opacity:1} 50%{opacity:0} }

        /* SERVICE CARD */
        .cust-service-wrapper { position: relative; z-index: 1; margin-bottom: 35px; }

        .cust-service-card {
            background: rgba(30, 41, 59, 0.65);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            padding: 28px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }
        .cust-service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(99, 102, 241, 0.12);
            border-color: rgba(99, 102, 241, 0.2);
        }
        .cust-card-pending { border-color: rgba(245, 158, 11, 0.2); }
        .cust-card-inactive { border-color: rgba(100, 116, 139, 0.2); }

        .cust-service-left { display: flex; align-items: center; gap: 20px; }

        .cust-service-icon {
            width: 64px; height: 64px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.15));
            color: #818cf8;
            flex-shrink: 0;
        }
        .cust-icon-pending { background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(245, 158, 11, 0.1)); color: #f59e0b; }
        .cust-icon-inactive { background: rgba(255,255,255,0.04); color: #64748b; }

        .cust-pulse { animation: custPulse 2.5s infinite; }
        @keyframes custPulse {
            0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.35); }
            70% { box-shadow: 0 0 0 18px rgba(99, 102, 241, 0); }
            100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
        }

        .cust-service-plan { font-size: 1.35rem; font-weight: 700; color: #f1f5f9; margin: 0 0 8px; }
        .cust-service-badges { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 6px; }

        .cust-badge-speed, .cust-badge-status {
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .cust-badge-speed { background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.25); }
        .cust-badge-status.active { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.25); }

        .cust-service-meta { color: #94a3b8; font-size: 0.85rem; margin: 0; }
        .cust-service-meta strong { color: #e2e8f0; }

        .cust-service-right { min-width: 220px; }

        .cust-meter-label { font-size: 0.75rem; color: #94a3b8; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; }
        .cust-meter-track { height: 8px; background: rgba(255,255,255,0.06); border-radius: 4px; overflow: hidden; margin-bottom: 8px; }
        .cust-meter-fill { height: 100%; background: linear-gradient(90deg, #818cf8, #c084fc); border-radius: 4px; width: 0; transition: width 1.5s ease; }
        .cust-meter-details { display: flex; justify-content: space-between; font-size: 0.73rem; color: #64748b; }

        /* PROGRESS STEPS */
        .cust-progress-steps { display: flex; align-items: center; gap: 0; }
        .cust-step {
            display: flex; flex-direction: column; align-items: center; gap: 4px;
            font-size: 0.7rem; color: #64748b; min-width: 55px;
        }
        .cust-step i {
            width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%; font-size: 0.75rem;
            background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
        }
        .cust-step.done i { background: rgba(16,185,129,0.2); color: #34d399; border-color: rgba(16,185,129,0.3); }
        .cust-step.active i { background: rgba(245,158,11,0.2); color: #f59e0b; border-color: rgba(245,158,11,0.3); }
        .cust-step-line { flex: 1; height: 2px; background: rgba(255,255,255,0.08); min-width: 15px; }
        .cust-step-line.done { background: rgba(16,185,129,0.4); }

        .cust-btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 12px 24px; border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white; font-weight: 600; font-size: 0.9rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: all 0.3s ease;
        }
        .cust-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99,102,241,0.3); color: white; }



        /* SECTION HEADER */
        .cust-section-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .cust-section-header h2 {
            font-size: 1.25rem; font-weight: 700; color: #f1f5f9;
            display: flex; align-items: center; gap: 10px; margin: 0;
        }
        .cust-section-header h2 i { color: #818cf8; font-size: 1.1rem; }

        .cust-time-filter { display: flex; gap: 4px; background: rgba(30,41,59,0.6); border-radius: 10px; padding: 3px; }
        .cust-time-btn {
            padding: 7px 16px; border: none; border-radius: 8px;
            background: transparent; color: #94a3b8; font-size: 0.8rem;
            font-weight: 500; cursor: pointer; transition: all 0.25s ease;
        }
        .cust-time-btn.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white; box-shadow: 0 2px 12px rgba(99,102,241,0.3);
        }
        .cust-time-btn:hover:not(.active) { color: #e2e8f0; }

        /* STATS GRID */
        .cust-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 35px;
            position: relative;
            z-index: 1;
        }
        .cust-stat-card {
            background: rgba(30, 41, 59, 0.55);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 18px;
            padding: 24px;
            transition: all 0.3s ease;
        }
        .cust-stat-card:hover {
            border-color: rgba(99,102,241,0.2);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            transform: translateY(-3px);
        }
        .cust-stat-top {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 14px;
        }
        .cust-stat-top span { color: #94a3b8; font-size: 0.85rem; font-weight: 500; }
        .cust-stat-top i { font-size: 1.2rem; }
        .cust-stat-icon-accent { color: #818cf8; }
        .cust-stat-icon-green { color: #34d399; }
        .cust-stat-icon-warn { color: #fbbf24; }
        .cust-stat-icon-purple { color: #f97316; }
        .cust-stat-icon-muted { color: #475569; }

        .cust-stat-value {
            display: flex; align-items: baseline; gap: 6px;
            margin-bottom: 10px;
        }
        .cust-stat-value span:first-child { font-size: 2rem; font-weight: 800; color: #f1f5f9; }
        .cust-stat-unit { font-size: 0.9rem; color: #64748b; font-weight: 500; }
        .cust-stat-currency { font-size: 0.9rem !important; color: #34d399 !important; font-weight: 600 !important; }

        .cust-stat-trend {
            display: flex; align-items: center; gap: 5px;
            font-size: 0.8rem; font-weight: 500;
        }
        .cust-stat-trend.positive { color: #34d399; }
        .cust-stat-trend.negative { color: #f87171; }

        .cust-stat-extra { margin-top: 8px; }
        .cust-stat-extra small { color: #64748b; font-size: 0.75rem; }

        .cust-stat-progress-track { height: 5px; background: rgba(255,255,255,0.06); border-radius: 3px; overflow: hidden; margin-bottom: 6px; }
        .cust-stat-progress-fill { height: 100%; background: linear-gradient(90deg, #34d399, #6ee7b7); border-radius: 3px; width: 0; transition: width 1.5s ease; }

        .cust-stat-hint { color: #475569; font-size: 0.8rem; margin: 0; }

        /* DASHBOARD GRID (2 columns) */
        .cust-dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .cust-panel {
            background: rgba(30, 41, 59, 0.55);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .cust-panel-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 22px 24px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .cust-panel-header h3 {
            font-size: 1rem; font-weight: 700; color: #f1f5f9;
            display: flex; align-items: center; gap: 8px; margin: 0;
        }
        .cust-panel-header h3 i { color: #818cf8; }

        .cust-link {
            color: #818cf8; font-size: 0.8rem; font-weight: 500;
            text-decoration: none; transition: color 0.2s;
        }
        .cust-link:hover { color: #a5b4fc; }

        .cust-btn-sm {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 7px 16px; border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white; font-size: 0.78rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.3s ease;
        }
        .cust-btn-sm:hover { box-shadow: 0 4px 15px rgba(99,102,241,0.3); transform: translateY(-1px); }

        /* TIMELINE */
        .cust-timeline { padding: 18px 24px; flex: 1; max-height: 200px; overflow-y: auto; }
        .cust-timeline::-webkit-scrollbar { width: 4px; }
        .cust-timeline::-webkit-scrollbar-track { background: transparent; }
        .cust-timeline::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        .cust-timeline::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

        .cust-timeline-item {
            display: flex; gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .cust-timeline-item:last-child { border-bottom: none; }

        .cust-tl-icon {
            width: 38px; height: 38px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; flex-shrink: 0;
        }
        .cust-tl-icon.success { background: rgba(16,185,129,0.15); color: #34d399; }
        .cust-tl-icon.warning { background: rgba(245,158,11,0.15); color: #fbbf24; }
        .cust-tl-icon.primary { background: rgba(99,102,241,0.15); color: #818cf8; }

        .cust-tl-body h4 { font-size: 0.9rem; font-weight: 600; color: #f1f5f9; margin: 0 0 2px; }
        .cust-tl-time { font-size: 0.72rem; color: #64748b; }
        .cust-tl-body p { font-size: 0.8rem; color: #94a3b8; margin: 4px 0 0; }

        /* TICKETS */
        .cust-tickets-body { padding: 12px 24px; flex: 1; max-height: 200px; overflow-y: auto; }
        .cust-tickets-body::-webkit-scrollbar { width: 4px; }
        .cust-tickets-body::-webkit-scrollbar-track { background: transparent; }
        .cust-tickets-body::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        .cust-tickets-body::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

        .cust-ticket-row {
            display: flex; justify-content: space-between; align-items: flex-start;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .cust-ticket-row:last-child { border-bottom: none; }

        .cust-ticket-top { display: flex; align-items: center; gap: 8px; margin-bottom: 4px; }
        .cust-ticket-id { color: #818cf8; font-size: 0.78rem; font-weight: 700; }

        .cust-ticket-badge {
            padding: 3px 10px; border-radius: 6px;
            font-size: 0.68rem; font-weight: 600;
        }
        .cust-ticket-badge.open { background: rgba(59,130,246,0.15); color: #60a5fa; }
        .cust-ticket-badge.closed { background: rgba(100,116,139,0.15); color: #94a3b8; }
        .cust-ticket-badge.pending { background: rgba(245,158,11,0.15); color: #fbbf24; }

        .cust-ticket-info h4 { font-size: 0.88rem; color: #f1f5f9; font-weight: 600; margin: 0 0 3px; }
        .cust-ticket-info p { font-size: 0.78rem; color: #94a3b8; margin: 0; }

        .cust-ticket-meta { color: #64748b; font-size: 0.72rem; display: flex; align-items: center; gap: 4px; white-space: nowrap; }

        .cust-empty-state {
            text-align: center; padding: 40px 20px;
        }
        .cust-empty-state i { font-size: 2.5rem; color: #334155; margin-bottom: 12px; display: block; }
        .cust-empty-state h4 { color: #94a3b8; font-size: 1rem; margin: 0 0 4px; }
        .cust-empty-state p { color: #64748b; font-size: 0.85rem; margin: 0; }

        .cust-panel-footer {
            padding: 14px 24px;
            border-top: 1px solid rgba(255,255,255,0.04);
        }
        .cust-btn-outline-full {
            display: block; text-align: center;
            padding: 10px; border-radius: 10px;
            border: 1px solid rgba(99,102,241,0.3);
            color: #818cf8; font-size: 0.83rem; font-weight: 600;
            text-decoration: none; transition: all 0.3s ease;
        }
        .cust-btn-outline-full:hover {
            background: rgba(99,102,241,0.1);
            border-color: rgba(99,102,241,0.5);
            color: #a5b4fc;
        }

        /* QUICK LINKS */
        .cust-quick-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }
        .cust-qlink {
            background: rgba(30, 41, 59, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            padding: 18px 20px;
            display: flex; align-items: center; gap: 12px;
            text-decoration: none;
            color: #94a3b8; font-size: 0.88rem; font-weight: 500;
            transition: all 0.3s ease;
        }
        .cust-qlink i { font-size: 1.15rem; color: #818cf8; }
        .cust-qlink:hover {
            background: rgba(99,102,241,0.08);
            border-color: rgba(99,102,241,0.2);
            color: #e2e8f0;
            transform: translateY(-2px);
        }

        /* ARTICLES GRID */
        .cust-articles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            position: relative;
            z-index: 1;
        }
        .cust-article-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .cust-article-card:hover { transform: translateY(-4px); border-color: rgba(99,102,241,0.2); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }

        .cust-article-img { position: relative; height: 170px; }
        .cust-article-img img { width: 100%; height: 100%; object-fit: cover; }
        .cust-article-noimg { width: 100%; height: 100%; background: rgba(255,255,255,0.03); display: flex; align-items: center; justify-content: center; color: #475569; font-size: 2rem; }
        .cust-article-badge { position: absolute; top: 12px; right: 12px; }
        .badge-coming { background: rgba(245,158,11,0.9); color: #1e293b; padding: 4px 12px; border-radius: 8px; font-size: 0.72rem; font-weight: 700; }
        .badge-exclusive { background: rgba(99,102,241,0.9); color: white; padding: 4px 12px; border-radius: 8px; font-size: 0.72rem; font-weight: 700; }

        .cust-article-body { padding: 20px; }
        .cust-article-body h4 { color: #f1f5f9; font-size: 1rem; font-weight: 600; margin: 0 0 8px; }
        .cust-article-body p { color: #94a3b8; font-size: 0.83rem; margin: 0 0 14px; line-height: 1.5; }

        .cust-btn-outline-sm {
            display: inline-block; padding: 7px 18px;
            border: 1px solid rgba(255,255,255,0.2); border-radius: 20px;
            color: #e2e8f0; font-size: 0.78rem; font-weight: 500;
            text-decoration: none; transition: all 0.3s;
        }
        .cust-btn-outline-sm:hover { background: white; color: #0f172a; border-color: white; }
        .cust-btn-disabled {
            padding: 7px 18px; border-radius: 20px;
            background: transparent; border: 1px solid rgba(255,255,255,0.1);
            color: #64748b; font-size: 0.78rem; cursor: not-allowed;
        }



        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .cust-stats-grid { grid-template-columns: repeat(2, 1fr); }
            .cust-dashboard-grid { grid-template-columns: 1fr; }
            .cust-articles-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .cust-dash { padding: 15px 12px 80px; }
            .cust-greeting { padding: 30px 0 20px; }
            .cust-greeting-title { font-size: 1.7rem; }
            .cust-service-card { flex-direction: column; align-items: stretch; padding: 20px; }
            .cust-service-right { min-width: unset; }
            .cust-stats-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .cust-stat-value span:first-child { font-size: 1.5rem; }
            .cust-quick-links { grid-template-columns: repeat(2, 1fr); }
            .cust-articles-grid { grid-template-columns: 1fr; }
        }
            .cust-quick-links { grid-template-columns: 1fr; }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Typing effect
            const phrases = [
                'Selamat datang di panel Anda ✨',
                'Kelola layanan internet Anda',
                'Pantau koneksi secara real-time'
            ];
            const typingEl = document.querySelector('.cust-typing-text');
            let phraseIdx = 0, charIdx = 0, deleting = false;

            function typeLoop() {
                const current = phrases[phraseIdx];
                if (!deleting) {
                    typingEl.textContent = current.substring(0, charIdx++);
                    if (charIdx > current.length) { deleting = true; setTimeout(typeLoop, 2000); return; }
                } else {
                    typingEl.textContent = current.substring(0, charIdx--);
                    if (charIdx < 0) { deleting = false; phraseIdx = (phraseIdx + 1) % phrases.length; }
                }
                setTimeout(typeLoop, deleting ? 30 : 60);
            }
            typeLoop();

            // Counter animation
            document.querySelectorAll('.cust-counter').forEach(el => {
                const target = parseInt(el.dataset.target) || 0;
                if (target === 0) { el.textContent = '0'; return; }
                const duration = 1500;
                const step = Math.max(1, Math.ceil(target / (duration / 16)));
                let current = 0;
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) { current = target; clearInterval(timer); }
                    el.textContent = target >= 1000 ? current.toLocaleString('id-ID') : current;
                }, 16);
            });

            // Meter fill animations
            document.querySelectorAll('.cust-meter-fill, .cust-stat-progress-fill').forEach(el => {
                const w = el.dataset.width;
                if (w) setTimeout(() => el.style.width = w + '%', 300);
            });



            // Topbar notification bell toggle
            const topbarNotif = document.getElementById('custTopbarNotif');
            const topbarBellBtn = document.getElementById('custTopbarBellBtn');
            if (topbarBellBtn && topbarNotif) {
                topbarBellBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    topbarNotif.classList.toggle('active');
                });
                document.addEventListener('click', (e) => {
                    if (!topbarNotif.contains(e.target)) {
                        topbarNotif.classList.remove('active');
                    }
                });
            }

            // Time filter buttons
            document.querySelectorAll('.cust-time-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.cust-time-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                });
            });
        });
    </script>
@endsection
