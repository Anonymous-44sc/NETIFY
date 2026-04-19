@extends('admin.layout.app')

@section('page-title', 'Users')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">User Management</h1>
            <p class="text-muted mb-0">Manage all registered users</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.export.users') }}" class="btn btn-outline-primary btn-sm px-3">
                <i class="bi bi-download me-2"></i>Export PDF
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Content: Users Table (66% width) -->
        <div class="col-xl-8">
            <div class="admin-table h-100">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-semibold mb-0">All Users</h5>
                    <div class="d-flex gap-2">
                        <input type="text" class="form-control form-control-sm" placeholder="Search users..." style="width: 200px;" id="searchInput">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-filter"></i>
                        </button>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Package</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($customer->profile_picture)
                                                <img src="{{ asset('storage/' . $customer->profile_picture) }}" alt="{{ $customer->name }}"
                                                    class="rounded-circle me-3" style="width: 36px; height: 36px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3"
                                                    style="width: 36px; height: 36px;">
                                                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $customer->name }}</div>
                                                <div class="text-muted small">ID: {{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><i class="bi bi-envelope me-2"></i>{{ $customer->email }}</div>
                                            <div><i class="bi bi-phone me-2"></i>{{ $customer->formatted_phone ?: 'N/A' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($customer->activeService)
                                            @if($customer->activeService->package)
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="bi bi-wifi" style="color: #10b981;"></i>
                                                    <div>
                                                        <div class="fw-semibold" style="color: #10b981;">{{ $customer->activeService->package->package_name }}</div>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="bi bi-box-seam" style="color: #14b8a6;"></i>
                                                    <div>
                                                        <div class="fw-semibold" style="color: #14b8a6;">
                                                            @php
                                                                $customName = 'Custom Package';
                                                                if (preg_match('/Custom:\s*(.*?(?=\.\s*Kode:|\.|Kode:))/', $customer->activeService->notes, $matches)) {
                                                                    $customName = 'Custom (' . trim($matches[1]) . ')';
                                                                }
                                                            @endphp
                                                            {{ $customName }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @elseif($customer->customPackages->count() > 0)
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="bi bi-box-seam" style="color: #14b8a6;"></i>
                                                <div>
                                                    <div class="fw-semibold" style="color: #14b8a6;">{{ $customer->customPackages->first()->package_name }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">No Package</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($customer->email_verified_at)
                                            <span class="badge bg-success bg-opacity-10 text-success">Verified</span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning">Unverified</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $customer->created_at->format('d M') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-icon btn-ghost-primary" onclick="editCustomer({{ $customer->id }})"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-icon btn-ghost-danger" onclick="deleteCustomer({{ $customer->id }}, '{{ $customer->name }}')"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-4">No users found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="p-3 border-top">
                    {{-- Pagination (Simplified) --}}
                    <nav><ul class="pagination pagination-sm mb-0 justify-content-end"><li class="page-item active"><a class="page-link" href="#">1</a></li></ul></nav>
                </div>
            </div>
        </div>

        <!-- Sidebar: Command Center (33% width) -->
        <div class="col-xl-4">
            
            <!-- Quick Actions -->
            <div class="dashboard-widget mb-4">
                <h6 class="widget-title pb-2 text-uppercase text-muted fw-bold mb-3 d-block" style="border-bottom:none">MANAGEMENT TOOLS</h6>
                <div class="d-flex flex-column gap-3 mb-4">
                    <a href="{{ route('admin.broadcast') }}" class="dashboard-action-card text-decoration-none">
                        <div class="action-icon" style="color: #06b6d4;">
                            <i class="bi bi-megaphone"></i>
                        </div>
                        <div class="action-info">
                            <h6 class="mb-0 text-white fw-semibold">Broadcast</h6>
                            <small class="text-muted">Send mass notifications</small>
                        </div>
                        <i class="bi bi-chevron-right ms-auto action-arrow"></i>
                    </a>
                    


                    <a href="{{ route('admin.verification') }}" class="dashboard-action-card text-decoration-none">
                        <div class="action-icon" style="color: #f59e0b;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="action-info">
                            <h6 class="mb-0 text-white fw-semibold">Verification</h6>
                            <small class="text-muted">Review pending documents</small>
                        </div>
                        <i class="bi bi-chevron-right ms-auto action-arrow"></i>
                    </a>
                </div>
            </div>

            <!-- Live Activity -->
            <div class="dashboard-widget mb-4">
                <h6 class="widget-title pb-2 text-uppercase text-muted fw-bold mb-3 d-block" style="border-bottom:none">LIVE ACTIVITY</h6>
                <div class="activity-list">
                    @forelse($customers->sortByDesc('created_at')->take(4) as $latestUser)
                        <div class="activity-item">
                            <div class="activity-avatar">
                                <i class="bi bi-person-plus"></i>
                            </div>
                            <div class="activity-details">
                                <h6 class="mb-0 text-white fw-semibold">New Registration</h6>
                                <small class="text-muted mb-1 d-block">{{ $latestUser->name }} joined Netify</small>
                                <div class="activity-time">{{ $latestUser->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted small fst-italic">No recent activity</div>
                    @endforelse
                </div>
            </div>

            <!-- Attention Needed -->
            <div class="dashboard-widget">
                <h6 class="widget-title pb-2 text-uppercase text-muted fw-bold mb-3 d-block" style="border-bottom:none">ATTENTION NEEDED</h6>
                <div class="attention-list d-flex flex-column gap-3">
                    @forelse($customers->where('email_verified_at', null)->take(3) as $unverified)
                        <a href="{{ route('admin.verification') }}" class="attention-card text-decoration-none">
                            <div class="attention-icon text-warning">
                                <i class="bi bi-exclamation-circle-fill"></i>
                            </div>
                            <div class="attention-info">
                                <h6 class="mb-0 text-white fw-semibold">{{ $unverified->name }}</h6>
                                <small class="text-muted">Unverified Email</small>
                            </div>
                            <div class="attention-arrow">
                                <i class="bi bi-chevron-right action-arrow"></i>
                            </div>
                        </a>
                    @empty
                        <div class="text-muted small fst-italic">No pending tasks</div>
                    @endforelse
                </div>
            </div>

        </div>
        </div>
    </div>
</div>

<!-- Modal for Edit -->
<div class="modal fade" id="editCustomerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editCustomerForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Form will be loaded via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Edit customer
    function editCustomer(id) {
        fetch(`/admin/users/${id}/edit`)
            .then(response => response.text())
            .then(html => {
                document.querySelector('#editCustomerModal .modal-body').innerHTML = html;
                const modal = new bootstrap.Modal(document.getElementById('editCustomerModal'));
                modal.show();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading customer data');
            });
    }

    // Delete customer confirmation
    function deleteCustomer(id, name) {
        if (confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
            fetch(`/admin/users/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error deleting customer');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting customer');
            });
        }
    }

    // Handle edit form submission
    document.getElementById('editCustomerForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const id = this.getAttribute('action')?.split('/').pop();
        
        if (!id) {
            alert('Invalid customer ID');
            return;
        }
        
        fetch(`/admin/users/${id}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error updating customer');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating customer');
        });
    });
</script>
@endpush
