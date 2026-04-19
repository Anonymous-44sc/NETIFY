@extends('layouts.app')

@section('title', 'Riwayat Pembayaran - Netify')

@section('content')
<div class="billing-history">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-clock-history"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Riwayat Pembayaran</h1>
            <p class="cust-page-header-sub">Daftar lengkap transaksi pembayaran Anda</p>
        </div>
        <button class="btn-outline small" style="margin-left:auto;">
            <i class="bi bi-download"></i> Export CSV
        </button>
    </div>

    <!-- FILTERS -->
    <div class="filters-bar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Cari ID Transaksi...">
        </div>
        <div class="filter-group">
            <select class="filter-select">
                <option>Semua Status</option>
                <option>Berhasil</option>
                <option>Pending</option>
                <option>Gagal</option>
            </select>
            <select class="filter-select">
                <option>Tahun Ini</option>
                <option>2023</option>
                <option>2022</option>
            </select>
        </div>
    </div>

    <!-- TRANSACTIONS TABLE -->
    <div class="table-card">
        @if($transactions->count() > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Invoice</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr>
                                <td><span class="fw-bold">#TRX-{{ $transaction->id }}</span></td>
                                <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                                <td>{{ $transaction->description ?? 'Pembayaran Tagihan' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</td>
                                <td>Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="status-badge {{ $transaction->status }}">
                                        {{ $transaction->status == 'success' ? 'Berhasil' : ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-icon small update-hover" title="Unduh Invoice">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- PAGINATION MOCK -->
            <div class="pagination-container">
                <span class="showing-text">Menampilkan {{ $transactions->count() }} dari {{ $transactions->count() }} transaksi</span>
                <div class="pagination-buttons">
                    <button class="btn-icon small disabled"><i class="bi bi-chevron-left"></i></button>
                    <button class="btn-icon small active">1</button>
                    <button class="btn-icon small disabled"><i class="bi bi-chevron-right"></i></button>
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <h3>Belum Ada Transaksi</h3>
                <p>Riwayat pembayaran Anda akan muncul di sini.</p>
            </div>
        @endif
    </div>
</div>

<style>
    .billing-history {
        width: 100%;
        padding: 0 0 20px 50px;
    }



    .filters-bar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 20px;
        flex-wrap: wrap;
    }

    .search-box {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        max-width: 300px;
    }

    .search-box input {
        background: transparent;
        border: none;
        color: white;
        outline: none;
        width: 100%;
    }

    .search-box i {
        color: #9ca3af;
    }

    .filter-group {
        display: flex;
        gap: 10px;
    }

    .filter-select {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 10px 15px;
        color: white;
        outline: none;
        cursor: pointer;
    }

    .filter-select option {
        background: #1e1e2d;
        color: white;
    }

    .table-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 20px;
        overflow: hidden;
    }

    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
    }

    .custom-table th {
        text-align: left;
        color: #9ca3af;
        padding: 10px 15px;
        font-weight: 500;
        font-size: 14px;
    }

    .custom-table td {
        background: rgba(255, 255, 255, 0.02);
        padding: 15px;
        color: white;
        font-size: 14px;
        vertical-align: middle;
    }

    .custom-table tr td:first-child {
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }

    .custom-table tr td:last-child {
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge.success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .status-badge.pending { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .status-badge.failed { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    .btn-icon.small {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
        border: none;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-icon.small:hover, .btn-icon.small.active {
        background: #4f9cff;
        color: white;
    }

    .btn-icon.small.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        margin-top: 20px;
    }

    .showing-text {
        color: #9ca3af;
        font-size: 13px;
    }

    .pagination-buttons {
        display: flex;
        gap: 5px;
    }

    .btn-outline.small {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-outline.small:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
    }
</style>
@endsection
