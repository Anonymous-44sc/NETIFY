@extends('admin.layout.app')

@section('page-title', 'Paket Internet')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Paket Internet</h1>
            <p class="text-muted mb-0">Kelola paket layanan internet Anda</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPackageModal">
            <i class="bi bi-plus-lg me-2"></i>Tambah Paket Baru
        </button>
    </div>

    <!-- Stats Row -->
    <!-- <div class="row g-4 mb-4">
        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #4f9cff20, #4f9cff); color: #4f9cff;">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stats-value">{{ $packages->count() }}</div>
                <div class="stats-label">Total Paket</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #10b98120, #10b981); color: #10b981;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-value">{{ $packages->where('is_active', true)->count() }}</div>
                <div class="stats-label">Paket Aktif</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #f59e0b20, #f59e0b); color: #f59e0b;">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stats-value">{{ $packages->sum(function($p) { return $p->services->count(); }) }}</div>
                <div class="stats-label">Total Pelanggan</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #8b5cf620, #8b5cf6); color: #8b5cf6;">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <div class="stats-value">{{ $packages->max('speed_mbps') ?? 0 }} Mbps</div>
                <div class="stats-label">Kecepatan Tertinggi</div>
            </div>
        </div>
    </div> -->

    <!-- Package Cards Container -->
    <div class="packages-container">
        <!-- Filter Header -->
        <div class="packages-header">
            <h5 class="packages-title"><i class="bi bi-boxes me-2"></i>Paket Internet</h5>
            <div class="packages-filter">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="active">Aktif</button>
                <button class="filter-btn" data-filter="inactive">Tidak Aktif</button>
            </div>
        </div>
        
        <!-- Package Cards Grid -->
        <div class="packages-grid">
            @forelse($packages as $package)
                <div class="pricing-card {{ $package->type == 'premium' ? 'featured' : '' }}" data-status="{{ $package->is_active ? 'active' : 'inactive' }}" data-type="{{ $package->type }}" data-id="{{ $package->id }}">
                    <!-- Card Header with Gradient -->
                    @php
                        $headerGradient = match($package->type) {
                            'standard' => 'linear-gradient(135deg, #3b82f6, #06b6d4)',
                            'pro' => 'linear-gradient(135deg, #6366f1, #8b5cf6)',
                            'premium' => 'linear-gradient(135deg, #8b5cf6, #ec4899)',
                            'business' => 'linear-gradient(135deg, #f59e0b, #ef4444)',
                            'custom' => 'linear-gradient(135deg, #10b981, #14b8a6)',
                            default => 'linear-gradient(135deg, #10b981, #3b82f6)',
                        };
                    @endphp
                    <div class="pricing-header" style="background: {{ $headerGradient }};">
                        <div class="package-type">{{ strtoupper($package->type ?? 'BASIC') }}</div>
                        <div class="package-price">
                            <span class="currency">Rp</span>
                            <span class="amount">{{ number_format($package->price, 0, ',', '.') }}</span>
                            <span class="period">/bulan</span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="pricing-body">
                        <h5 class="package-name">{{ $package->package_name }}</h5>
                        
                        <div class="feature-list-container">
                            <ul class="feature-list">
                                @if($package->features && is_array($package->features))
                                    @foreach($package->features as $feature)
                                        <li><i class="bi bi-check-circle-fill"></i> {{ $feature }}</li>
                                    @endforeach
                                @else
                                    <li class="text-muted"><i class="bi bi-info-circle"></i> Tidak ada fitur</li>
                                @endif
                            </ul>
                        </div>

                        @if($package->description)
                            <p class="package-desc">{{ Str::limit($package->description, 80) }}</p>
                        @endif

                        <div class="subscriber-count">
                            <i class="bi bi-people-fill"></i>
                            <span>{{ $package->services->count() }} pelanggan</span>
                        </div>
                        
                        @if($package->type === 'custom' && $package->assignedUser)
                            <div class="assigned-user-badge" style="margin-top: 12px; padding: 8px 12px; background: rgba(16, 185, 129, 0.15); border-radius: 8px; border: 1px solid rgba(16, 185, 129, 0.3);">
                                <i class="bi bi-person-check" style="color: #10b981;"></i>
                                <span style="font-size: 12px; color: #10b981; font-weight: 500;">Dugunakan oleh: {{ $package->assignedUser->name }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Card Footer -->
                    <div class="pricing-footer">
                        <div class="status-badge {{ $package->is_active ? 'active' : 'inactive' }}">
                            <i class="bi {{ $package->is_active ? 'bi-check-circle' : 'bi-x-circle' }}"></i>
                            {{ $package->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </div>
                        <div class="action-buttons">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary text-white" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border: 1px solid rgba(59, 130, 246, 0.3);">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end futuristic-modal" style="min-width: 200px;">
                                    <li><button class="dropdown-item text-light" onclick="editPackage({{ $package->id }})"><i class="bi bi-pencil me-2 text-primary"></i>Edit Paket</button></li>
                                    <li>
                                        <button class="dropdown-item text-light" onclick="togglePublic({{ $package->id }})">
                                            <i class="bi {{ $package->is_public ? 'bi-eye-slash-fill text-warning' : 'bi-eye-fill text-success' }} me-2"></i>
                                            {{ $package->is_public ? 'Sembunyikan dari Publik' : 'Tampilkan di Publik' }}
                                        </button>
                                    </li>
                                    <li><hr class="dropdown-divider" style="border-color: rgba(255,255,255,0.1);"></li>
                                    <li><button class="dropdown-item text-danger" onclick="deletePackage({{ $package->id }}, '{{ $package->package_name }}')"><i class="bi bi-trash me-2"></i>Hapus Paket</button></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-box-seam"></i>
                    <h5>Tidak ada paket ditemukan</h5>
                    <p>Mulai dengan membuat paket internet pertama Anda</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPackageModal">
                        <i class="bi bi-plus-lg me-2"></i>Buat Paket
                    </button>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Package Descriptions Table -->
    <!-- Package Descriptions Table (Flat Design) -->
    <div class="packages-container flat-table-container mt-4">
        <div class="table-responsive">
            <table class="table flat-table">
                <thead>
                    <tr>
                        <th>PACKAGE</th>
                        <th>TYPE</th>
                        <th>STATUS</th>
                        <th>SUBSCRIBERS</th>
                        <th class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $package)
                    <tr>
                        <td>
                            <div class="fw-bold text-white mb-1" style="font-size: 14px;">{{ $package->package_name }}</div>
                            <div class="text-muted" style="font-size: 12px;">Rp{{ number_format($package->price, 0, ',', '.') }}/{{ $package->duration }} Hari</div>
                        </td>
                        <td style="color: #94a3b8; font-size: 13px;">
                            {{ ucfirst($package->type) }}
                        </td>
                        <td>
                            @if($package->is_active)
                                <span class="flat-badge active">Active</span>
                            @else
                                <span class="flat-badge inactive">Inactive</span>
                            @endif
                        </td>
                        <td style="color: #94a3b8; font-size: 13px;">
                            {{ $package->services->count() }} Users
                        </td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn-flat action-edit" onclick="editPackage({{ $package->id }})">
                                    <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                </button>
                                <button class="btn-flat action-delete" onclick="deletePackage({{ $package->id }}, '{{ addslashes($package->package_name) }}')">
                                    <i class="bi bi-trash-fill" style="font-size: 12px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data paket.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

<!-- Create Package Modal -->
<div class="modal fade" id="createPackageModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content futuristic-modal">
            <form action="{{ route('admin.packages.store') }}" method="POST" id="createPackageForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Buat Paket Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Paket <span class="text-danger">*</span></label>
                            <input type="text" name="package_name" class="form-control" placeholder="cth. Premium Plus" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe Paket <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="basic">Basic</option>
                                <option value="standard">Standard</option>
                                <option value="pro">Pro</option>
                                <option value="premium">Premium</option>
                                <option value="business">Business</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" placeholder="cth. 150000" step="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kecepatan (Mbps) <span class="text-danger">*</span></label>
                            <input type="number" name="speed_mbps" class="form-control" placeholder="cth. 100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Durasi (Hari) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" class="form-control" value="30" required>
                        </div>
                        <div class="col-md-6" id="createAssignUserWrapper" style="display: none;">
                            <label class="form-label">Tetapkan ke Pengguna <small class="text-muted">(Khusus Custom)</small></label>
                            <select name="assigned_user_id" class="form-select">
                                <option value="">-- Pilih Pengguna --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Deskripsi singkat paket"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Fitur <small class="text-muted">(geser untuk urutkan)</small></label>
                            <div id="featuresContainer" class="sortable-container">
                                <div class="feature-input-row mb-2">
                                    <div class="input-group">
                                        <span class="input-group-text drag-handle" style="cursor: grab;"><i class="bi bi-grip-vertical"></i></span>
                                        <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                                        <input type="text" name="features[]" class="form-control" placeholder="cth. Support 24/7">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeFeature(this)" disabled><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addFeature()">
                                <i class="bi bi-plus-lg me-1"></i>Tambah Fitur
                            </button>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                                <label class="form-check-label" for="is_active">Aktif (terlihat oleh pelanggan)</label>
                            </div>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_public" id="is_public">
                                <label class="form-check-label" for="is_public">Publik (terlihat di halaman utama)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Buat Paket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Package Modal -->
<div class="modal fade" id="editPackageModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content futuristic-modal">
            <form id="editPackageForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Package</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Will be loaded via AJAX -->
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* Packages Container Box */
.packages-container {
    background: linear-gradient(145deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.8) 100%);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 20px;
}

.packages-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(59, 130, 246, 0.15);
}

