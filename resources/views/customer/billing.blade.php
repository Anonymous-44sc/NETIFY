@extends('layouts.app')

@section('title', 'Tagihan & Pembayaran - Netify')

@section('content')
<div class="customer-billing">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-credit-card"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Tagihan & Pembayaran</h1>
            <p class="cust-page-header-sub">Kelola tagihan dan riwayat pembayaran Anda</p>
        </div>
        <a href="{{ route('customer.billing.history') }}" class="btn-outline" style="margin-left:auto;">
            <i class="bi bi-clock-history"></i> Riwayat
        </a>
    </div>

    <!-- UNPAID BILLS -->
    <section class="billing-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="bi bi-exclamation-circle"></i> Tagihan Belum Dibayar
            </h2>
        </div>

        @if($unpaidBills->count() > 0)
            <div class="bills-grid">
                @foreach($unpaidBills as $bill)
                    <div class="bill-card unpaid">
                        <div class="bill-header">
                            <div class="bill-info">
                                <span class="bill-id">Invoice #{{ $bill->invoice_number }}</span>
                                <span class="bill-period">{{ $bill->period }}</span>
                            </div>
                            <span class="bill-status unpaid">Belum Dibayar</span>
                        </div>
                        <div class="bill-amount">
                            <span class="currency">Rp</span>
                            <span class="value">{{ number_format($bill->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="bill-details">
                            <div class="detail-item">
                                <span class="label">Jatuh Tempo:</span>
                                <span class="value {{ $bill->due_date < now() ? 'text-danger' : '' }}">
                                    {{ \Carbon\Carbon::parse($bill->due_date)->format('d M Y') }}
                                </span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Item:</span>
                                <span class="value">{{ $bill->description ?? 'Paket Internet Bulanan' }}</span>
                            </div>
                        </div>
                        <div class="bill-actions">
                            <button class="btn-primary w-100" onclick="openPaymentModal({{ $bill->id }}, {{ $bill->amount }})">
                                Bayar Sekarang
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h3>Tidak ada tagihan tertunggak</h3>
                <p>Terima kasih telah melakukan pembayaran tepat waktu!</p>
            </div>
        @endif
    </section>

    <!-- PAID BILLS HISTORY -->
    <section class="billing-section mt-5">
        <div class="section-header">
            <h2 class="section-title">
                <i class="bi bi-receipt"></i> Riwayat Tagihan (Lunas)
            </h2>
        </div>

        @if($paidBills->count() > 0)
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Periode</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paidBills as $bill)
                            <tr>
                                <td><span class="fw-bold">#{{ $bill->invoice_number }}</span></td>
                                <td>{{ $bill->period }}</td>
                                <td>{{ \Carbon\Carbon::parse($bill->paid_at)->format('d M Y, H:i') }}</td>
                                <td>Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($bill->payment_method ?? '-') }}</td>
                                <td><span class="badge badge-success">Lunas</span></td>
                                <td>
                                    <button class="btn-icon small" title="Unduh Invoice">
                                        <i class="bi bi-download"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state small">
                <p>Belum ada riwayat pembayaran.</p>
            </div>
        @endif
    </section>
</div>

<!-- PAYMENT MODAL -->
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closePaymentModal()">&times;</span>
        <h2>Konfirmasi Pembayaran</h2>
        <p>Anda akan membayar tagihan sebesar <strong id="paymentAmount"></strong></p>
        
        <form id="paymentForm" action="" method="POST">
            @csrf
            <div class="form-group mb-4">
                <label class="form-label">Pilih Metode Pembayaran</label>
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="bank_transfer" required>
                        <span class="option-content">
                            <i class="bi bi-bank"></i>
                            <span>Transfer Bank</span>
                        </span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="ewallet">
                        <span class="option-content">
                            <i class="bi bi-wallet2"></i>
                            <span>E-Wallet</span>
                        </span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="credit_card">
                        <span class="option-content">
                            <i class="bi bi-credit-card"></i>
                            <span>Kartu Kredit</span>
                        </span>
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn-primary w-100">Proses Pembayaran</button>
        </form>
    </div>
</div>

<style>
    .customer-billing {
        width: 100%;
        padding: 0 0 20px 50px;
    }



    .billing-section {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .section-title {
        color: white;
        font-size: 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bills-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .bill-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 25px;
        transition: all 0.3s ease;
    }

    .bill-card.unpaid {
        border-left: 4px solid #ef4444;
    }

    .bill-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .bill-info {
        display: flex;
        flex-direction: column;
    }

    .bill-id {
        color: white;
        font-weight: 600;
        font-size: 16px;
    }

    .bill-period {
        color: #9ca3af;
        font-size: 13px;
    }

    .bill-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .bill-status.unpaid {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }

    .bill-amount {
        margin-bottom: 20px;
    }

    .currency {
        color: #9ca3af;
        font-size: 16px;
        margin-right: 2px;
    }

    .value {
        color: white;
        font-size: 28px;
        font-weight: 700;
    }

    .bill-details {
        margin-bottom: 20px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .detail-item .label {
        color: #9ca3af;
    }

    .detail-item .value {
        color: white;
    }

    /* PAYMENT MODAL */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: #1e1e2d;
        padding: 30px;
        border-radius: 20px;
        width: 100%;
        max-width: 500px;
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .close-modal {
        position: absolute;
        top: 20px;
        right: 20px;
        color: #9ca3af;
        font-size: 24px;
        cursor: pointer;
    }

    .payment-methods {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-top: 15px;
    }

    .payment-option input {
        display: none;
    }

    .option-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .payment-option input:checked + .option-content {
        background: rgba(79, 156, 255, 0.2);
        border-color: #4f9cff;
        color: white;
    }

    .option-content i {
        font-size: 24px;
    }

    .option-content span {
        font-size: 12px;
    }
</style>

<script>
    function openPaymentModal(billId, amount) {
        document.getElementById('paymentModal').style.display = 'flex';
        document.getElementById('paymentAmount').innerText = 'Rp ' + amount.toLocaleString('id-ID');
        document.getElementById('paymentForm').action = '/customer/billing/pay/' + billId;
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target == document.getElementById('paymentModal')) {
            closePaymentModal();
        }
    }
</script>
@endsection
