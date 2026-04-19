<header class="admin-header">
    <div>
        <!-- <h1 class="h4 mb-0 fw-bold">@yield('page-title', 'Dashboard')</h1>
        <p class="mb-0 small">Selamat datang kembali, {{ Auth::user()->name }}!</p> -->
    </div>
    
    <div class="d-flex align-items-center gap-4">
        <!-- Notifications -->
        <div class="dropdown">
            <button class="btn btn-light btn-sm rounded-circle position-relative" type="button" data-bs-toggle="dropdown" style="width: 40px; height: 40px;">
                <i class="bi bi-bell"></i>
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end notif-dropdown" style="min-width: 320px; max-height: 400px; overflow: hidden; padding: 0;">
                {{-- Sticky Header --}}
                <div style="flex-shrink: 0; border-bottom: 1px solid var(--border-color);">
                    <h6 class="dropdown-header mb-0 py-2">Notifikasi</h6>
                </div>
                
                {{-- Scrollable Notification List --}}
                <div style="flex: 1; overflow-y: auto; min-height: 0;">
                    <ul class="list-unstyled mb-0">
                        @forelse(auth()->user()->unreadNotifications as $notification)
                            <li>
                                <a class="dropdown-item py-2 d-flex align-items-start gap-2" href="#">
                                    <div class="mt-1">
                                        @if($notification->data['type'] == 'user')
                                            <i class="bi bi-person-plus-fill text-info"></i>
                                        @elseif($notification->data['type'] == 'order')
                                            <i class="bi bi-wifi text-success"></i>
                                        @elseif($notification->data['type'] == 'ticket')
                                            <i class="bi bi-envelope-fill text-warning"></i>
                                        @else
                                            <i class="bi bi-bell-fill text-secondary"></i>
                                        @endif
                                    </div>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold small">{{ $notification->data['title'] }}</span>
                                            <small class="text-muted" style="font-size: 10px;">{{ \Carbon\Carbon::parse($notification->data['created_at'])->format('H:i') }}</small>
                                        </div>
                                        <div class="text-muted small lh-sm mb-1">{{ $notification->data['message'] }}</div>
                                        <div class="text-muted fst-italic" style="font-size: 10px;">{{ \Carbon\Carbon::parse($notification->data['created_at'])->format('d M Y') }}</div>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li><div class="dropdown-item text-center text-muted small py-3">Tidak ada notifikasi baru</div></li>
                        @endforelse
                    </ul>
                </div>
                
                {{-- Sticky Footer --}}
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <div style="flex-shrink: 0; border-top: 1px solid var(--border-color);">
                        <a class="dropdown-item text-center small text-primary py-2" href="#">Tandai semua sudah dibaca</a>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- User Profile -->
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded" style="background: rgba(80, 140, 255, 0.05); border: 1px solid rgba(80, 140, 255, 0.1);">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(80, 140, 255, 0.12); color: #93b8ff; font-weight: 700; font-size: 13px;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="text-start">
                    <div class="fw-semibold lh-1" style="color: var(--text-primary); font-size: 13px;">{{ Auth::user()->name }}</div>
                    <div class="mt-1" style="color: var(--text-muted); font-size: 10px; font-weight: 600; text-transform: uppercase;">Administrator</div>
                </div>
            </div>
        </div>
    </div>
</header>