.packages-title {
    color: #f1f5f9;
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
}

.packages-filter {
    display: flex;
    gap: 8px;
}

.filter-btn {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.2);
    color: #94a3b8;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.filter-btn:hover {
    background: rgba(59, 130, 246, 0.2);
    color: #e2e8f0;
}

.filter-btn.active {
    background: linear-gradient(135deg, #3b82f6, #06b6d4);
    border-color: transparent;
    color: #ffffff;
}

/* Empty State */
.empty-state {
    width: 100%;
    text-align: center;
    padding: 60px 20px;
    color: #94a3b8;
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

.empty-state h5 {
    color: #e2e8f0;
    margin-bottom: 8px;
}

.empty-state p {
    margin-bottom: 20px;
}

/* Flat Table Design */
.flat-table-container {
    background: #0d1627;
    border: 1px solid rgba(255, 255, 255, 0.03);
    border-radius: 8px;
    padding: 0;
    overflow: hidden;
}
.flat-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}
.flat-table th {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 16px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    background: transparent;
}
.flat-table td {
    padding: 16px 20px;
    vertical-align: middle;
    border-bottom: 1px solid rgba(255, 255, 255, 0.02);
    background: transparent;
}
.flat-table tbody tr {
    transition: background 0.2s;
}
.flat-table tbody tr:hover {
    background: rgba(255, 255, 255, 0.02);
}
.flat-badge {
    padding: 4px 10px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 500;
}
.flat-badge.active {
    border: 1px solid #059669;
    color: #10b981;
    background: rgba(5, 150, 105, 0.1);
}
.flat-badge.inactive {
    border: 1px solid rgba(239, 68, 68, 0.5);
    color: #ef4444;
    background: rgba(220, 38, 38, 0.1);
}
.btn-flat {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}
.action-edit {
    background: #eab308;
    color: #422006;
}
.action-edit:hover {
    background: #facc15;
}
.action-delete {
    background: transparent;
    border: 1px solid rgba(239, 68, 68, 0.4);
    color: #ef4444;
}
.action-delete:hover {
    background: rgba(239, 68, 68, 0.15);
}

/* Pricing Card Styles - Futuristic Design */
.packages-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    justify-content: space-between;
}

