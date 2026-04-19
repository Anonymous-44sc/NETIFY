@extends('admin.layout.app')

@section('page-title', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <!-- Stats Cards Row -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-lg-6">
                <div class="stats-card">
                    <div class="stats-icon" style="background: rgba(91, 138, 245, 0.12); color: #5b8af5; border: 1px solid rgba(91, 138, 245, 0.15);">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stats-value">{{ $stats['total_customers'] }}</div>
                    <div class="stats-label">Total Pelanggan</div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6">
                <div class="stats-card">
                    <div class="stats-icon"
                        style="background: rgba(52, 211, 153, 0.12); color: #34d399; border: 1px solid rgba(52, 211, 153, 0.15);">
                        <i class="bi bi-wifi"></i>
                    </div>
                    <div class="stats-value">{{ $stats['active_services'] }}</div>
                    <div class="stats-label">Layanan Aktif</div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6">
                <div class="stats-card">
                    <div class="stats-icon"
                        style="background: rgba(251, 191, 36, 0.12); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.15);">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="stats-value">{{ $stats['pending_services'] }}</div>
                    <div class="stats-label">Layanan Tertunda</div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6">
                <div class="stats-card">
                    <div class="stats-icon"
                        style="background: rgba(167, 139, 250, 0.12); color: #a78bfa; border: 1px solid rgba(167, 139, 250, 0.15);">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="stats-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                    <div class="stats-label">Total Pendapatan</div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-4 mb-4">
            <div class="col-xl-8">
                <div class="chart-container">
                    <h5 class="fw-semibold mb-3">Pendapatan Bulanan</h5>
                    <canvas id="revenueChart" height="120"></canvas>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="chart-container">
                    <h5 class="fw-semibold mb-3">Popularitas Paket</h5>
                    <canvas id="packageChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <!-- User Registration Chart Row -->
        <div class="row g-4 mb-4">
            <div class="col-xl-12">
                <div class="chart-container">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-semibold mb-0">Registrasi Pengguna</h5>
                        <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #06b6d4; border: 1px solid rgba(6, 182, 212, 0.4);">
                            <i class="bi bi-person-plus me-1"></i>6 Bulan Terakhir
                        </span>
                    </div>
                    <canvas id="registrationChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Data Row -->
        <div class="row g-4">
            <!-- Recent Transactions -->
            <div class="col-xl-6">
                <div class="admin-table">
                    <div class="p-4 border-bottom">
                        <h5 class="fw-semibold mb-0">Transaksi Terbaru</h5>
                    </div>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>Jumlah</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['recent_transactions'] as $transaction)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($transaction->user->profile_picture)
                                                <img src="{{ asset('storage/' . $transaction->user->profile_picture) }}" 
                                                     alt="{{ $transaction->user->name }}" 
                                                     class="rounded-circle me-3 object-fit-cover"
                                                     style="width: 36px; height: 36px;">
                                            @else
                                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3"
                                                    style="width: 36px; height: 36px;">
                                                    {{ strtoupper(substr($transaction->user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $transaction->user->name }}</div>
                                                <div class="text-muted small">{{ $transaction->user->phone }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-semibold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                    <td>
                                        <span
                                            class="badge bg-light text-dark border">{{ $transaction->payment_method }}</span>
                                    </td>
                                    <td>
                                        @if ($transaction->status == 'success')
                                            <span class="badge badge-success">Lunas</span>
                                        @elseif($transaction->status == 'pending')
                                            <span class="badge badge-warning">Tertunda</span>
                                        @else
                                            <span class="badge badge-danger">Gagal</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $transaction->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3 border-top text-center">
                        <a href="{{ route('admin.transactions') }}" class="text-decoration-none small">Lihat semua transaksi →</a>
                    </div>
                </div>
            </div>

            <!-- Recent Customers -->
            <div class="col-xl-6">
                <div class="admin-table">
                    <div class="p-4 border-bottom">
                        <h5 class="fw-semibold mb-0">Pelanggan Terbaru</h5>
                    </div>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>Telepon</th>
                                <th>Bergabung</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['recent_customers'] as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($customer->profile_picture)
                                                <img src="{{ asset('storage/' . $customer->profile_picture) }}" 
                                                     alt="{{ $customer->name }}" 
                                                     class="rounded-circle me-3 object-fit-cover"
                                                     style="width: 36px; height: 36px;">
                                            @else
                                                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-3"
                                                    style="width: 36px; height: 36px;">
                                                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $customer->name }}</div>
                                                <div class="text-muted small">{{ $customer->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $customer->phone ?: 'N/A' }}</td>
                                    <td>{{ $customer->created_at->format('d M Y') }}</td>
                                    <td>
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success">Aktif</span>
                                    </td>
                                    <td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada pelanggan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3 border-top text-center">
                        <a href="{{ route('admin.users') }}" class="text-decoration-none small">Lihat semua pelanggan →</a>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Global Chart.js defaults for dark futuristic theme
            Chart.defaults.color = 'rgba(160, 178, 210, 0.7)';
            Chart.defaults.borderColor = 'rgba(80, 140, 255, 0.06)';
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.font.size = 11;
            Chart.defaults.font.weight = 500;

            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart').getContext('2d');
            const revenueGradient = revenueCtx.createLinearGradient(0, 0, 0, 300);
            revenueGradient.addColorStop(0, 'rgba(91, 138, 245, 0.2)');
            revenueGradient.addColorStop(1, 'rgba(91, 138, 245, 0)');

            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: @json($monthlyRevenue['labels']),
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: @json($monthlyRevenue['data']),
                        borderColor: '#5b8af5',
                        backgroundColor: revenueGradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#5b8af5',
                        pointBorderColor: 'rgba(10, 16, 36, 0.8)',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#93b8ff',
                        pointHoverBorderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(10, 16, 36, 0.9)',
                            borderColor: 'rgba(80, 140, 255, 0.2)',
                            borderWidth: 1,
                            titleFont: { weight: 600 },
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(80, 140, 255, 0.04)' },
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString();
                                }
                            }
                        },
                        x: {
                            grid: { color: 'rgba(80, 140, 255, 0.04)' }
                        }
                    }
                }
            });

            // Package Chart
            const packageCtx = document.getElementById('packageChart').getContext('2d');
            new Chart(packageCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($packagePopularity['labels']),
                    datasets: [{
                        data: @json($packagePopularity['data']),
                        backgroundColor: [
                            '#5b8af5',
                            '#34d399',
                            '#fbbf24',
                            '#a78bfa',
                            '#f87171',
                            '#22d3ee'
                        ],
                        borderColor: 'rgba(10, 16, 36, 0.8)',
                        borderWidth: 3,
                        hoverBorderColor: 'rgba(255, 255, 255, 0.3)',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 16,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: { size: 11, weight: 500 }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(10, 16, 36, 0.9)',
                            borderColor: 'rgba(80, 140, 255, 0.2)',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 10
                        }
                    }
                }
            });

            // Registration Chart
            const regCtx = document.getElementById('registrationChart').getContext('2d');
            const regGradient = regCtx.createLinearGradient(0, 0, 0, 250);
            regGradient.addColorStop(0, 'rgba(34, 211, 238, 0.6)');
            regGradient.addColorStop(1, 'rgba(34, 211, 238, 0.05)');

            new Chart(regCtx, {
                type: 'bar',
                data: {
                    labels: @json($monthlyRegistrations['labels']),
                    datasets: [{
                        label: 'Pengguna Baru',
                        data: @json($monthlyRegistrations['data']),
                        backgroundColor: regGradient,
                        borderColor: 'rgba(34, 211, 238, 0.6)',
                        borderWidth: 1,
                        borderRadius: 8,
                        barPercentage: 0.45,
                        hoverBackgroundColor: 'rgba(34, 211, 238, 0.5)',
                        hoverBorderColor: '#22d3ee'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(10, 16, 36, 0.9)',
                            borderColor: 'rgba(34, 211, 238, 0.2)',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' pengguna baru';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(80, 140, 255, 0.04)' },
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        },
                        x: {
                            grid: { color: 'rgba(80, 140, 255, 0.04)' }
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection
