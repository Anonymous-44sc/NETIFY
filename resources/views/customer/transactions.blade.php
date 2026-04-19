@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="trx-page">
    <div class="trx-header">
        <h1><i class="bi bi-receipt-cutoff"></i> Riwayat Transaksi</h1>
        <p>Semua transaksi pembayaran Anda</p>
    </div>

    <div class="trx-list">
        @forelse($transactions as $trx)
        <div class="trx-card" onclick="showDetail({{ json_encode([
            'code' => $trx->transaction_code,
            'package' => $trx->package->package_name ?? '-',
            'amount' => 'Rp ' . number_format($trx->amount, 0, ',', '.'),
            'method' => $trx->payment_method,
            'status' => $trx->status,
            'status_label' => $trx->status === 'success' ? 'Berhasil' : ($trx->status === 'pending' ? 'Pending' : 'Gagal'),
            'date' => $trx->created_at->format('d M Y, H:i'),
            'tax' => 'Rp ' . number_format($trx->amount * 0.11, 0, ',', '.'),
            'total' => 'Rp ' . number_format($trx->amount * 1.11, 0, ',', '.'),
        ]) }})">
            <div class="trx-icon {{ $trx->status }}">
                @if($trx->status === 'success')
                    <i class="bi bi-check-circle-fill"></i>
                @elseif($trx->status === 'pending')
                    <i class="bi bi-clock-fill"></i>
                @else
                    <i class="bi bi-x-circle-fill"></i>
                @endif
            </div>
            <div class="trx-info">
                <div class="trx-code">{{ $trx->transaction_code }}</div>
                <div class="trx-meta">
                    <span>{{ $trx->package->package_name ?? '-' }}</span>
                    <span class="trx-dot">•</span>
                    <span>{{ $trx->payment_method }}</span>
                </div>
            </div>
            <div class="trx-right">
                <div class="trx-amount">Rp {{ number_format($trx->amount, 0, ',', '.') }}</div>
                <span class="trx-badge {{ $trx->status }}">
                    {{ $trx->status === 'success' ? 'Berhasil' : ($trx->status === 'pending' ? 'Pending' : 'Gagal') }}
                </span>
            </div>
            <i class="bi bi-chevron-right trx-chevron"></i>
        </div>
        @empty
        <div class="trx-empty">
            <i class="bi bi-receipt"></i>
            <h4>Belum ada transaksi</h4>
            <p>Riwayat transaksi Anda akan muncul di sini</p>
            <a href="{{ route('customer.packages.list') }}" class="trx-browse-btn">
                <i class="bi bi-box-seam"></i> Lihat Paket
            </a>
        </div>
        @endforelse
    </div>

    @if($transactions->hasPages())
    <div class="trx-pagination">
        {{ $transactions->links() }}
    </div>
    @endif
</div>

{{-- DETAIL MODAL --}}
<div class="trx-modal-overlay" id="trxModal" onclick="if(event.target===this)closeDetail()">
    <div class="trx-modal">
        <button class="trx-modal-close" onclick="closeDetail()"><i class="bi bi-x-lg"></i></button>
        <div class="trx-modal-header">
            <div class="trx-modal-icon" id="modalIcon"></div>
            <div class="trx-modal-status" id="modalStatus"></div>
        </div>
        <div class="trx-modal-body">
            <div class="trx-detail-row">
                <span class="trx-detail-label">Kode Transaksi</span>
                <span class="trx-detail-value" id="modalCode"></span>
            </div>
            <div class="trx-detail-row">
                <span class="trx-detail-label">Paket</span>
                <span class="trx-detail-value" id="modalPackage"></span>
            </div>
            <div class="trx-detail-row">
                <span class="trx-detail-label">Metode Pembayaran</span>
                <span class="trx-detail-value" id="modalMethod"></span>
            </div>
            <div class="trx-detail-row">
                <span class="trx-detail-label">Tanggal</span>
                <span class="trx-detail-value" id="modalDate"></span>
            </div>
            <div class="trx-detail-divider"></div>
            <div class="trx-detail-row">
                <span class="trx-detail-label">Subtotal</span>
                <span class="trx-detail-value" id="modalAmount"></span>
            </div>
            <div class="trx-detail-row">
                <span class="trx-detail-label">PPN (11%)</span>
                <span class="trx-detail-value" id="modalTax"></span>
            </div>
            <div class="trx-detail-divider"></div>
            <div class="trx-detail-row total">
                <span class="trx-detail-label">Total</span>
                <span class="trx-detail-value" id="modalTotal"></span>
            </div>
        </div>
    </div>
</div>

<style>
    .trx-page {
        width: 100%;
        padding: 30px 0 20px 50px;
        min-height: calc(100vh - 80px);
    }

    .trx-header { margin-bottom: 28px; }
    .trx-header h1 {
        font-size: 24px; font-weight: 700; color: #f1f5f9;
        display: flex; align-items: center; gap: 10px;
    }
    .trx-header h1 i { color: #6366f1; }
    .trx-header p { color: #64748b; font-size: 14px; margin-top: 4px; }

    .trx-list { display: flex; flex-direction: column; gap: 10px; }

    .trx-card {
        display: flex; align-items: center; gap: 16px;
        background: rgba(30, 41, 59, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 14px; padding: 18px 20px;
        cursor: pointer; transition: all 0.25s;
    }
    .trx-card:hover {
        background: rgba(30, 41, 59, 0.95);
        border-color: rgba(99, 102, 241, 0.3);
        transform: translateX(4px);
    }

    .trx-icon {
        width: 44px; height: 44px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; flex-shrink: 0;
    }
    .trx-icon.success { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .trx-icon.pending { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .trx-icon.failed  { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

    .trx-info { flex: 1; min-width: 0; }
    .trx-code { color: #e2e8f0; font-weight: 600; font-size: 15px; }
    .trx-meta { color: #64748b; font-size: 12px; margin-top: 4px; display: flex; align-items: center; gap: 6px; }
    .trx-dot  { font-size: 8px; }

    .trx-right { text-align: right; flex-shrink: 0; }
    .trx-amount { color: #f1f5f9; font-weight: 700; font-size: 16px; margin-bottom: 4px; }

    .trx-badge {
        display: inline-block; padding: 3px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 600;
    }
    .trx-badge.success { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .trx-badge.pending { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .trx-badge.failed  { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

    .trx-chevron { color: #475569; font-size: 16px; flex-shrink: 0; transition: color 0.2s; }
    .trx-card:hover .trx-chevron { color: #818cf8; }

    /* EMPTY STATE */
    .trx-empty { text-align: center; padding: 60px 20px; color: #64748b; }
    .trx-empty i { font-size: 48px; margin-bottom: 16px; display: block; color: #334155; }
    .trx-empty h4 { color: #94a3b8; font-size: 18px; margin-bottom: 6px; }
    .trx-empty p { font-size: 14px; margin-bottom: 20px; }
    .trx-browse-btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; background: rgba(99, 102, 241, 0.15);
        color: #818cf8; border: none; border-radius: 10px;
        font-weight: 600; text-decoration: none; transition: all 0.2s;
    }
    .trx-browse-btn:hover { background: rgba(99, 102, 241, 0.25); color: #818cf8; }

    /* PAGINATION */
    .trx-pagination { margin-top: 24px; display: flex; justify-content: center; }
    .trx-pagination .pagination { gap: 4px; }
    .trx-pagination .page-link {
        background: rgba(30, 41, 59, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #94a3b8; border-radius: 8px; padding: 8px 14px;
    }
    .trx-pagination .page-item.active .page-link {
        background: #6366f1; border-color: #6366f1; color: white;
    }

    /* ═══════ DETAIL MODAL ═══════ */
    .trx-modal-overlay {
        position: fixed; inset: 0; z-index: 9999;
        background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(6px);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; visibility: hidden; transition: all 0.3s;
    }
    .trx-modal-overlay.active { opacity: 1; visibility: visible; }

    .trx-modal {
        background: rgba(15, 23, 42, 0.98);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px; width: 420px; max-width: 92vw;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
        transform: scale(0.9) translateY(20px);
        transition: transform 0.3s;
    }
    .trx-modal-overlay.active .trx-modal { transform: scale(1) translateY(0); }

    .trx-modal-close {
        position: absolute; top: 16px; right: 16px;
        background: rgba(255, 255, 255, 0.05); border: none;
        color: #94a3b8; width: 32px; height: 32px;
        border-radius: 8px; display: flex; align-items: center;
        justify-content: center; cursor: pointer; font-size: 14px;
        transition: all 0.2s;
    }
    .trx-modal-close:hover { background: rgba(255, 255, 255, 0.1); color: #fff; }

    .trx-modal-header {
        padding: 30px 28px 20px; text-align: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }
    .trx-modal-icon {
        width: 56px; height: 56px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 28px; margin: 0 auto 12px;
    }
    .trx-modal-icon.success { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .trx-modal-icon.pending { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .trx-modal-icon.failed  { background: rgba(239, 68, 68, 0.15); color: #ef4444; }

    .trx-modal-status { font-size: 18px; font-weight: 700; }
    .trx-modal-status.success { color: #10b981; }
    .trx-modal-status.pending { color: #f59e0b; }
    .trx-modal-status.failed  { color: #ef4444; }

    .trx-modal-body { padding: 20px 28px 28px; }

    .trx-detail-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 0;
    }
    .trx-detail-label { color: #64748b; font-size: 13px; }
    .trx-detail-value { color: #e2e8f0; font-size: 14px; font-weight: 500; }
    .trx-detail-row.total .trx-detail-label { color: #f1f5f9; font-weight: 700; font-size: 15px; }
    .trx-detail-row.total .trx-detail-value { color: #818cf8; font-weight: 700; font-size: 18px; }

    .trx-detail-divider {
        border-top: 1px dashed rgba(255, 255, 255, 0.08);
        margin: 4px 0;
    }
</style>

<script>
    function showDetail(data) {
        const icons = { success: 'bi-check-circle-fill', pending: 'bi-clock-fill', failed: 'bi-x-circle-fill' };

        const iconEl = document.getElementById('modalIcon');
        iconEl.className = 'trx-modal-icon ' + data.status;
        iconEl.innerHTML = '<i class="bi ' + icons[data.status] + '"></i>';

        const statusEl = document.getElementById('modalStatus');
        statusEl.className = 'trx-modal-status ' + data.status;
        statusEl.textContent = data.status_label;

        document.getElementById('modalCode').textContent = data.code;
        document.getElementById('modalPackage').textContent = data.package;
        document.getElementById('modalMethod').textContent = data.method;
        document.getElementById('modalDate').textContent = data.date;
        document.getElementById('modalAmount').textContent = data.amount;
        document.getElementById('modalTax').textContent = data.tax;
        document.getElementById('modalTotal').textContent = data.total;

        document.getElementById('trxModal').classList.add('active');
    }

    function closeDetail() {
        document.getElementById('trxModal').classList.remove('active');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDetail();
    });
</script>
@endsection