.pricing-card {
    background: linear-gradient(145deg, #1a2332 0%, #0f1520 50%, #0a0f18 100%);
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.4s ease;
    display: flex;
    flex-direction: column;
    position: relative;
    border: 1px solid rgba(59, 130, 246, 0.15);
    width: 275px;
    flex-shrink: 0;
}

/* Animated Rotating Border Effect */
/* animated Rotating Border Effect - COMPATIBLE VERSION */
.pricing-card {
    position: relative;
    overflow: hidden; /* Ensures the oversized spinner is cropped */
    z-index: 0;
}

.pricing-card::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    /* Make it HUGE to ensure it covers the card at all angles even if card is rectangular */
    width: 500%; 
    height: 500%; 
    /* Use variables for colors, ensuring continuous gradient */
    background: conic-gradient(
        from 0deg,
        transparent 0%,
        var(--card-border-color, rgba(59, 130, 246, 0.3)) 10%,
        var(--card-border-color-bright, rgba(59, 130, 246, 1)) 20%,
        transparent 30%,
        transparent 100%
    );
    /* Simple transform rotation - works everywhere */
    animation: simpleRotate 4s linear infinite; /* Increased to 4s for smoother feel */
    z-index: -2;
    transform-origin: center;
    filter: blur(10px); /* Makes the light smooth and glowing instead of sharp */
}

