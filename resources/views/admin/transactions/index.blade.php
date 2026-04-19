@extends('admin.layout.app')

@section('page-title', 'Transactions')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-semibold mb-1">Daftar Transaksi</h1>
            <p class="text-muted mb-0">Kelola dan pantau semua transaksi pembayaran</p>
        </div>
        <div class="d-flex gap-2">
            <!-- Export Button -->
            <a href="{{ route('admin.export.transactions') }}" class="btn btn-outline-primary btn-sm px-3">
                <i class="bi bi-download me-2"></i>Export PDF
            </a>

            <!-- Filter Dropdown -->
            <div class="dropdown">
                <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-filter me-2"></i>Filter
                </button>
                <div class="dropdown-menu dropdown-menu-end p-3" style="width: 300px;">
                    <form action="{{ route('admin.transactions') }}" method="GET" id="filterForm">
                        <h6 class="dropdown-header px-0 text-uppercase small fw-bold mb-2">Filter Options</h6>
                        
                        <div class="mb-3">
                            <label class="form-label small text-muted">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('admin.transactions') }}" class="text-muted small text-decoration-none">Reset</a>
                            <button type="submit" class="btn btn-primary btn-sm px-3">Terapkan</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <a href="{{ route('admin.transactions') }}" class="btn btn-outline-light btn-sm" id="btnRefresh"><i class="bi bi-arrow-clockwise me-2"></i>Refresh</a>
        </div>
    </div>

    <!-- Analytics Layout Row -->
    <div class="row g-4 mb-4">
        <!-- Left Column: Chart -->
        <div class="col-xl-8">
            <!-- Sales & Orders Overview Chart -->
            <div class="admin-table h-auto p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-semibold mb-1">Sales & Orders Overview</h5>
                        <div class="d-flex gap-3 text-muted small">
                            <div class="d-flex align-items-center gap-1"><span style="width:8px; height:8px; background:#5b8af5; border-radius:50%;"></span> Sales</div>
                            <div class="d-flex align-items-center gap-1"><span style="width:8px; height:8px; background:#34d399; border-radius:50%;"></span> Orders</div>
                        </div>
                    </div>
                </div>
                <div class="position-relative w-100" style="height: 250px;">
                    <canvas id="salesOverviewChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Column: Stats -->
        <div class="col-xl-4">
            <!-- KPI Cards -->
            <div class="admin-table h-auto p-3 mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small mb-1 fw-medium" style="font-size: 0.8rem;">Total Revenue</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($stats['total_sales'], 0, ',', '.') }}</div>
                    <div class="mt-1 fw-medium {{ $stats['sales_growth'] >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.75rem;">
                        <i class="bi {{ $stats['sales_growth'] >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> 
                        {{ abs($stats['sales_growth']) }}% vs Last Month
                    </div>
                </div>
                <div class="bg-primary bg-opacity-10 p-2 rounded-circle text-primary border border-primary border-opacity-25" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-wallet2 fs-6"></i>
                </div>
            </div>

            <div class="admin-table h-auto p-3 mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small mb-1 fw-medium" style="font-size: 0.8rem;">Orders Processed</div>
                    <div class="fs-5 fw-bold">{{ number_format($stats['orders_processed']) }}</div>
                    <div class="mt-1 fw-medium {{ $stats['orders_growth'] >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.75rem;">
                        <i class="bi {{ $stats['orders_growth'] >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> 
                        {{ abs($stats['orders_growth']) }}% vs Last Month
                    </div>
                </div>
                <div class="bg-success bg-opacity-10 p-2 rounded-circle text-success border border-success border-opacity-25" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-receipt fs-6"></i>
                </div>
            </div>

            <div class="admin-table h-auto p-3 d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small mb-1 fw-medium" style="font-size: 0.8rem;">Avg. Order Value</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($stats['avg_order_value'], 0, ',', '.') }}</div>
                    <div class="mt-1 fw-medium {{ $stats['avg_growth'] >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.75rem;">
                        <i class="bi {{ $stats['avg_growth'] >= 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> 
                        {{ abs($stats['avg_growth']) }}% vs Last Month
                    </div>
                </div>
                <div class="bg-warning bg-opacity-10 p-2 rounded-circle text-warning border border-warning border-opacity-25" style="width: 42px; height: 42px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-cash-stack fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Order List (Full Width Reverted) -->
    <div class="admin-table h-auto" id="trx-table-container">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Potongan Diskon</th>
                        <th class="py-3 px-4">Jumlah Harga</th>
                        <th class="py-3 px-4">Metode Pembayaran</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        @php
                            $originalPrice = $transaction->amount;
                            if($transaction->promo_discount > 0) {
                                if ($transaction->package) {
                                    $originalPrice = $transaction->package->price;
                                } else {
                                    $originalPrice = $transaction->amount > 0 && $transaction->promo_discount < 100 
                                        ? ($transaction->amount / (1 - ($transaction->promo_discount / 100))) 
                                        : $transaction->amount;
                                }
                            }
                        @endphp
                        <tr>
                            <td class="px-4 text-muted font-monospace" style="font-size: 0.9rem;">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" 
                                         style="width: 40px; height: 40px;">
                                        @if($transaction->user && $transaction->user->profile_picture)
                                            <img src="{{ asset('storage/' . $transaction->user->profile_picture) }}" class="rounded-circle object-fit-cover w-100 h-100" alt="user">
                                        @elseif($transaction->user)
                                            {{ strtoupper(substr($transaction->user->name, 0, 1)) }}
                                        @else
                                            ?
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $transaction->user->name ?? 'Unknown User' }}</div>
                                        <div class="text-muted small">{{ $transaction->user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4">
                                @if($transaction->promo_discount > 0)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">-{{ $transaction->promo_discount }}%</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="px-4">
                                @if($transaction->promo_discount > 0)
                                    <div class="d-flex flex-column">
                                        <span class="text-muted small" style="text-decoration: line-through;">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                                        <span class="fw-bold text-white">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                                    </div>
                                @else
                                    <span class="fw-bold text-white">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-4">
                                <span class="badge bg-light text-dark border">{{ $transaction->payment_method }}</span>
                            </td>
                            <td class="px-4">
                                @if($transaction->status == 'success')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 border border-success">Success</span>
                                @elseif($transaction->status == 'pending')
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 border border-warning">Pending</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 border border-danger">Failed</span>
                                @endif
                            </td>
                            <td class="px-4 text-muted">{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 text-end">
                                <button class="btn btn-icon btn-ghost-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                                    <li>
                                        <button type="button" class="dropdown-item" onclick="showTrxDetails('{{ $transaction->id }}', '{{ $transaction->user->name ?? "Unknown User" }}', '{{ $transaction->payment_method }}', '{{ $transaction->amount }}', '{{ $originalPrice }}', '{{ $transaction->promo_discount ?? 0 }}', '{{ $transaction->promo_code ?? "-" }}', '{{ $transaction->status }}', '{{ $transaction->created_at->format("d M Y, H:i") }}')">
                                            <i class="bi bi-eye me-2"></i>View Details
                                        </button>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Belum ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        @if($transactions->hasPages())
            <div class="px-4 py-3" style="border-top: 1px solid rgba(80, 140, 255, 0.08);">
                {{ $transactions->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="trxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Detail Transaksi <span id="mdlTrxId" class="text-primary"></span></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="d-flex flex-column gap-3">
          <div class="d-flex justify-content-between align-items-center border-bottom border-light border-opacity-10 pb-2">
            <span class="text-muted">Pelanggan</span>
            <span class="fw-semibold text-white" id="mdlUser"></span>
          </div>
          <div class="d-flex justify-content-between align-items-center border-bottom border-light border-opacity-10 pb-2">
            <span class="text-muted">Metode Pembayaran</span>
            <span class="badge bg-light text-dark" id="mdlMethod"></span>
          </div>
          <div class="d-flex justify-content-between align-items-center border-bottom border-light border-opacity-10 pb-2">
            <span class="text-muted">Tanggal Transaksi</span>
            <span class="text-white" id="mdlDate"></span>
          </div>
          <div class="d-flex justify-content-between align-items-center border-bottom border-light border-opacity-10 pb-2">
            <span class="text-muted">Status</span>
            <span id="mdlStatus"></span>
          </div>
          <div class="d-flex justify-content-between align-items-center border-bottom border-light border-opacity-10 pb-2">
            <span class="text-muted">Kode Promo</span>
            <span class="text-warning fw-bold" id="mdlCode"></span>
          </div>
          <div class="d-flex justify-content-between align-items-center border-bottom border-light border-opacity-10 pb-2">
            <span class="text-muted">Tagihan Asli</span>
            <span class="text-white" id="mdlBasePrice"></span>
          </div>
          <div class="d-flex justify-content-between align-items-center border-bottom border-light border-opacity-10 pb-2">
            <span class="text-muted">Potongan Diskon</span>
            <span class="text-success fw-bold" id="mdlDiscount"></span>
          </div>
          <div class="d-flex justify-content-between align-items-center bg-secondary bg-opacity-10 p-3 rounded-3 mt-2">
            <span class="text-muted font-monospace">TOTAL BAYAR</span>
            <span class="fs-4 fw-black text-white" id="mdlTotal"></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function showTrxDetails(id, user, method, paid, original, discount, promoCode, status, date) {
    document.getElementById('mdlTrxId').textContent = '#' + String(id).padStart(5, '0');
    document.getElementById('mdlUser').textContent = user;
    document.getElementById('mdlMethod').textContent = method;
    document.getElementById('mdlDate').textContent = date;
    
    let statusHtml = '';
    if(status === 'success') statusHtml = '<span class="badge bg-success bg-opacity-10 text-success border border-success">Success</span>';
    else if(status === 'pending') statusHtml = '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning">Pending</span>';
    else statusHtml = '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Failed</span>';
    document.getElementById('mdlStatus').innerHTML = statusHtml;

    document.getElementById('mdlCode').textContent = promoCode || '-';
    
    const fmt = new Intl.NumberFormat('id-ID');
    document.getElementById('mdlBasePrice').textContent = 'Rp ' + fmt.format(original);
    
    if (parseFloat(discount) > 0) {
        document.getElementById('mdlDiscount').textContent = `-${discount}%`;
        document.getElementById('mdlBasePrice').style.textDecoration = 'line-through';
        document.getElementById('mdlBasePrice').classList.replace('text-white', 'text-muted');
    } else {
        document.getElementById('mdlDiscount').textContent = '-';
        document.getElementById('mdlBasePrice').style.textDecoration = 'none';
        document.getElementById('mdlBasePrice').classList.replace('text-muted', 'text-white');
    }

    document.getElementById('mdlTotal').textContent = 'Rp ' + fmt.format(paid);
    
    new bootstrap.Modal(document.getElementById('trxModal')).show();
}

document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const btnRefresh = document.getElementById('btnRefresh');
    const tableContainer = document.getElementById('trx-table-container');

    async function fetchAndUpdateTable(url) {
        // Option 1: Show a loading state visually
        tableContainer.style.opacity = '0.5';

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const html = await response.text();
            
            // Parse the new HTML to get just the table container content
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newTableContent = doc.getElementById('trx-table-container').innerHTML;
            
            // Replace old content with new content
            tableContainer.innerHTML = newTableContent;
            
            // Close filter dropdown if open
            const dropdownEl = document.querySelector('.dropdown-toggle');
            if(dropdownEl) {
                const bsDropdown = bootstrap.Dropdown.getInstance(dropdownEl);
                if(bsDropdown) bsDropdown.hide();
            }
        } catch (error) {
            console.error('Error fetching data:', error);
            // Fallback to normal navigation if fetch fails
            window.location.href = url;
            return;
        } finally {
            tableContainer.style.opacity = '1';
        }
    }

    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const url = this.action + '?' + new URLSearchParams(new FormData(this)).toString();
            fetchAndUpdateTable(url);
        });
    }

    if (btnRefresh) {
        btnRefresh.addEventListener('click', function(e) {
            e.preventDefault();
            fetchAndUpdateTable(this.href);
        });
    }

    // Handle AJAX Pagination using document delegation since the container's HTML gets replaced
    document.body.addEventListener('click', function(e) {
        // Look for clicks on pagination links inside our table container
        const target = e.target.closest('#trx-table-container .pagination a');
        if (target) {
            e.preventDefault();
            fetchAndUpdateTable(target.href);
        }
    });

    // Initialize Sales & Orders Overview Chart
    if (typeof Chart !== 'undefined' && document.getElementById('salesOverviewChart')) {
        Chart.defaults.color = 'rgba(160, 178, 210, 0.7)';
        Chart.defaults.borderColor = 'rgba(80, 140, 255, 0.06)';
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size = 11;
        
        const salesCtx = document.getElementById('salesOverviewChart').getContext('2d');
        const salesGradient = salesCtx.createLinearGradient(0, 0, 0, 250);
        salesGradient.addColorStop(0, 'rgba(91, 138, 245, 0.25)');
        salesGradient.addColorStop(1, 'rgba(91, 138, 245, 0)');

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($chartData['labels']),
                datasets: [
                    {
                        type: 'line',
                        label: 'Revenue (Rp)',
                        data: @json($chartData['revenue']),
                        borderColor: '#5b8af5',
                        backgroundColor: salesGradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        yAxisID: 'y',
                        pointBackgroundColor: '#5b8af5',
                        pointBorderColor: 'rgba(10, 16, 36, 0.8)',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    },
                    {
                        type: 'bar',
                        label: 'Orders',
                        data: @json($chartData['orders']),
                        backgroundColor: 'rgba(52, 211, 153, 0.7)',
                        borderColor: '#34d399',
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.5,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(10, 16, 36, 0.9)',
                        borderColor: 'rgba(80, 140, 255, 0.2)',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: function(context) {
                                if (context.dataset.type === 'line') {
                                    return 'Revenue: Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                                return 'Orders: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(80, 140, 255, 0.04)' }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: 'rgba(80, 140, 255, 0.04)' },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value/1000) + 'k';
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
