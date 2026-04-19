@extends('layouts.app')

@section('title', 'Payment via ' . $paymentMethod->provider)

@section('content')
<div class="ewallet-page">
    <!-- Left: Product Info -->
    <div class="ew-sidebar">
        <h1 class="ew-title">Secure Payment</h1>
        <div class="ew-product">
            <h3>{{ $package->package_name }}</h3>
            <div class="ew-product-icon">
                <i class="bi bi-router-fill"></i>
            </div>
            <div class="ew-product-price">IDR {{ number_format($package->price, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Center: Payment Form -->
    <div class="ew-main">
        <div class="ew-card">
            <h2 class="ew-card-title">Payment via {{ $paymentMethod->provider }}</h2>
            <div class="ew-divider"></div>

            <div class="ew-form-group">
                <label for="receiptEmail">Email for receipt</label>
                <input type="email" id="receiptEmail" class="ew-input" placeholder="Optional" value="{{ Auth::user()->email }}">
            </div>

            <div class="ew-partner">
                <div class="ew-partner-icon" style="color: {{ $paymentMethod->provider === 'Dana' ? '#108EE9' : ($paymentMethod->provider === 'GoPay' ? '#00AED6' : ($paymentMethod->provider === 'OVO' ? '#4C3494' : ($paymentMethod->provider === 'ShopeePay' ? '#EE4D2D' : '#E82529'))) }};">
                    <i class="bi bi-wallet2"></i>
                </div>
                <span class="ew-partner-label">{{ $paymentMethod->provider }} <span class="ew-partner-badge">PARTNER</span></span>
            </div>

            <div class="ew-disclaimer">
                By submitting payment information you acknowledge that you are at least 18 years old, and that you have
                read, understood and agree to be bound by Netify's
                <a href="#">End-User License Agreement</a>,
                <a href="#">Privacy Policy</a>, and
                <a href="#">Refund Policy</a>,
                along with the applicable refund and cancellation policies. You authorize Netify to charge the total amount shown on this page plus any applicable tax.
            </div>
        </div>

        <div class="ew-bottom">
            <div class="ew-total">Total <strong>Rp{{ number_format($package->price * 1.11, 0, ',', '.') }}</strong></div>
            <button class="ew-continue-btn" onclick="showEwPinModal()">Continue</button>
        </div>
    </div>

    <!-- Right: Order Summary -->
    <div class="ew-summary">
        <h4 class="ew-summary-title">Order summary</h4>
        <div class="ew-summary-divider"></div>

        <div class="ew-summary-item">
            <div class="ew-summary-item-icon">
                <i class="bi bi-router-fill"></i>
            </div>
            <div class="ew-summary-item-info">
                <div class="ew-summary-item-name">{{ $package->package_name }}</div>
                <div class="ew-summary-item-desc">{{ $package->speed_mbps }} Mbps</div>
            </div>
            <div class="ew-summary-item-price">Rp{{ number_format($package->price, 0, ',', '.') }}</div>
        </div>

        <div class="ew-summary-divider"></div>

        <div class="ew-summary-row">
            <span>SubTotal</span>
            <span>Rp{{ number_format($package->price, 0, ',', '.') }}</span>
        </div>
        <div class="ew-summary-row total">
            <span>Total</span>
            <div>
                <div class="ew-total-amount">Rp{{ number_format($package->price * 1.11, 0, ',', '.') }}</div>
                <div class="ew-total-vat">(Including 11% VAT Rp{{ number_format($package->price * 0.11, 0, ',', '.') }})</div>
            </div>
        </div>
    </div>
</div>

<!-- PIN Modal -->
<div class="ew-pin-overlay" id="ewPinModal">
    <div class="ew-pin-modal">
        <button class="ew-pin-close" onclick="closeEwPinModal()"><i class="bi bi-x-lg"></i></button>
        <div class="ew-pin-header">
            <div class="ew-pin-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h4>Verifikasi PIN</h4>
            <p id="ewPinLabel">Masukkan PIN {{ $paymentMethod->provider }} Anda</p>
        </div>
        <div class="ew-pin-inputs" id="ewPinInputs">
            <input type="password" maxlength="1" class="ew-pin-digit" data-idx="0" inputmode="numeric">
            <input type="password" maxlength="1" class="ew-pin-digit" data-idx="1" inputmode="numeric">
            <input type="password" maxlength="1" class="ew-pin-digit" data-idx="2" inputmode="numeric">
            <input type="password" maxlength="1" class="ew-pin-digit" data-idx="3" inputmode="numeric">
            <input type="password" maxlength="1" class="ew-pin-digit" data-idx="4" inputmode="numeric">
            <input type="password" maxlength="1" class="ew-pin-digit" data-idx="5" inputmode="numeric">
        </div>
        <div class="ew-pin-error" id="ewPinError" style="display:none;">
            <i class="bi bi-exclamation-triangle-fill"></i> <span id="ewPinErrorMsg">PIN salah</span>
        </div>
        <button class="ew-pin-confirm" id="ewPinConfirm" onclick="submitEwPayment()" disabled>Konfirmasi Pembayaran</button>
        <div class="ew-pin-loading" id="ewPinLoading" style="display:none;">
            <div class="spinner-border text-primary" role="status"></div>
            <span>Memproses pembayaran...</span>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="ew-success-overlay" id="ewSuccessModal" style="display:none;">
    <div class="ew-success-modal">
        <div class="ew-success-icon"><i class="bi bi-check-circle-fill"></i></div>
        <h3>Pembayaran Berhasil!</h3>
        <p>Layanan Anda sedang diproses oleh tim kami.</p>
        <div class="ew-success-trx" id="ewSuccessTrx"></div>
        <a href="{{ route('customer.home') }}" class="ew-success-btn"><i class="bi bi-house"></i> Kembali ke Beranda</a>
    </div>
</div>

<script>
    // PIN Modal
    function showEwPinModal() {
        document.getElementById('ewPinModal').classList.add('open');
        document.querySelectorAll('.ew-pin-digit').forEach(i => i.value = '');
        document.getElementById('ewPinError').style.display = 'none';
        setTimeout(() => document.querySelector('.ew-pin-digit[data-idx="0"]').focus(), 200);
    }
    function closeEwPinModal() {
        document.getElementById('ewPinModal').classList.remove('open');
    }

    document.querySelectorAll('.ew-pin-digit').forEach(input => {
        input.addEventListener('input', function() {
            const idx = parseInt(this.dataset.idx);
            if (this.value.length === 1 && idx < 5) {
                document.querySelector(`.ew-pin-digit[data-idx="${idx + 1}"]`).focus();
            }
            let pin = '';
            document.querySelectorAll('.ew-pin-digit').forEach(i => pin += i.value);
            document.getElementById('ewPinConfirm').disabled = pin.length !== 6;
        });
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '' && parseInt(this.dataset.idx) > 0) {
                document.querySelector(`.ew-pin-digit[data-idx="${parseInt(this.dataset.idx) - 1}"]`).focus();
            }
        });
    });

    function submitEwPayment() {
        let pin = '';
        document.querySelectorAll('.ew-pin-digit').forEach(i => pin += i.value);
        if (pin.length !== 6) return;

        const btn = document.getElementById('ewPinConfirm');
        const loading = document.getElementById('ewPinLoading');
        const errorDiv = document.getElementById('ewPinError');
        btn.style.display = 'none';
        loading.style.display = 'flex';
        errorDiv.style.display = 'none';

        fetch('{{ route("customer.checkout.pay") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                package_id: {{ $package->id }},
                payment_method_id: {{ $paymentMethod->id }},
                pin: pin,
                receipt_email: document.getElementById('receiptEmail').value
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeEwPinModal();
                document.getElementById('ewSuccessTrx').textContent = data.transaction_code;
                document.getElementById('ewSuccessModal').style.display = 'flex';
            } else {
                document.getElementById('ewPinErrorMsg').textContent = data.message;
                errorDiv.style.display = 'flex';
                btn.style.display = 'block';
                loading.style.display = 'none';
                document.querySelectorAll('.ew-pin-digit').forEach(i => i.value = '');
                document.querySelector('.ew-pin-digit[data-idx="0"]').focus();
            }
        })
        .catch(() => {
            document.getElementById('ewPinErrorMsg').textContent = 'Terjadi kesalahan.';
            errorDiv.style.display = 'flex';
            btn.style.display = 'block';
            loading.style.display = 'none';
        });
    }