.pricing-card::after {
    content: '';
    position: absolute;
    /* This defines border thickness */
    inset: 2px; 
    border-radius: 18px; /* Slightly smaller than card's 20px */
    background: linear-gradient(145deg, #1a2332 0%, #0f1520 50%, #0a0f18 100%);
    z-index: -1;
}

@keyframes simpleRotate {
    from { transform: translate(-50%, -50%) rotate(0deg); }
    to { transform: translate(-50%, -50%) rotate(360deg); }
}

/* Remove old @property fallback since we use transform */

/* Card type specific border colors - MATCHING HEADER COLORS */
/* Basic: Blue/Cyan (Default) */
.pricing-card[data-type="basic"] { --card-border-color: rgba(59, 130, 246, 0.6); --card-border-color-bright: rgba(59, 130, 246, 1); }
/* Standard: Blue/Cyan */
.pricing-card[data-type="standard"] { --card-border-color: rgba(6, 182, 212, 0.6); --card-border-color-bright: rgba(6, 182, 212, 1); }
/* Pro: Indigo/Purple */
.pricing-card[data-type="pro"] { --card-border-color: rgba(99, 102, 241, 0.6); --card-border-color-bright: rgba(139, 92, 246, 1); }
/* Premium: Violet/Pink */
.pricing-card[data-type="premium"] { --card-border-color: rgba(139, 92, 246, 0.6); --card-border-color-bright: rgba(236, 72, 153, 1); }
/* Business: Orange/Red */
.pricing-card[data-type="business"] { --card-border-color: rgba(245, 158, 11, 0.6); --card-border-color-bright: rgba(239, 68, 68, 1); }
/* Custom: Green/Teal */
/* Stop ALL animations when hovering the grid container */
.packages-grid:hover .pricing-card::before {
    animation-play-state: paused;
    opacity: 0.4; /* Dim others slightly */
    transition: opacity 0.3s ease;
}

/* BUT keep the specific hovered card running and bright */
.packages-grid .pricing-card:hover::before {
    animation-play-state: running;
    opacity: 1;
}

.pricing-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 
        0 30px 60px rgba(0, 0, 0, 0.4),
        0 0 40px rgba(59, 130, 246, 0.15),
        inset 0 0 30px rgba(59, 130, 246, 0.05);
    z-index: 10; /* Bring to front */
    cursor: grab;
}

