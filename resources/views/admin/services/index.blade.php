@extends('admin.layout.app')

@section('page-title', 'Services')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Service Management</h1>
            <p class="text-muted mb-0">Manage all customer subscriptions</p>
        </div>
    </div>

    <!-- Stats Row -->
    <!-- <div class="row g-4 mb-4">
        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #4f9cff20, #4f9cff); color: #4f9cff;">
                    <i class="bi bi-wifi"></i>
                </div>
                <div class="stats-value">{{ $services->total() }}</div>
                <div class="stats-label">Total Services</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #10b98120, #10b981); color: #10b981;">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-value">{{ \App\Models\Service::where('status', 'active')->count() }}</div>
                <div class="stats-label">Active</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #f59e0b20, #f59e0b); color: #f59e0b;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stats-value">{{ \App\Models\Service::where('status', 'pending')->count() }}</div>
                <div class="stats-label">Pending Approval</div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6">
            <div class="stats-card">
                <div class="stats-icon" style="background: linear-gradient(135deg, #ef444420, #ef4444); color: #ef4444;">
                    <i class="bi bi-pause-circle"></i>
                </div>
                <div class="stats-value">{{ \App\Models\Service::where('status', 'suspended')->count() }}</div>
                <div class="stats-label">Suspended</div>
            </div>
        </div>
    </div> -->

    <!-- Services Table -->
    <div class="admin-table">
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-semibold mb-0">All Services</h5>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" style="width: 150px;" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Package</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($service->user && $service->user->profile_picture)
                                        <img src="{{ asset('storage/' . $service->user->profile_picture) }}" 
                                             alt="{{ $service->user->name }}" 
                                             class="rounded-circle me-3 object-fit-cover"
                                             style="width: 36px; height: 36px;">
                                    @else
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3"
                                            style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($service->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $service->user->name ?? 'Unknown' }}</div>
                                        <div class="text-muted small">{{ $service->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($service->package)
                                    <div class="fw-semibold" style="color: #3b82f6;">{{ $service->package->package_name }}</div>
                                    <div class="text-muted small">Rp{{ number_format($service->package->price, 0, ',', '.') }}/{{ $service->package->duration ?? 30 }} Hari</div>
                                @else
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-box-seam" style="color: #14b8a6;"></i>
                                        <div>
                                            <div class="fw-semibold" style="color: #14b8a6;">
                                                @php
                                                    $customName = 'Custom Package';
                                                    if (preg_match('/Custom:\s*(.*?(?=\.\s*Kode:|\.|Kode:))/', $service->notes, $matches)) {
                                                        $customName = 'Custom (' . trim($matches[1]) . ')';
                                                    }
                                                @endphp
                                                {{ $customName }}
                                            </div>
                                            <div class="text-muted small">Rp{{ number_format($service->monthly_fee ?? 0, 0, ',', '.') }}/30 Hari</div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => ['bg' => 'rgba(245, 158, 11, 0.15)', 'color' => '#f59e0b', 'border' => 'rgba(245, 158, 11, 0.3)'],
                                        'active' => ['bg' => 'rgba(16, 185, 129, 0.15)', 'color' => '#10b981', 'border' => 'rgba(16, 185, 129, 0.3)'],
                                        'suspended' => ['bg' => 'rgba(239, 68, 68, 0.15)', 'color' => '#ef4444', 'border' => 'rgba(239, 68, 68, 0.3)'],
                                        'cancelled' => ['bg' => 'rgba(100, 116, 139, 0.15)', 'color' => '#64748b', 'border' => 'rgba(100, 116, 139, 0.3)'],
                                        'expired' => ['bg' => 'rgba(156, 163, 175, 0.15)', 'color' => '#9ca3af', 'border' => 'rgba(156, 163, 175, 0.3)'],
                                    ];
                                    $sc = $statusColors[$service->status] ?? $statusColors['pending'];
                                @endphp
                                <span class="badge" style="background: {{ $sc['bg'] }}; color: {{ $sc['color'] }}; border: 1px solid {{ $sc['border'] }};">
                                    {{ ucfirst($service->status) }}
                                </span>
                            </td>
                            <td>
                                @if($service->start_date)
                                    <span>{{ $service->start_date->format('d M Y') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($service->end_date)
                                    <span>{{ $service->end_date->format('d M Y') }}</span>
                                    @if($service->end_date->isPast())
                                        <span class="badge bg-danger bg-opacity-10 text-danger ms-1">Expired</span>
                                    @elseif($service->end_date->diffInDays(now()) <= 7)
                                        <span class="badge bg-warning bg-opacity-10 text-warning ms-1">Expiring Soon</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    @if($service->status === 'pending')
                                        <form action="{{ route('admin.services.approve', $service) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Approve & Activate">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($service->status === 'active')
                                        <form action="{{ route('admin.services.suspend', $service) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning" title="Suspend">
                                                <i class="bi bi-pause"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($service->status === 'suspended')
                                        <form action="{{ route('admin.services.approve', $service) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Reactivate">
                                                <i class="bi bi-play"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($service->status !== 'cancelled')
                                        <form action="{{ route('admin.services.cancel', $service) }}" method="POST" style="display: inline;"
                                              onsubmit="return confirmAction(event)"
                                              data-confirm-title="Batalkan Layanan?"
                                              data-confirm-text="Apakah Anda yakin ingin membatalkan layanan ini?"
                                              data-confirm-button="Ya, Batalkan">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteService({{ $service->id }})" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-wifi-off display-4 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">No services found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-3 border-top d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $services->firstItem() ?? 0 }} to {{ $services->lastItem() ?? 0 }} of {{ $services->total() }} services
            </div>
            {{ $services->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteService(id) {
    Swal.fire({
        title: 'Hapus Layanan?',
        text: "Data layanan akan dihapus permanen. Lanjutkan?",
        icon: 'warning',
        background: '#0f172a',
        color: '#e2e8f0',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#475569',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/services/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', 'Terhapus!', 'Layanan berhasil dihapus.');
                    setTimeout(() => location.reload(), 1000);
                } else {
                     showToast('error', 'Error', 'Gagal menghapus layanan.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Error', 'Terjadi kesalahan sistem.');
            });
        }
    });
}

// Status filter
document.getElementById('statusFilter').addEventListener('change', function() {
    const status = this.value;
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        if (!status) {
            row.style.display = '';
            return;
        }
        
        const badge = row.querySelector('.badge');
        if (badge && badge.textContent.toLowerCase().trim() === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
@endpush