</script>

<style>
    body { overflow: hidden !important; }
    main { height: 100vh; overflow: hidden; }
    footer, .footer, .site-footer { display: none !important; }

    .ewallet-page {
        display: grid;
        grid-template-columns: 250px 1fr 300px;
        height: calc(100vh - 70px);
        overflow: hidden;
    }

    /* LEFT SIDEBAR */
    .ew-sidebar {
        background: #0a0a0a;
        padding: 40px 24px;
        display: flex;
        flex-direction: column;
        gap: 30px;
    }
    .ew-title {
        font-size: 22px;
        font-weight: 700;
        color: #22d3ee;
        font-style: italic;
    }
    .ew-product h3 { color: #f1f5f9; font-size: 16px; font-weight: 600; margin-bottom: 16px; }
    .ew-product-icon {
        width: 72px; height: 72px;
        background: linear-gradient(135deg, #b8860b, #d4a843);
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 32px; color: #0a0a0a;
        margin-bottom: 12px;
    }
    .ew-product-price { color: #94a3b8; font-size: 14px; }

    /* CENTER MAIN */
    .ew-main {
        background: #f8fafc;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ew-card {
        max-width: 560px;
    }
    .ew-card-title {
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 20px;
    }
    .ew-divider { height: 1px; background: #e2e8f0; margin-bottom: 24px; }
    .ew-form-group { margin-bottom: 20px; }
    .ew-form-group label { display: block; color: #64748b; font-size: 13px; margin-bottom: 6px; }
    .ew-input {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        color: #1e293b;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s;
    }
    .ew-input:focus { border-color: #6366f1; }
    .ew-input::placeholder { color: #94a3b8; }

    .ew-partner {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
    }
    .ew-partner-icon { font-size: 24px; }
    .ew-partner-label { color: #64748b; font-size: 14px; }
    .ew-partner-badge {
        font-size: 10px;
        color: #94a3b8;
        letter-spacing: 2px;
        margin-left: 4px;
    }

    .ew-disclaimer {
        font-size: 11px;
        color: #94a3b8;
        line-height: 1.6;
    }
    .ew-disclaimer a { color: #6366f1; text-decoration: underline; }

    .ew-bottom {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 16px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
        max-width: 560px;
    }
    .ew-total { color: #475569; font-size: 15px; }
    .ew-total strong { color: #1e293b; font-size: 18px; }
    .ew-continue-btn {
        padding: 12px 32px;
        background: #22c55e;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .ew-continue-btn:hover { background: #16a34a; transform: translateY(-1px); }

    /* RIGHT SUMMARY */
    .ew-summary {
        background: #f1f5f9;
        padding: 40px 24px;
        border-left: 1px solid #e2e8f0;
    }
    .ew-summary-title { color: #64748b; font-size: 14px; font-weight: 400; margin-bottom: 16px; }
    .ew-summary-divider { height: 1px; background: #e2e8f0; margin: 16px 0; }

    .ew-summary-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ew-summary-item-icon {
        width: 48px; height: 48px;
        background: #e2e8f0;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        color: #94a3b8; font-size: 20px;
    }
    .ew-summary-item-info { flex: 1; }
    .ew-summary-item-name { color: #1e293b; font-size: 14px; font-weight: 600; }
    .ew-summary-item-desc { color: #94a3b8; font-size: 12px; }
    .ew-summary-item-price { color: #1e293b; font-size: 14px; font-weight: 600; }

    .ew-summary-row {
        display: flex;
        justify-content: space-between;
        color: #64748b;
        font-size: 14px;
        margin-bottom: 8px;
    }
    .ew-summary-row.total { margin-top: 8px; }
    .ew-total-amount { color: #1e293b; font-weight: 700; font-size: 16px; text-align: right; }
    .ew-total-vat { color: #94a3b8; font-size: 11px; text-align: right; }

    /* PIN MODAL (reuse dark theme) */
    .ew-pin-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(8px);
        display: flex; align-items: center; justify-content: center;
        z-index: 1050;
        opacity: 0; pointer-events: none;
        transition: opacity 0.3s;
    }
    .ew-pin-overlay.open { opacity: 1; pointer-events: all; }
    .ew-pin-modal {
        background: linear-gradient(145deg, #1e293b, #0f172a);
        border: 1px solid rgba(99,102,241,0.3);
        border-radius: 24px; padding: 40px;
        width: 400px; max-width: 90vw;
        text-align: center; position: relative;
        box-shadow: 0 25px 60px rgba(0,0,0,0.5);
    }
    .ew-pin-close { position: absolute; top: 16px; right: 16px; background: none; border: none; color: #64748b; font-size: 18px; cursor: pointer; }
    .ew-pin-icon { width: 60px; height: 60px; border-radius: 50%; background: rgba(99,102,241,0.15); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; color: #6366f1; font-size: 28px; }
    .ew-pin-header h4 { color: #f1f5f9; font-size: 20px; margin-bottom: 6px; }
    .ew-pin-header p { color: #64748b; font-size: 13px; margin-bottom: 24px; }
    .ew-pin-inputs { display: flex; justify-content: center; gap: 10px; margin-bottom: 20px; }
    .ew-pin-digit {
        width: 48px; height: 56px;
        background: rgba(15,23,42,0.8);
        border: 2px solid rgba(255,255,255,0.1);
        border-radius: 12px; color: white;
        font-size: 24px; text-align: center; outline: none;
        transition: border-color 0.2s;
    }
    .ew-pin-digit:focus { border-color: #6366f1; box-shadow: 0 0 12px rgba(99,102,241,0.3); }
    .ew-pin-error { color: #ef4444; font-size: 13px; margin-bottom: 16px; display: flex; align-items: center; justify-content: center; gap: 6px; }
    .ew-pin-confirm {
        width: 100%; padding: 16px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white; border: none; border-radius: 14px;
        font-weight: 700; font-size: 15px; cursor: pointer;
        transition: all 0.3s;
    }
    .ew-pin-confirm:disabled { opacity: 0.4; cursor: not-allowed; }
    .ew-pin-confirm:hover:not(:disabled) { box-shadow: 0 8px 24px rgba(99,102,241,0.4); }
    .ew-pin-loading { display: flex; flex-direction: column; align-items: center; gap: 12px; color: #94a3b8; font-size: 14px; }

    /* SUCCESS MODAL */
    .ew-success-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.85);
        backdrop-filter: blur(10px);
        display: flex; align-items: center; justify-content: center;
        z-index: 1060;
    }
    .ew-success-modal {
        background: linear-gradient(145deg, #1e293b, #0f172a);
        border: 1px solid rgba(16,185,129,0.3);
        border-radius: 24px; padding: 50px 40px;
        width: 420px; max-width: 90vw; text-align: center;
        box-shadow: 0 25px 60px rgba(0,0,0,0.5);
    }
    .ew-success-icon {
        width: 80px; height: 80px; border-radius: 50%;
        background: rgba(16,185,129,0.15);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px; color: #10b981; font-size: 40px;
        animation: ewPulse 0.6s ease;
    }
    @keyframes ewPulse { 0% { transform: scale(0); } 60% { transform: scale(1.2); } 100% { transform: scale(1); } }
    .ew-success-modal h3 { color: #f1f5f9; font-size: 22px; margin-bottom: 8px; }
    .ew-success-modal p { color: #94a3b8; font-size: 14px; margin-bottom: 16px; }
    .ew-success-trx {
        background: rgba(16,185,129,0.1);
        border: 1px solid rgba(16,185,129,0.3);
        color: #10b981; padding: 10px 20px; border-radius: 10px;
        font-family: monospace; font-size: 16px; font-weight: 700;
        margin-bottom: 24px; display: inline-block;
    }
    .ew-success-btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 14px 28px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white; border: none; border-radius: 14px;
        font-weight: 600; text-decoration: none; transition: all 0.3s;
    }
    .ew-success-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(16,185,129,0.4); color: white; }

    @media (max-width: 900px) {
        .ewallet-page { grid-template-columns: 1fr; height: auto; }
        .ew-sidebar { padding: 20px; }
        .ew-main { padding: 20px; }
        .ew-summary { padding: 20px; border-left: none; border-top: 1px solid #e2e8f0; }
    }
</style>
@endsection