.pricing-card:active {
    cursor: grabbing;
}

.pricing-card.featured::before {
    background: linear-gradient(180deg, 
        rgba(139, 92, 246, 0.3) 0%, 
        rgba(139, 92, 246, 0.5) 50%,
        rgba(236, 72, 153, 0.6) 100%);
}

.pricing-header {
    padding: 20px 20px 15px;
    text-align: center;
    position: relative;
    z-index: 1;
}

.package-type {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    color: #e2e8f0;
    margin-bottom: 15px;
    text-transform: uppercase;
}

.package-price {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 2px;
    margin-bottom: 5px;
}

.package-price .currency {
    font-size: 18px;
    font-weight: 600;
    color: #e2e8f0;
    align-self: flex-start;
    margin-top: 6px;
    margin-right: 2px;
}

.package-price .amount {
    font-size: 32px;
    font-weight: 700;
    line-height: 1;
    background: linear-gradient(180deg, #f8fafc 0%, #cbd5e1 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.package-price .period {
    font-size: 13px;
    font-weight: 500;
    color: #cbd5e1;
    text-transform: lowercase;
    margin-left: 4px;
    align-self: flex-end;
    margin-bottom: 6px;
}

.pricing-body {
    padding: 15px 20px;
    flex: 1;
    position: relative;
    z-index: 1;
}

.package-name {
    color: #f1f5f9;
    font-weight: 600;
    font-size: 15px;
    margin-bottom: 12px;
    text-align: center;
}

/* Scrollable Feature List Container */
.feature-list-container {
    max-height: 120px;
    overflow-y: auto;
    margin-bottom: 15px;
    padding-right: 5px;
}

.feature-list-container::-webkit-scrollbar {
    width: 4px;
}

.feature-list-container::-webkit-scrollbar-track {
    background: rgba(59, 130, 246, 0.1);
    border-radius: 2px;
}

.feature-list-container::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.4);
    border-radius: 2px;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.feature-list li {
    padding: 6px 0;
    color: #e2e8f0;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    border-bottom: 1px solid rgba(59, 130, 246, 0.1);
}

.feature-list li:last-child {
    border-bottom: none;
}

.feature-list li i {
    color: #10b981;
    font-size: 12px;
}

.package-desc {
    color: #94a3b8;
    font-size: 11px;
    margin-bottom: 10px;
    text-align: center;
}

.subscriber-count {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px;
    background: rgba(59, 130, 246, 0.1);
    border-radius: 6px;
    color: #60a5fa;
    font-size: 12px;
    font-weight: 500;
}

.pricing-footer {
    padding: 15px 25px;
    border-top: 1px solid rgba(59, 130, 246, 0.15);
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 1;
}

.status-badge {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 20px;
}

.status-badge.active {
    background: rgba(16, 185, 129, 0.15);
    color: #10b981;
}

