@extends('layouts.app')

@section('title', 'Profil Pengguna - Netify')

@section('content')
<div class="customer-profile">

    <!-- ══════════════════════════ HERO BANNER ══════════════════════════ -->
    <div class="prof-hero">
        <div class="prof-hero-bg">
            <div class="hero-orb hero-orb-1"></div>
            <div class="hero-orb hero-orb-2"></div>
            <div class="hero-orb hero-orb-3"></div>
            <div class="hero-grid"></div>
        </div>

        <!-- Avatar + Identity -->
        <div class="prof-identity">
            <div class="prof-avatar-wrap">
                <div class="prof-avatar-ring"></div>
                <div class="prof-avatar-ring prof-avatar-ring-2"></div>
                @if($user->profile_picture)
                    <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}" class="prof-avatar-img">
                @else
                    <div class="prof-avatar-placeholder">{{ substr($user->name, 0, 1) }}</div>
                @endif
                <button class="prof-avatar-btn" onclick="document.getElementById('profile_picture').click()">
                    <i class="bi bi-camera-fill"></i>
                </button>
                <form id="avatarUploadForm" action="{{ route('customer.profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="d-none">
                    @csrf @method('PUT')
                    <input type="file" name="profile_picture" id="profile_picture" onchange="document.getElementById('avatarUploadForm').submit()">
                </form>
            </div>

            <div class="prof-identity-text">
                <div class="prof-hello">Halo,</div>
                <h1 class="prof-name">{{ $user->name }}</h1>
                <div class="prof-meta">
                    <span class="prof-meta-item"><i class="bi bi-envelope"></i> {{ $user->email }}</span>
                    @if($user->phone)<span class="prof-meta-item"><i class="bi bi-phone"></i> {{ $user->phone }}</span>@endif
                </div>
                <div class="prof-chip-row">
                    <span class="prof-chip prof-chip-role"><i class="bi bi-person-badge"></i> {{ ucfirst($user->role) }}</span>
                    <span class="prof-chip prof-chip-active"><i class="bi bi-circle-fill"></i> Aktif</span>
                    @if($user->email_verified_at)
                        <span class="prof-chip prof-chip-verified"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="prof-stats-row">
            <div class="prof-stat">
                <div class="prof-stat-value">{{ $transactions->count() }}</div>
                <div class="prof-stat-label">Transaksi</div>
            </div>
            <div class="prof-stat-divider"></div>
            <div class="prof-stat">
                <div class="prof-stat-value">{{ $activeService ? '1' : '0' }}</div>
                <div class="prof-stat-label">Layanan Aktif</div>
            </div>
            <div class="prof-stat-divider"></div>
            <div class="prof-stat">
                <div class="prof-stat-value">{{ $user->created_at->diffInDays(now()) }}</div>
                <div class="prof-stat-label">Hari Bersama Kami</div>
            </div>
        </div>
    </div>

    <!-- ══════════════════════════ BODY ══════════════════════════ -->
    <div class="prof-body">



        <!-- ─── LEFT NAV ─── -->
        <nav class="prof-nav">
            @php
            $navItems = [
                ['id'=>'personal-info-section', 'icon'=>'bi-person-fill', 'label'=>'Informasi Pribadi', 'color'=>'#4f9cff'],
                ['id'=>'security-section',      'icon'=>'bi-shield-lock-fill','label'=>'Keamanan', 'color'=>'#10b981'],
                ['id'=>'notifications-section', 'icon'=>'bi-bell-fill',   'label'=>'Notifikasi', 'color'=>'#f59e0b'],
                ['id'=>'language-section',      'icon'=>'bi-translate',   'label'=>'Bahasa',     'color'=>'#14b8a6'],
                ['id'=>'change-pin-section',    'icon'=>'bi-key-fill',    'label'=>'Ubah PIN',   'color'=>'#8b5cf6'],
                ['id'=>'package-history-section','icon'=>'bi-box-seam-fill','label'=>'Riwayat Paket','color'=>'#ec4899'],
            ];
            @endphp
            @foreach($navItems as $nav)
            <a href="#" class="prof-nav-item" data-target="{{ $nav['id'] }}" style="--nav-color: {{ $nav['color'] }}">
                <div class="prof-nav-icon"><i class="bi {{ $nav['icon'] }}"></i></div>
                <span class="prof-nav-label">{{ $nav['label'] }}</span>
                <i class="bi bi-chevron-right prof-nav-arrow"></i>
            </a>
            @endforeach
        </nav>

        <!-- ─── CONTENT ─── -->
        <div class="prof-content">

            <!-- ══ PERSONAL INFO ══ -->
            <div class="prof-panel tab-section" id="personal-info-section">
                <div class="prof-panel-header">
                    <div class="prof-panel-icon" style="background: rgba(79,156,255,0.15); color:#4f9cff;"><i class="bi bi-person-fill"></i></div>
                    <div>
                        <h3>Informasi Pribadi</h3>
                        <p>Kelola nama, tanggal lahir & kontak Anda</p>
                    </div>
                </div>

                <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="prof-form-section">
                        <div class="prof-form-section-label"><i class="bi bi-person"></i> Data Dasar</div>
                        <div class="prof-field-grid">
                            <div class="prof-field">
                                <label>Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="prof-input" required>
                            </div>
                            <div class="prof-field">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date ? $user->birth_date->format('Y-m-d') : '') }}" class="prof-input" required>
                            </div>
                            <div class="prof-field full">
                                <label>Jenis Kelamin</label>
                                <div class="prof-gender-grid">
                                    <label class="prof-gender-card">
                                        <input type="radio" name="gender" value="male" {{ old('gender', $user->gender) == 'male' ? 'checked' : '' }}>
                                        <div class="pgc-inner"><i class="bi bi-gender-male"></i> Male</div>
                                    </label>
                                    <label class="prof-gender-card">
                                        <input type="radio" name="gender" value="female" {{ old('gender', $user->gender) == 'female' ? 'checked' : '' }}>
                                        <div class="pgc-inner"><i class="bi bi-gender-female"></i> Female</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="prof-form-section">
                        <div class="prof-form-section-label"><i class="bi bi-telephone"></i> Kontak</div>
                        <div class="prof-field-grid">
                            <div class="prof-field">
                                <label>Nomor Telepon</label>
                                <div class="prof-input-icon-wrap">
                                    <i class="bi bi-phone"></i>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="prof-input has-icon" required>
                                </div>
                            </div>
                            <div class="prof-field">
                                <label>Email</label>
                                <div class="prof-input-icon-wrap">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="prof-input has-icon" required>
                                </div>
                                <div style="margin-top:6px;">
                                    @if($user->email_verified_at)
                                        <span class="prof-chip prof-chip-verified" style="font-size:11px;"><i class="bi bi-patch-check-fill"></i> Terverifikasi</span>
                                    @else
                                        <a href="{{ route('customer.verify.show') }}" class="prof-chip prof-chip-warn" style="font-size:11px; text-decoration:none;"><i class="bi bi-exclamation-circle"></i> Belum Diverifikasi</a>
                                    @endif
                                </div>
                            </div>
                            <div class="prof-field full">
                                <label>Alamat</label>
                                <textarea name="address" rows="3" class="prof-input">{{ old('address', $user->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="prof-form-actions">
                        <button type="submit" class="prof-btn-save">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- ══ SECURITY ══ -->
            <div class="prof-panel tab-section" id="security-section" style="display:none;">
                <div class="prof-panel-header">
                    <div class="prof-panel-icon" style="background: rgba(16,185,129,0.15); color:#10b981;"><i class="bi bi-shield-lock-fill"></i></div>
                    <div>
                        <h3>Keamanan Akun</h3>
                        <p>Ubah password untuk menjaga keamanan akun Anda</p>
                    </div>
                </div>

                @if($errors->has('current_password') || $errors->has('new_password'))
                    <div class="prof-alert prof-alert-error">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                <form action="{{ route('customer.profile.password') }}" method="POST">
                    @csrf @method('PUT')
                    <div class="prof-field-grid">
                        <div class="prof-field full">
                            <label>Password Saat Ini</label>
                            <div class="prof-input-icon-wrap">
                                <i class="bi bi-lock"></i>
                                <input type="password" name="current_password" id="current_password" class="prof-input has-icon" required>
                                <span class="prof-eye" onclick="togglePassword('current_password')"><i class="bi bi-eye"></i></span>
                            </div>
                        </div>
                        <div class="prof-field">
                            <label>Password Baru</label>
                            <div class="prof-input-icon-wrap">
                                <i class="bi bi-lock-fill"></i>
                                <input type="password" name="new_password" id="new_password" class="prof-input has-icon" required onkeyup="checkPasswordStrength(this.value)">
                                <span class="prof-eye" onclick="togglePassword('new_password')"><i class="bi bi-eye"></i></span>
                            </div>
                        </div>
                        <div class="prof-field">
                            <label>Konfirmasi Password Baru</label>
                            <div class="prof-input-icon-wrap">
                                <i class="bi bi-lock-fill"></i>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="prof-input has-icon" required>
                                <span class="prof-eye" onclick="togglePassword('new_password_confirmation')"><i class="bi bi-eye"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="prof-pw-reqs">
                        <div class="prof-pw-reqs-title">Password harus memiliki:</div>
                        <div class="prof-pw-reqs-grid">
                            <div class="prof-req" id="req-length"><i class="bi bi-x-circle"></i> Min. 8 karakter</div>
                            <div class="prof-req" id="req-number"><i class="bi bi-x-circle"></i> Min. 1 angka</div>
                            <div class="prof-req" id="req-special"><i class="bi bi-x-circle"></i> Min. 1 karakter spesial</div>
                            <div class="prof-req" id="req-upper"><i class="bi bi-x-circle"></i> Min. 1 huruf besar</div>
                        </div>
                    </div>

                    <div class="prof-form-actions">
                        <button type="submit" class="prof-btn-save" style="background: linear-gradient(135deg,#10b981,#059669);">
                            <i class="bi bi-shield-check"></i> Ubah Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- ══ NOTIFICATIONS ══ -->
            <div class="prof-panel tab-section" id="notifications-section" style="display:none;">
                <div class="prof-panel-header">
                    <div class="prof-panel-icon" style="background: rgba(245,158,11,0.15); color:#f59e0b;"><i class="bi bi-bell-fill"></i></div>
                    <div>
                        <h3>Preferensi Notifikasi</h3>
                        <p>Kelola bagaimana kami menghubungi Anda</p>
                    </div>
                </div>

                <form action="{{ route('customer.profile.preferences') }}" method="POST">
                    @csrf @method('PUT')

                    <div class="prof-notif-card">
                        <div class="prof-notif-icon" style="background:rgba(79,156,255,0.15);color:#4f9cff;"><i class="bi bi-envelope-at-fill"></i></div>
                        <div class="prof-notif-text">
                            <div class="prof-notif-title">Notifikasi Email</div>
                            <div class="prof-notif-desc">Tagihan, promosi & update via email</div>
                        </div>
                        <label class="prof-toggle">
                            <input type="checkbox" name="preferences[email_notification]" value="1" {{ ($user->preferences['email_notification'] ?? true) ? 'checked' : '' }}>
                            <span class="prof-toggle-track"><span class="prof-toggle-thumb"></span></span>
                        </label>
                    </div>

                    <div class="prof-notif-card">
                        <div class="prof-notif-icon" style="background:rgba(37,211,102,0.15);color:#25d366;"><i class="bi bi-whatsapp"></i></div>
                        <div class="prof-notif-text">
                            <div class="prof-notif-title">Notifikasi WhatsApp</div>
                            <div class="prof-notif-desc">Tagihan, promosi & update via WhatsApp</div>
                        </div>
                        <label class="prof-toggle">
                            <input type="checkbox" name="preferences[wa_notification]" value="1" {{ ($user->preferences['wa_notification'] ?? false) ? 'checked' : '' }}>
                            <span class="prof-toggle-track"><span class="prof-toggle-thumb"></span></span>
                        </label>
                    </div>

                    <div class="prof-form-actions" style="margin-top:24px;">
                        <button type="submit" class="prof-btn-save" style="background: linear-gradient(135deg,#f59e0b,#d97706);">
                            <i class="bi bi-bell-fill"></i> Simpan Preferensi
                        </button>
                    </div>
                </form>
            </div>

            <!-- ══ LANGUAGE SETTINGS ══ -->
            <div class="prof-panel tab-section" id="language-section" style="display:none;">
                <div class="prof-panel-header">
                    <div class="prof-panel-icon" style="background: rgba(20,184,166,0.15); color:#14b8a6;"><i class="bi bi-translate"></i></div>
                    <div>
                        <h3>Pengaturan Bahasa</h3>
                        <p>Pilih bahasa antarmuka yang Anda inginkan</p>
                    </div>
                </div>

                <div class="prof-form-section">
                    <div class="prof-field-grid" style="grid-template-columns: 1fr 1fr;">
                        <button type="button" class="prof-lang-btn" onclick="setLanguage('id', 'id', 'ID')">
                            <span class="prof-lang-name">Indonesian</span>
                            <img src="https://flagcdn.com/w40/id.png" width="30" class="rounded-1" alt="ID">
                        </button>
                        <button type="button" class="prof-lang-btn" onclick="setLanguage('en', 'gb', 'EN')">
                            <span class="prof-lang-name">English</span>
                            <img src="https://flagcdn.com/w40/gb.png" width="30" class="rounded-1" alt="GB">
                        </button>
                        <button type="button" class="prof-lang-btn" onclick="setLanguage('ru', 'ru', 'RU')">
                            <span class="prof-lang-name">Russian</span>
                            <img src="https://flagcdn.com/w40/ru.png" width="30" class="rounded-1" alt="RU">
                        </button>
                        <button type="button" class="prof-lang-btn" onclick="setLanguage('de', 'de', 'DE')">
                            <span class="prof-lang-name">German</span>
                            <img src="https://flagcdn.com/w40/de.png" width="30" class="rounded-1" alt="DE">
                        </button>
                        <button type="button" class="prof-lang-btn" onclick="setLanguage('fr', 'fr', 'FR')">
                            <span class="prof-lang-name">French</span>
                            <img src="https://flagcdn.com/w40/fr.png" width="30" class="rounded-1" alt="FR">
                        </button>
                        <button type="button" class="prof-lang-btn" onclick="setLanguage('ar', 'sa', 'AR')">
                            <span class="prof-lang-name">Arab</span>
                            <img src="https://flagcdn.com/w40/sa.png" width="30" class="rounded-1" alt="SA">
                        </button>
                        <button type="button" class="prof-lang-btn" onclick="setLanguage('zh-CN', 'cn', 'ZH')">
                            <span class="prof-lang-name">Mandarin</span>
                            <img src="https://flagcdn.com/w40/cn.png" width="30" class="rounded-1" alt="CN">
                        </button>
                    </div>
                </div>
            </div>

            <!-- ══ CHANGE PIN ══ -->
            <div class="prof-panel tab-section" id="change-pin-section" style="display:none;">
                <div class="prof-panel-header">
                    <div class="prof-panel-icon" style="background: rgba(139,92,246,0.15); color:#8b5cf6;"><i class="bi bi-key-fill"></i></div>
                    <div>
                        <h3>Ubah PIN Keamanan</h3>
                        <p>PIN digunakan untuk otorisasi pembayaran</p>
                    </div>
                </div>

                <form action="{{ route('customer.profile.pin') }}" method="POST" id="changePinForm">
                    @csrf @method('PUT')
                    <input type="hidden" name="current_pin" id="currentPinValue">
                    <input type="hidden" name="new_pin" id="newPinValue">

                    <div class="prof-pin-section">
                        <div class="prof-pin-label">PIN Saat Ini</div>
                        <div class="pin-input-row" id="currentPinGroup">
                            @for($i=0;$i<6;$i++)<input type="password" maxlength="1" class="pin-box-sm" data-index="{{ $i }}" inputmode="numeric" autocomplete="off">@endfor
                        </div>
                    </div>
                    <div class="prof-pin-section">
                        <div class="prof-pin-label">PIN Baru</div>
                        <div class="pin-input-row" id="newPinGroup">
                            @for($i=0;$i<6;$i++)<input type="password" maxlength="1" class="pin-box-sm" data-index="{{ $i }}" inputmode="numeric" autocomplete="off">@endfor
                        </div>
                    </div>
                    <div class="prof-pin-section">
                        <div class="prof-pin-label">Konfirmasi PIN Baru</div>
                        <div class="pin-input-row" id="confirmNewPinGroup">
                            @for($i=0;$i<6;$i++)<input type="password" maxlength="1" class="pin-box-sm" data-index="{{ $i }}" inputmode="numeric" autocomplete="off">@endfor
                        </div>
                    </div>

                    <p class="pin-change-error" id="changePinError"></p>
                    <div class="prof-form-actions">
                        <button type="button" class="prof-btn-save" id="changePinBtn" disabled style="background: linear-gradient(135deg,#8b5cf6,#6d28d9);">
                            <i class="bi bi-key-fill"></i> Simpan PIN Baru
                        </button>
                    </div>
                </form>
            </div>

            <!-- ══ PACKAGE HISTORY ══ -->
            <div class="prof-panel tab-section" id="package-history-section" style="display:none;">
                <div class="prof-panel-header">
                    <div class="prof-panel-icon" style="background: rgba(236,72,153,0.15); color:#ec4899;"><i class="bi bi-box-seam-fill"></i></div>
                    <div>
                        <h3>Riwayat Paket</h3>
                        <p>Semua transaksi pembelian paket internet Anda</p>
                    </div>
                </div>

                @if($transactions->count() > 0)
                <div class="prof-tx-list">
                    @foreach($transactions as $tx)
                    <div class="prof-tx-item">
                        <div class="prof-tx-icon">
                            @if($tx->status == 'success' || $tx->status == 'completed')
                                <i class="bi bi-check-circle-fill" style="color:#10b981;"></i>
                            @elseif($tx->status == 'pending')
                                <i class="bi bi-clock-fill" style="color:#f59e0b;"></i>
                            @else
                                <i class="bi bi-x-circle-fill" style="color:#ef4444;"></i>
                            @endif
                        </div>
                        <div class="prof-tx-body">
                            <div class="prof-tx-name">{{ $tx->package->package_name ?? 'Custom Package' }}</div>
                            <div class="prof-tx-meta">
                                <span class="prof-tx-code">{{ $tx->transaction_code }}</span>
                                <span>·</span>
                                <span>{{ $tx->created_at->format('d M Y') }}</span>
                                <span>·</span>
                                <span>{{ ucfirst($tx->payment_method ?? '-') }}</span>
                            </div>
                        </div>
                        <div class="prof-tx-right">
                            <div class="prof-tx-amount">Rp {{ number_format($tx->amount, 0, ',', '.') }}</div>
                            <div class="prof-tx-status-badge
                                @if($tx->status=='success'||$tx->status=='completed') tx-success
                                @elseif($tx->status=='pending') tx-pending
                                @else tx-failed @endif">
                                {{ $tx->status == 'success' || $tx->status == 'completed' ? 'Berhasil' : ucfirst($tx->status) }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="prof-empty">
                    <div class="prof-empty-icon"><i class="bi bi-inbox"></i></div>
                    <div class="prof-empty-title">Belum ada transaksi</div>
                    <div class="prof-empty-sub">Transaksi pembelian paket akan muncul di sini</div>
                    <a href="{{ route('customer.packages.list') }}" class="prof-btn-save" style="display:inline-flex; margin-top:16px; text-decoration:none;">
                        <i class="bi bi-wifi"></i> Lihat Paket
                    </a>
                </div>
                @endif
            </div>

        </div><!-- /prof-content -->
    </div><!-- /prof-body -->
</div>

<style>
.customer-profile { width:100%; padding: 0 0 80px 50px; }

/* ══════ HERO ══════ */
.prof-hero {
    position: relative; border-radius: 24px; overflow: hidden;
    padding: 40px 40px 30px;
    background: linear-gradient(135deg, rgba(10,18,40,0.98) 0%, rgba(20,15,55,0.98) 60%, rgba(10,26,50,0.98) 100%);
    border: 1px solid rgba(79,156,255,0.2);
    margin-bottom: 28px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.05);
}
.prof-hero-bg { position:absolute; inset:0; pointer-events:none; }
.hero-orb { position:absolute; border-radius:50%; filter:blur(70px); }
.hero-orb-1 { width:350px; height:350px; background:rgba(79,156,255,0.13); top:-100px; left:-80px; animation:orbDrift 10s ease-in-out infinite alternate; }
.hero-orb-2 { width:280px; height:280px; background:rgba(139,92,246,0.15); bottom:-80px; right:80px; animation:orbDrift 12s ease-in-out infinite alternate-reverse; }
.hero-orb-3 { width:200px; height:200px; background:rgba(16,185,129,0.08); top:30px; right:40%; animation:orbDrift 8s ease-in-out infinite alternate; }
.hero-grid {
    position:absolute; inset:0;
    background-image: linear-gradient(rgba(79,156,255,0.04) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(79,156,255,0.04) 1px, transparent 1px);
    background-size: 50px 50px;
}
@keyframes orbDrift { from{transform:translate(0,0);} to{transform:translate(25px,-20px);} }

.prof-identity { position:relative; z-index:2; display:flex; align-items:center; gap:30px; margin-bottom:30px; }

/* Avatar */
.prof-avatar-wrap { position:relative; width:100px; height:100px; flex-shrink:0; }
.prof-avatar-ring {
    position:absolute; inset:-6px; border-radius:50%;
    border:2px solid transparent; border-top-color:rgba(79,156,255,0.6); border-right-color:rgba(139,92,246,0.4);
    animation:spinRing 5s linear infinite;
}
.prof-avatar-ring-2 {
    inset:-12px; border-top-color:rgba(139,92,246,0.3); border-right-color:rgba(16,185,129,0.3);
    animation-duration:8s; animation-direction:reverse;
}
@keyframes spinRing { to{transform:rotate(360deg);} }
.prof-avatar-img { width:100%; height:100%; border-radius:50%; object-fit:cover; border:3px solid rgba(255,255,255,0.1); }
.prof-avatar-placeholder {
    width:100%; height:100%; border-radius:50%;
    background:linear-gradient(135deg,#4f9cff,#8b5cf6);
    display:flex; align-items:center; justify-content:center;
    font-size:38px; font-weight:800; color:white;
    border:3px solid rgba(255,255,255,0.1);
}
.prof-avatar-btn {
    position:absolute; bottom:2px; right:2px;
    width:30px; height:30px; border-radius:50%;
    background:linear-gradient(135deg,#4f9cff,#8b5cf6); border:none;
    color:white; font-size:13px;
    display:flex; align-items:center; justify-content:center;
    cursor:pointer; transition:all 0.3s; z-index:10;
    box-shadow:0 4px 12px rgba(79,156,255,0.4);
}
.prof-avatar-btn:hover { transform:scale(1.15); }

/* Identity text */
.prof-hello { color:#64748b; font-size:13px; margin-bottom:2px; }
.prof-name { font-size:28px; font-weight:800; color:white; margin:0 0 8px; background:linear-gradient(135deg,#fff 0%,#93c5fd 50%,#c4b5fd 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
.prof-meta { display:flex; gap:16px; margin-bottom:12px; flex-wrap:wrap; }
.prof-meta-item { display:flex; align-items:center; gap:5px; color:#64748b; font-size:13px; }
.prof-meta-item i { color:#475569; }
.prof-chip-row { display:flex; gap:8px; flex-wrap:wrap; }
.prof-chip { display:inline-flex; align-items:center; gap:5px; padding:4px 12px; border-radius:20px; font-size:11px; font-weight:600; }
.prof-chip-role { background:rgba(79,156,255,0.15); color:#4f9cff; border:1px solid rgba(79,156,255,0.2); }
.prof-chip-active { background:rgba(16,185,129,0.15); color:#10b981; border:1px solid rgba(16,185,129,0.2); }
.prof-chip-active i { font-size:7px; animation:livePulse 1.5s infinite; }
.prof-chip-verified { background:rgba(16,185,129,0.12); color:#10b981; border:1px solid rgba(16,185,129,0.2); }
.prof-chip-warn { background:rgba(245,158,11,0.12); color:#f59e0b; border:1px solid rgba(245,158,11,0.2); }
@keyframes livePulse { 0%,100%{opacity:1} 50%{opacity:.3} }

/* Stats */
.prof-stats-row { position:relative; z-index:2; display:flex; align-items:center; gap:0; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.06); border-radius:16px; padding:16px 30px; width:fit-content; gap:24px; }
.prof-stat { text-align:center; }
.prof-stat-value { font-size:22px; font-weight:800; color:white; }
.prof-stat-label { font-size:11px; color:#64748b; margin-top:2px; text-transform:uppercase; letter-spacing:0.5px; }
.prof-stat-divider { width:1px; height:36px; background:rgba(255,255,255,0.08); }

/* ══════ BODY ══════ */
.prof-body { display:grid; grid-template-columns: 240px 1fr; gap:24px; }

/* ── NAV ── */
.prof-nav { display:flex; flex-direction:column; gap:4px; }
.prof-nav-item {
    display:flex; align-items:center; gap:12px; padding:13px 16px;
    border-radius:14px; text-decoration:none; color:#64748b;
    border:1px solid transparent; transition:all 0.25s; position:relative; overflow:hidden;
}
.prof-nav-item::before {
    content:''; position:absolute; left:0; top:0; bottom:0; width:3px;
    background:var(--nav-color,#4f9cff); border-radius:0 4px 4px 0;
    transform:scaleY(0); transition:transform 0.25s;
}
.prof-nav-item:hover, .prof-nav-item.active {
    background:rgba(255,255,255,0.04); color:white;
    border-color:rgba(255,255,255,0.06);
}
.prof-nav-item.active::before, .prof-nav-item:hover::before { transform:scaleY(1); }
.prof-nav-item.active .prof-nav-icon { color:var(--nav-color); }
.prof-nav-icon { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:16px; background:rgba(255,255,255,0.04); flex-shrink:0; transition:all 0.25s; }
.prof-nav-label { flex:1; font-size:14px; font-weight:500; }
.prof-nav-arrow { font-size:11px; color:#334155; transition:transform 0.2s; }
.prof-nav-item.active .prof-nav-arrow, .prof-nav-item:hover .prof-nav-arrow { transform:translateX(3px); }

/* ── PANEL ── */
.prof-panel {
    background:rgba(15,23,42,0.6); border:1px solid rgba(255,255,255,0.07);
    border-radius:20px; padding:28px;
    backdrop-filter:blur(10px); animation:panelIn 0.3s ease;
}
@keyframes panelIn { from{opacity:0; transform:translateY(8px);} to{opacity:1; transform:translateY(0);} }

.prof-panel-header { display:flex; align-items:center; gap:16px; margin-bottom:24px; padding-bottom:20px; border-bottom:1px solid rgba(255,255,255,0.07); }
.prof-panel-icon { width:46px; height:46px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.prof-panel-header h3 { font-size:18px; font-weight:700; color:white; margin:0 0 3px; }
.prof-panel-header p { color:#64748b; font-size:13px; margin:0; }

/* Alerts */
.prof-alert { display:flex; align-items:center; gap:10px; padding:12px 16px; border-radius:12px; font-size:13px; margin-bottom:20px; }
.prof-alert-success { background:rgba(16,185,129,0.12); color:#10b981; border:1px solid rgba(16,185,129,0.2); }
.prof-alert-error { background:rgba(239,68,68,0.1); color:#f87171; border:1px solid rgba(239,68,68,0.2); }

/* Form sections */
.prof-form-section { margin-bottom:24px; }
.prof-form-section-label { display:flex; align-items:center; gap:8px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:1px; margin-bottom:16px; padding-left:8px; border-left:2px solid rgba(99,102,241,0.5); }
.prof-field-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.prof-field { display:flex; flex-direction:column; gap:7px; }
.prof-field.full { grid-column:1/-1; }
.prof-field label { color:#94a3b8; font-size:13px; font-weight:500; }
.prof-input {
    background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08);
    color:white; padding:11px 14px; border-radius:10px; font-size:14px; width:100%;
    outline:none; transition:all 0.25s; font-family:inherit;
}
.prof-input:focus { border-color:rgba(99,102,241,0.5); background:rgba(99,102,241,0.06); box-shadow:0 0 0 3px rgba(99,102,241,0.1); }
.prof-input.has-icon { padding-left:40px; }
textarea.prof-input { resize:vertical; }
.prof-input-icon-wrap { position:relative; }
.prof-input-icon-wrap > i:first-child { position:absolute; left:13px; top:50%; transform:translateY(-50%); color:#475569; font-size:14px; }
textarea + i { top:14px; transform:none; }
.prof-eye { position:absolute; right:13px; top:50%; transform:translateY(-50%); color:#475569; cursor:pointer; font-size:14px; transition:color 0.2s; }
.prof-eye:hover { color:#94a3b8; }

/* Gender */
.prof-gender-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.prof-gender-card input { display:none; }
.pgc-inner { display:flex; align-items:center; justify-content:center; gap:10px; padding:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); border-radius:10px; color:#94a3b8; font-size:14px; cursor:pointer; transition:all 0.25s; }
.prof-gender-card input:checked + .pgc-inner { background:rgba(99,102,241,0.1); border-color:rgba(99,102,241,0.4); color:white; }

/* Password requirements */
.prof-pw-reqs { background:rgba(15,23,42,0.8); border:1px solid rgba(255,255,255,0.06); border-radius:12px; padding:16px 20px; margin-bottom:20px; }
.prof-pw-reqs-title { color:#e2e8f0; font-size:13px; margin-bottom:12px; font-weight:500; }
.prof-pw-reqs-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; }
.prof-req { display:flex; align-items:center; gap:8px; color:#64748b; font-size:12px; transition:color 0.2s; }
.prof-req.valid { color:#10b981; }
.prof-req.valid i::before { content:"\f26a"; } /* bi-check-circle-fill */

/* Notification cards */
.prof-notif-card { display:flex; align-items:center; gap:16px; padding:18px 20px; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.06); border-radius:14px; margin-bottom:12px; transition:border-color 0.25s; }
.prof-notif-card:hover { border-color:rgba(255,255,255,0.12); }
.prof-notif-icon { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.prof-notif-text { flex:1; }
.prof-notif-title { color:#e2e8f0; font-weight:600; font-size:14px; margin-bottom:3px; }
.prof-notif-desc { color:#64748b; font-size:12px; }
.prof-toggle { position:relative; display:inline-block; width:44px; height:24px; cursor:pointer; }
.prof-toggle input { display:none; }
.prof-toggle-track { display:block; width:100%; height:100%; border-radius:24px; background:rgba(255,255,255,0.1); transition:background 0.3s; }
.prof-toggle-thumb { position:absolute; top:3px; left:3px; width:18px; height:18px; border-radius:50%; background:white; transition:transform 0.3s, box-shadow 0.3s; }
.prof-toggle input:checked + .prof-toggle-track { background:#6366f1; }
.prof-toggle input:checked + .prof-toggle-track .prof-toggle-thumb { transform:translateX(20px); box-shadow:0 0 8px rgba(99,102,241,0.5); }

/* PIN */
.prof-pin-section { margin-bottom:20px; }
.prof-pin-label { font-size:13px; color:#e2e8f0; margin-bottom:10px; font-weight:500; }
.pin-input-row { display:flex; gap:10px; }
.pin-box-sm { width:48px; height:54px; background:rgba(255,255,255,0.05); border:1.5px solid rgba(255,255,255,0.1); border-radius:12px; text-align:center; font-size:22px; font-weight:700; color:white; outline:none; transition:all 0.2s; }
.pin-box-sm:focus { border-color:#8b5cf6; background:rgba(139,92,246,0.1); box-shadow:0 0 0 3px rgba(139,92,246,0.15); }
.pin-change-error { color:#f87171; font-size:13px; min-height:20px; }

/* Transactions */
.prof-tx-list { display:flex; flex-direction:column; gap:10px; }
.prof-tx-item { display:flex; align-items:center; gap:14px; padding:16px; background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.06); border-radius:14px; transition:all 0.2s; }
.prof-tx-item:hover { background:rgba(255,255,255,0.05); border-color:rgba(255,255,255,0.1); }
.prof-tx-icon { width:38px; height:38px; border-radius:10px; background:rgba(255,255,255,0.05); display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
.prof-tx-body { flex:1; min-width:0; }
.prof-tx-name { color:#e2e8f0; font-weight:600; font-size:14px; margin-bottom:3px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.prof-tx-meta { display:flex; align-items:center; gap:6px; color:#475569; font-size:11px; flex-wrap:wrap; }
.prof-tx-code { color:#4f9cff; font-family:monospace; }
.prof-tx-right { text-align:right; flex-shrink:0; }
.prof-tx-amount { color:#e2e8f0; font-weight:700; font-size:14px; margin-bottom:4px; }
.prof-tx-status-badge { display:inline-block; padding:3px 9px; border-radius:20px; font-size:10px; font-weight:700; text-transform:uppercase; }
.tx-success { background:rgba(16,185,129,0.15); color:#10b981; }
.tx-pending { background:rgba(245,158,11,0.15); color:#f59e0b; }
.tx-failed  { background:rgba(239,68,68,0.12); color:#f87171; }

/* Empty state */
.prof-empty { text-align:center; padding:60px 20px; }
.prof-empty-icon { font-size:54px; color:#1e293b; margin-bottom:16px; }
.prof-empty-title { color:#e2e8f0; font-size:18px; font-weight:600; margin-bottom:6px; }
.prof-empty-sub { color:#475569; font-size:14px; }

/* Save button */
.prof-form-actions { display:flex; justify-content:flex-end; margin-top:24px; }
.prof-btn-save {
    display:inline-flex; align-items:center; gap:8px; padding:12px 24px;
    background:linear-gradient(135deg,#4f9cff,#8b5cf6); border:none; border-radius:12px;
    color:white; font-size:14px; font-weight:600; cursor:pointer; transition:all 0.3s;
    box-shadow:0 4px 16px rgba(79,156,255,0.3);
}
.prof-btn-save:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(79,156,255,0.4); }
.prof-btn-save:disabled { opacity:0.4; cursor:not-allowed; transform:none; }

/* Language Buttons */
.prof-lang-btn {
    display: flex; justify-content: space-between; align-items: center;
    background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);
    border-radius: 14px; padding: 14px 20px; width: 100%;
    color: #cbd5e1; font-weight: 500; font-size: 15px; cursor: pointer;
    transition: all 0.3s;
}
.prof-lang-btn:hover { background: rgba(20,184,166,0.1); border-color: rgba(20,184,166,0.4); color: white; transform: translateY(-2px); }
.prof-lang-name { font-family: 'Inter', sans-serif; }

</style>

<script>
function togglePassword(id) {
    const inp = document.getElementById(id);
    const iconEl = inp.parentElement.querySelector('.prof-eye i');
    if (inp.type === 'password') { inp.type = 'text'; iconEl.className = 'bi bi-eye-slash'; }
    else { inp.type = 'password'; iconEl.className = 'bi bi-eye'; }
}

function checkPasswordStrength(pw) {
    const rules = {
        'req-length':  pw.length >= 8,
        'req-number':  /\d/.test(pw),
        'req-special': /[!@#$%^&*(),.?":{}|<>]/.test(pw),
        'req-upper':   /[A-Z]/.test(pw)
    };
    for (const [id, valid] of Object.entries(rules)) {
        const el = document.getElementById(id);
        if (!el) continue;
        if (valid) { el.classList.add('valid'); el.querySelector('i').className = 'bi bi-check-circle-fill'; }
        else       { el.classList.remove('valid'); el.querySelector('i').className = 'bi bi-x-circle'; }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // Tab switching
    const navItems = document.querySelectorAll('.prof-nav-item[data-target]');
    const sections = document.querySelectorAll('.tab-section');

    function switchTab(targetId) {
        navItems.forEach(n => n.classList.toggle('active', n.dataset.target === targetId));
        sections.forEach(s => {
            if (s.id === targetId) { s.style.display = 'block'; s.style.animation = 'none'; requestAnimationFrame(() => { s.style.animation = ''; }); }
            else s.style.display = 'none';
        });
    }

    navItems.forEach(n => n.addEventListener('click', e => { e.preventDefault(); switchTab(n.dataset.target); }));

    // PIN inputs
    function setupPin(groupId, cb) {
        const g = document.getElementById(groupId);
        if (!g) return;
        const inputs = [...g.querySelectorAll('.pin-box-sm')];
        inputs.forEach((inp, i) => {
            inp.addEventListener('input', e => {
                inp.value = e.target.value.replace(/\D/g,'');
                if (inp.value && i < 5) inputs[i+1].focus();
                cb();
            });
            inp.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !inp.value && i > 0) { inputs[i-1].focus(); inputs[i-1].value=''; cb(); }
            });
            inp.addEventListener('paste', e => {
                e.preventDefault();
                const p = (e.clipboardData||window.clipboardData).getData('text').replace(/\D/g,'').slice(0,6);
                p.split('').forEach((c,j) => { if(inputs[j]) inputs[j].value=c; });
                if(p.length) inputs[Math.min(p.length,5)].focus();
                cb();
            });
        });
    }

    function getPin(id) {
        const g = document.getElementById(id);
        return g ? [...g.querySelectorAll('.pin-box-sm')].map(i=>i.value).join('') : '';
    }

    const changePinBtn = document.getElementById('changePinBtn');
    function checkPins() {
        if (changePinBtn) changePinBtn.disabled = !(getPin('currentPinGroup').length===6 && getPin('newPinGroup').length===6 && getPin('confirmNewPinGroup').length===6);
    }
    setupPin('currentPinGroup', checkPins);
    setupPin('newPinGroup', checkPins);
    setupPin('confirmNewPinGroup', checkPins);

    if (changePinBtn) {
        changePinBtn.addEventListener('click', () => {
            const newPin = getPin('newPinGroup'), conf = getPin('confirmNewPinGroup');
            const err = document.getElementById('changePinError');
            if (newPin !== conf) { err.textContent = 'PIN baru dan konfirmasi tidak cocok!'; return; }
            err.textContent = '';
            document.getElementById('currentPinValue').value = getPin('currentPinGroup');
            document.getElementById('newPinValue').value = newPin;
            changePinBtn.disabled = true;
            changePinBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan...';
            document.getElementById('changePinForm').submit();
        });
    }

    // Hash routing
    const hashMap = { '#security':'security-section', '#notifications':'notifications-section', '#change-pin':'change-pin-section', '#package-history':'package-history-section', '#language':'language-section' };
    switchTab(hashMap[window.location.hash] || 'personal-info-section');
});
</script>
@endsection