.status-badge.inactive {
    background: rgba(239, 68, 68, 0.15);
    color: #ef4444;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

/* Futuristic Modal Styling */
.futuristic-modal {
    background: linear-gradient(180deg, #0d1a2d 0%, #0a1628 50%, #06101a 100%) !important;
    border: 1px solid rgba(59, 130, 246, 0.3) !important;
    border-radius: 24px !important;
    box-shadow: 
        0 0 60px rgba(59, 130, 246, 0.15),
        0 0 100px rgba(59, 130, 246, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.05) !important;
    overflow: hidden;
}

.futuristic-modal::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60%;
    height: 200px;
    background: radial-gradient(ellipse at center, rgba(59, 130, 246, 0.2) 0%, transparent 70%);
    pointer-events: none;
}

.futuristic-modal .modal-header {
    background: transparent;
    border-bottom: 1px solid rgba(59, 130, 246, 0.2);
    padding: 20px 30px;
    position: relative;
    z-index: 1;
}

.futuristic-modal .modal-title {
    color: #ffffff !important;
    font-weight: 600;
    font-size: 18px;
}

.futuristic-modal .modal-body {
    padding: 25px 30px;
    position: relative;
    z-index: 1;
}

.futuristic-modal .modal-footer {
    background: transparent;
    border-top: 1px solid rgba(59, 130, 246, 0.2);
    padding: 20px 30px;
    position: relative;
    z-index: 1;
}

.futuristic-modal .btn-secondary {
    background: rgba(71, 85, 105, 0.3);
    border: 1px solid rgba(148, 163, 184, 0.3);
    color: #94a3b8;
}

.futuristic-modal .btn-secondary:hover {
    background: rgba(71, 85, 105, 0.5);
    border-color: rgba(148, 163, 184, 0.5);
    color: #e2e8f0;
}

.modal-backdrop.show {
    opacity: 0.8;
    background: #030712;
}

/* Custom Number Input Arrows - Soft & Rounded */
input[type="number"] {
    -moz-appearance: textfield;
}

input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Custom wrapper for number inputs with soft arrows */
.futuristic-modal input[type="number"],
.modal-content input[type="number"] {
    position: relative;
    padding-right: 35px;
}

/* Form Select - Single Soft Arrow */
.futuristic-modal .form-select,
.modal-content .form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
    background-size: 16px;
    background-position: right 12px center;
    background-repeat: no-repeat;
    padding-right: 40px;
    border-radius: 10px;
}

.futuristic-modal .form-control,
.modal-content .form-control {
    border-radius: 10px;
}

/* Input Group Styling */
.input-group-text {
    background: rgba(59, 130, 246, 0.15);
    border: 1px solid rgba(59, 130, 246, 0.2);
    color: #10b981;
    border-radius: 10px 0 0 10px !important;
}

.input-group .form-control {
    border-radius: 0 !important;
}

.input-group .btn {
    border-radius: 0 10px 10px 0 !important;
}

.feature-input-row .input-group {
    transition: all 0.2s ease;
}

.feature-input-row .input-group:hover {
    box-shadow: 0 0 10px rgba(59, 130, 246, 0.1);
}

/* Sortable drag styling */
.sortable-ghost {
    opacity: 0.4;
    background: rgba(59, 130, 246, 0.2);
    border-radius: 8px;
}

.drag-handle:hover {
    background: rgba(59, 130, 246, 0.3) !important;
    color: #3b82f6;
}

.feature-input-row {
    transition: transform 0.15s ease;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
// Initialize Sortable on feature containers
document.addEventListener('DOMContentLoaded', function() {
    initSortable('featuresContainer');
    
    // Initialize Sortable on Packages Grid
    const packagesGrid = document.querySelector('.packages-grid');
    if (packagesGrid) {
        new Sortable(packagesGrid, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            handle: '.pricing-card', // Make the whole card draggable or use a handle if preferred
            onEnd: function (evt) {
                // Get order
                let order = [];
                document.querySelectorAll('.packages-grid .pricing-card').forEach((card) => {
                    order.push(card.getAttribute('data-id'));
                });
                
                // Send via AJAX
                fetch('{{ route("admin.packages.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ order: order })
                }).then(response => {
                    if (response.ok) {
                        // Optional: Show toast
                        console.log('Order updated');
                    }
                });
            }
        });
    }

    // Toggle user dropdown for Custom type in CREATE modal
    const createTypeSelect = document.querySelector('#createPackageModal select[name="type"]');
    const createUserWrapper = document.getElementById('createAssignUserWrapper');
    
    if (createTypeSelect && createUserWrapper) {
        createTypeSelect.addEventListener('change', function() {
            createUserWrapper.style.display = this.value === 'custom' ? 'block' : 'none';
        });
    }
});

function initSortable(containerId) {
    const container = document.getElementById(containerId);
    if (container && typeof Sortable !== 'undefined') {
        new Sortable(container, {
            handle: '.drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost'
        });
    }
}

// Add Feature Input
function addFeature(container = 'featuresContainer') {
    const containerId = typeof container === 'string' ? container : 'featuresContainer';
    const featuresContainer = document.getElementById(containerId);
    const newRow = document.createElement('div');
    newRow.className = 'feature-input-row mb-2';
    newRow.innerHTML = `
        <div class="input-group">
            <span class="input-group-text drag-handle" style="cursor: grab;"><i class="bi bi-grip-vertical"></i></span>
            <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
            <input type="text" name="features[]" class="form-control" placeholder="e.g. Free Installation">
            <button type="button" class="btn btn-outline-danger" onclick="removeFeature(this)"><i class="bi bi-trash"></i></button>
        </div>
    `;
    featuresContainer.appendChild(newRow);
    updateDeleteButtons(containerId);
}

// Remove Feature Input
function removeFeature(button) {
    const row = button.closest('.feature-input-row');
    const container = row.parentElement;
    row.remove();
    updateDeleteButtons(container.id);
}

// Update delete button states
function updateDeleteButtons(containerId) {
    const container = document.getElementById(containerId);
    const rows = container.querySelectorAll('.feature-input-row');
    rows.forEach((row, index) => {
        const deleteBtn = row.querySelector('.btn-outline-danger');
        deleteBtn.disabled = rows.length <= 1;
    });
}

// Edit Package
function editPackage(id) {
    const modal = new bootstrap.Modal(document.getElementById('editPackageModal'));
    const form = document.getElementById('editPackageForm');
    const modalBody = document.querySelector('#editPackageModal .modal-body');
    
    modalBody.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    modal.show();
    
    fetch(`/admin/packages/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            form.action = `/admin/packages/${id}`;
            
            // Generate feature inputs HTML
            let featuresHtml = '';
            if (data.features && data.features.length > 0) {
                data.features.forEach((feature, index) => {
                    featuresHtml += `
                        <div class="feature-input-row mb-2">
                            <div class="input-group">
                                <span class="input-group-text drag-handle" style="cursor: grab;"><i class="bi bi-grip-vertical"></i></span>
                                <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                                <input type="text" name="features[]" class="form-control" value="${feature}">
                                <button type="button" class="btn btn-outline-danger" onclick="removeFeature(this)" ${data.features.length <= 1 ? 'disabled' : ''}><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    `;
                });
            } else {
                featuresHtml = `
                    <div class="feature-input-row mb-2">
                        <div class="input-group">
                            <span class="input-group-text drag-handle" style="cursor: grab;"><i class="bi bi-grip-vertical"></i></span>
                            <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                            <input type="text" name="features[]" class="form-control" placeholder="e.g. 24/7 Support">
                            <button type="button" class="btn btn-outline-danger" onclick="removeFeature(this)" disabled><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                `;
            }
            
            modalBody.innerHTML = `
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="package_name" class="form-control" value="${data.package_name}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tipe Paket <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="basic" ${data.type === 'basic' ? 'selected' : ''}>Basic</option>
                            <option value="standard" ${data.type === 'standard' ? 'selected' : ''}>Standard</option>
                            <option value="pro" ${data.type === 'pro' ? 'selected' : ''}>Pro</option>
                            <option value="premium" ${data.type === 'premium' ? 'selected' : ''}>Premium</option>
                            <option value="business" ${data.type === 'business' ? 'selected' : ''}>Business</option>
                            <option value="custom" ${data.type === 'custom' ? 'selected' : ''}>Custom</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" value="${data.price}" step="1" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kecepatan (Mbps) <span class="text-danger">*</span></label>
                        <input type="number" name="speed_mbps" class="form-control" value="${data.speed_mbps}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Durasi (Hari) <span class="text-danger">*</span></label>
                        <input type="number" name="duration" class="form-control" value="${data.duration}" required>
                    </div>
                    <div class="col-md-6" id="editAssignUserWrapper" style="display: ${data.type === 'custom' ? 'block' : 'none'};">
                        <label class="form-label">Tetapkan ke Pengguna <small class="text-muted">(Khusus Custom)</small></label>
                        <select name="assigned_user_id" class="form-select" id="editAssignedUser">
                            <option value="">-- Pilih Pengguna --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" ${data.assigned_user_id == {{ $user->id }} ? 'selected' : ''}>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="2">${data.description || ''}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Fitur</label>
                        <div id="editFeaturesContainer">
                            ${featuresHtml}
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="addFeature('editFeaturesContainer')">
                            <i class="bi bi-plus-lg me-1"></i>Tambah Fitur
                        </button>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" ${data.is_active ? 'checked' : ''}>
                            <label class="form-check-label" for="edit_is_active">Aktif (terlihat oleh pelanggan)</label>
                        </div>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_public" id="edit_is_public" ${data.is_public ? 'checked' : ''}>
                             <input type="hidden" name="is_public_present" value="1">
                            <label class="form-check-label" for="edit_is_public">Publik (terlihat di halaman utama)</label>
                        </div>
                    </div>
                </div>
            `;
            
            // Initialize sortable for edit modal
            setTimeout(() => {
                initSortable('editFeaturesContainer');
                initEditModalTypeListener();
            }, 100);
        })
        .catch(error => {
            console.error('Error:', error);
            modalBody.innerHTML = '<div class="alert alert-danger">Error loading package data</div>';
        });
}

// Toggle user dropdown in edit modal when type changes
function initEditModalTypeListener() {
    const typeSelect = document.querySelector('#editPackageModal select[name="type"]');
    const userWrapper = document.getElementById('editAssignUserWrapper');
    
    if (typeSelect && userWrapper) {
        typeSelect.addEventListener('change', function() {
            userWrapper.style.display = this.value === 'custom' ? 'block' : 'none';
        });
    }
}

// Delete Package
// Delete Package
function deletePackage(id, name) {
    Swal.fire({
        title: `Hapus Paket "${name}"?`,
        text: "Tindakan ini tidak dapat dibatalkan. Berhati-hatilah jika paket ini aktif.",
        icon: 'warning',
        background: '#0f172a',
        color: '#e2e8f0',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#475569',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        focusCancel: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/packages/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success Toast
                    showToast('success', 'Terhapus!', data.message || `"${name}" telah berhasil dihapus.`);
                    
                    // Remove card with animation
                    const card = document.querySelector(`.pricing-card[data-id="${id}"]`);
                    if (card) {
                        card.style.transform = 'scale(0.8)';
                        card.style.opacity = '0';
                        setTimeout(() => card.remove(), 300);
                    }
                } else {
                    showToast('error', 'Gagal!', data.message || 'Gagal menghapus paket');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Error!', 'Terjadi kesalahan sistem.');
            });
        }
    });
}

// Toggle Public Visibility
function togglePublic(id) {
    // Optimistic UI update or just reload
    fetch(`/admin/packages/${id}/toggle-public`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', 'Diperbarui', data.message);
            setTimeout(() => location.reload(), 500);
        } else {
             showToast('error', 'Error', 'Gagal memperbarui visibilitas');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('error', 'Error', 'Koneksi gagal');
    });
}

// Filter Packages
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Update active button
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const filter = this.dataset.filter;
        const cards = document.querySelectorAll('.pricing-card');
        
        cards.forEach(card => {
            if (filter === 'all') {
                card.style.display = 'flex';
            } else {
                card.style.display = card.dataset.status === filter ? 'flex' : 'none';
            }
        });
    });
});
</script>
@endpush

