@extends('layouts.app')

@section('title', 'Checkout - ' . $package->package_name)

@section('content')
<div class="checkout-page">
    <!-- Header -->
    <div class="checkout-header">
        <div class="header-content">
            <a href="{{ route('customer.packages.list') }}" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <h1 class="checkout-title">
                <i class="bi bi-shield-lock-fill"></i> Pembayaran Aman
            </h1>
        </div>
    </div>

    <div class="checkout-body">
        <!-- LEFT: Package Summary -->
        <div class="checkout-summary">
            <div class="summary-card">
                <div class="summary-badge">
                    <i class="bi bi-box-seam-fill"></i> {{ ucfirst($package->type) }}
                </div>
                
                <h2 class="summary-name">{{ $package->package_name }}</h2>
                
                <div class="summary-speed">
                    <span class="speed-num">{{ $package->speed_mbps }}</span>
                    <span class="speed-unit">Mbps</span>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-price-row">
                    <span class="label">Harga Paket</span>
                    <span class="value">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                </div>
                <div class="summary-price-row">
                    <span class="label">Durasi</span>
                    <span class="value">{{ $package->duration ?? 30 }} Hari</span>
                </div>
                <div class="summary-price-row">
                    <span class="label">PPN (11%)</span>
                    <span class="value">Rp {{ number_format($package->price * 0.11, 0, ',', '.') }}</span>
                </div>

                <div class="summary-divider"></div>

                <!-- Promo Input Area -->
                <div class="promo-container">
                    <label class="promo-label">Kode Voucher Aktif</label>
                    <div class="promo-input-group">
                        <input type="text" id="promoInput" class="promo-input" placeholder="Masukkan kode voucher" value="{{ $activePromoCode ?? request('promo_code') }}" {{ ($activePromoCode ?? request('promo_code')) ? 'readonly disabled' : '' }} style="{{ ($activePromoCode ?? request('promo_code')) ? 'background: rgba(255,255,255,0.05); color: #fff;' : '' }}">
                        <button type="button" class="btn-apply-promo" onclick="applyPromo()" style="{{ ($activePromoCode ?? request('promo_code')) ? 'display: none;' : '' }}">Gunakan</button>
                    </div>
                    <div id="promoMessage" class="promo-message"></div>
                </div>

                <!-- Summary Totals -->
                <div class="summary-totals-box">
                    <div class="summary-price-row" id="discountRow" style="display: none;">
                        <span class="label text-success"><i class="bi bi-tag-fill"></i> Diskon (<span id="discountPercent">0</span>%)</span>
                        <span class="value text-success">- Rp <span id="discountAmount">0</span></span>
                    </div>

                    <div class="summary-total mt-2">
                        <span class="label">Total Pembayaran</span>
                        <div class="text-end">
                            <span class="amount-original" id="originalTotalAmount" style="display: none; text-decoration: line-through; color: #64748b; font-size: 13px; font-weight: normal; margin-right: 6px;">Rp {{ number_format($package->price * 1.11, 0, ',', '.') }}</span>
                            <span class="amount" id="finalTotalAmount" data-base-price="{{ $package->price }}" data-tax-percent="0.11">Rp {{ number_format($package->price * 1.11, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Hidden inputs for submission -->
                <input type="hidden" id="appliedPromoCode" value="">
                <input type="hidden" id="appliedDiscountPercent" value="0">

                @if($package->features && count($package->features))
                <div class="summary-features">
                    <div class="features-title">Termasuk dalam paket:</div>
                    @foreach($package->features as $feature)
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- RIGHT: Payment Methods -->
        <div class="checkout-payment">
            <h3 class="payment-title">Pilih Metode Pembayaran</h3>

            <!-- CREDIT/DEBIT CARD Option -->
            <div class="payment-option" id="cardOption" onclick="selectPaymentType('card')">
                <div class="option-left">
                    <div class="card-brands">
                        <img src="https://img.icons8.com/color/32/visa.png" alt="Visa">
                        <img src="https://img.icons8.com/color/32/mastercard-logo.png" alt="Mastercard">
                        <img src="https://img.icons8.com/color/32/amex.png" alt="Amex">
                    </div>
                </div>
                <div class="option-right">
                    <span class="option-label">Credit / Debit Card</span>
                    <i class="bi bi-chevron-right option-arrow"></i>
                </div>
            </div>

            <!-- Card Expansion Panel -->
            <div class="payment-expand" id="cardExpand">
                @if($cards->count() > 0)
                    <div class="saved-methods-list">
                        @foreach($cards as $card)
                        <div class="saved-method-item" onclick="selectPaymentMethod({{ $card->id }}, 'card', '{{ $card->provider }}')" data-method-id="{{ $card->id }}">
                            <div class="method-icon card-icon">
                                <i class="bi bi-credit-card-2-front-fill"></i>
                            </div>
                            <div class="method-info">
                                <div class="method-name">{{ $card->provider }}</div>
                                <div class="method-detail">**** **** **** {{ substr($card->account_number, -4) }}</div>
                            </div>
                            <div class="method-check">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="no-methods">
                        <i class="bi bi-credit-card"></i>
                        <p>Belum ada kartu tersimpan</p>
                        <a href="{{ route('customer.payment-methods') }}" class="add-method-link">
                            <i class="bi bi-plus-circle"></i> Tambah Kartu
                        </a>
                    </div>
                @endif
            </div>

            <!-- E-WALLET Option -->
            <div class="payment-option" id="walletOption" onclick="selectPaymentType('wallet')">
                <div class="option-left">
                    <div class="wallet-icon-wrap">
                        <i class="bi bi-wallet2" style="font-size: 24px; color: #10b981;"></i>
                    </div>
                </div>
                <div class="option-right">
                    <span class="option-label">E-Wallet</span>
                    <i class="bi bi-chevron-down option-arrow" id="walletArrow"></i>
                </div>
            </div>

            <!-- E-Wallet Expansion Panel (Dropdown) -->
            <div class="payment-expand" id="walletExpand">
                <div class="wallet-grid">
                    @foreach($supportedWallets as $sw)
                    <div class="wallet-item {{ $sw['is_active'] ? 'active' : 'inactive' }}" 
                         @if($sw['is_active'])
                            onclick="selectPaymentMethod({{ $sw['payment_method_id'] }}, 'wallet', '{{ $sw['name'] }}')"
                            data-method-id="{{ $sw['payment_method_id'] }}"
                         @else
                            onclick="redirectToAddWallet('{{ $sw['name'] }}')"
                         @endif
                    >
                        <div class="wallet-icon" style="background: {{ $sw['color'] }}20; color: {{ $sw['color'] }};">
                            <i class="bi {{ $sw['icon'] }}"></i>
                        </div>
                        <div class="wallet-name">{{ $sw['name'] }}</div>
                        @if($sw['is_active'])
                            <div class="wallet-status active-status">
                                <i class="bi bi-check-circle-fill"></i> Aktif
                            </div>
                        @else
                            <div class="wallet-status inactive-status">
                                <i class="bi bi-plus-circle"></i> Tambah
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <button class="btn-pay" id="payButton" onclick="showPinModal()" disabled>
                <i class="bi bi-lock-fill"></i>
                <span>Bayar Sekarang</span>
                <span class="pay-amount" id="payButtonAmount">Rp {{ number_format($package->price * 1.11, 0, ',', '.') }}</span>
            </button>

            <div class="payment-footer-note">
                <i class="bi bi-shield-check"></i>
                Transaksi Anda dilindungi enkripsi end-to-end
            </div>
        </div>
    </div>
</div>

<!-- PIN Verification Modal -->
<div class="pin-modal-overlay" id="pinModal">
    <div class="pin-modal">
        <button class="pin-close" onclick="closePinModal()"><i class="bi bi-x-lg"></i></button>
        
        <div class="pin-header">
            <div class="pin-lock-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h4>Verifikasi PIN</h4>
            <p id="pinMethodLabel">Masukkan PIN metode pembayaran Anda</p>
        </div>

        <div class="pin-input-group" id="pinInputGroup">
            <input type="password" maxlength="1" class="pin-digit" data-index="0" inputmode="numeric" autofocus>
            <input type="password" maxlength="1" class="pin-digit" data-index="1" inputmode="numeric">
            <input type="password" maxlength="1" class="pin-digit" data-index="2" inputmode="numeric">
            <input type="password" maxlength="1" class="pin-digit" data-index="3" inputmode="numeric">
            <input type="password" maxlength="1" class="pin-digit" data-index="4" inputmode="numeric">
            <input type="password" maxlength="1" class="pin-digit" data-index="5" inputmode="numeric">
        </div>

        <div class="pin-error" id="pinError" style="display:none;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span id="pinErrorMsg">PIN salah</span>
        </div>

        <button class="btn-confirm-pin" id="confirmPinBtn" onclick="submitPayment()" disabled>
            Konfirmasi Pembayaran
        </button>

        <div class="pin-loading" id="pinLoading" style="display:none;">
            <div class="spinner-border text-primary" role="status"></div>
            <span>Memproses pembayaran...</span>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="success-modal-overlay" id="successModal" style="display:none;">
    <div class="success-modal">
        <div class="success-icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <h3>Pembayaran Berhasil!</h3>
        <p>Layanan Anda sedang diproses oleh tim kami.</p>
        <div class="success-trx" id="successTrxCode"></div>
        <a href="{{ route('customer.home') }}" class="btn-back-home">
            <i class="bi bi-house"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<script>
    let selectedPaymentMethodId = null;
    let selectedPaymentType = null;
    let selectedProviderName = '';
    let currentDiscountPercent = 0;
    
    // Auto-apply promo on load if present in URL
    document.addEventListener('DOMContentLoaded', function() {
        const promoInput = document.getElementById('promoInput');
        if (promoInput && promoInput.value.trim() !== '') {
            applyPromo();
        }
    });

    // ====== PROMO LOGIC ======
    function applyPromo() {
        const codeInput = document.getElementById('promoInput');
        const code = codeInput.value.trim();
        const msgDiv = document.getElementById('promoMessage');
        const btn = document.querySelector('.btn-apply-promo');
        
        if (!code) {
            msgDiv.textContent = 'Silakan masukkan kode promo.';
            msgDiv.className = 'promo-message error';
            return;
        }
        
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
        btn.disabled = true;
        
        fetch('{{ route("customer.promo.apply") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ promo_code: code })
        })
        .then(response => response.json())
        .then(data => {
            btn.innerHTML = 'Gunakan';
            btn.disabled = false;
            
            if (data.success) {
                msgDiv.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + data.message;
                msgDiv.className = 'promo-message success';
                
                // Set hidden inputs
                document.getElementById('appliedPromoCode').value = data.promo_code;
                document.getElementById('appliedDiscountPercent').value = data.discount_percent;
                currentDiscountPercent = data.discount_percent;
                
                // Recalculate Totals
                recalculateTotals();
                
                codeInput.disabled = true;
                btn.style.display = 'none'; // Hide apply button
            } else {
                msgDiv.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> ' + data.message;
                msgDiv.className = 'promo-message error';
            }
        })
        .catch(err => {
            btn.innerHTML = 'Gunakan';
            btn.disabled = false;
            msgDiv.textContent = 'Terjadi kesalahan sistem.';
            msgDiv.className = 'promo-message error';
        });
    }

    function recalculateTotals() {
        const finalAmountSpan = document.getElementById('finalTotalAmount');
        const basePrice = parseFloat(finalAmountSpan.getAttribute('data-base-price'));
        const taxRate = parseFloat(finalAmountSpan.getAttribute('data-tax-percent'));
        
        // Calculate original
        const originalTotal = basePrice * (1 + taxRate);
        
        // Calculate discount
        const discountAmount = originalTotal * (currentDiscountPercent / 100);
        const finalTotal = originalTotal - discountAmount;
        
        // Update UI
        document.getElementById('discountRow').style.display = 'flex';
        document.getElementById('discountPercent').textContent = currentDiscountPercent;
        document.getElementById('discountAmount').textContent = formatRupiah(discountAmount);
        
        document.getElementById('originalTotalAmount').style.display = 'inline-block';
        finalAmountSpan.textContent = 'Rp ' + formatRupiah(finalTotal);
        
        // Update Pay Button
        document.getElementById('payButtonAmount').textContent = 'Rp ' + formatRupiah(finalTotal);
    }
    
    function formatRupiah(angka) {
        return Math.floor(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // ====== PAYMENT TYPE SELECTION ======
    function selectPaymentType(type) {
        // Toggle expansion
        const cardExpand = document.getElementById('cardExpand');
        const walletExpand = document.getElementById('walletExpand');
        const cardOption = document.getElementById('cardOption');
        const walletOption = document.getElementById('walletOption');
        const walletArrow = document.getElementById('walletArrow');

        if (type === 'card') {
            cardExpand.classList.toggle('open');
            walletExpand.classList.remove('open');
            cardOption.classList.toggle('selected');
            walletOption.classList.remove('selected');
            walletArrow.className = 'bi bi-chevron-down option-arrow';
        } else {
            walletExpand.classList.toggle('open');
            cardExpand.classList.remove('open');
            walletOption.classList.toggle('selected');
            cardOption.classList.remove('selected');
            walletArrow.className = walletExpand.classList.contains('open') ? 'bi bi-chevron-up option-arrow' : 'bi bi-chevron-down option-arrow';
        }
    }

    // ====== PAYMENT METHOD SELECTION ======
    function selectPaymentMethod(methodId, type, providerName) {
        if (type === 'wallet') {
            // Redirect to dedicated e-wallet payment page
            window.location.href = '/customer/checkout/{{ $package->id }}/ewallet/' + methodId;
            return;
        }

        selectedPaymentMethodId = methodId;
        selectedPaymentType = type;
        selectedProviderName = providerName;

        // Update UI
        document.querySelectorAll('.saved-method-item, .wallet-item.active').forEach(el => {
            el.classList.remove('chosen');
        });

        const chosen = document.querySelector(`[data-method-id="${methodId}"]`);
        if (chosen) chosen.classList.add('chosen');

        // Enable pay button
        document.getElementById('payButton').disabled = false;
    }

    // ====== REDIRECT FOR INACTIVE WALLETS ======
    function redirectToAddWallet(walletName) {
        // Redirect to payment methods page
        window.location.href = '{{ route("customer.payment-methods") }}?add=' + walletName.toLowerCase();
    }

    // ====== PIN MODAL ======
    function showPinModal() {
        if (!selectedPaymentMethodId) return;
        
        document.getElementById('pinModal').classList.add('open');
        document.getElementById('pinMethodLabel').textContent = 'Masukkan PIN untuk ' + selectedProviderName;
        document.getElementById('pinError').style.display = 'none';
        
        // Clear & focus
        document.querySelectorAll('.pin-digit').forEach(input => { input.value = ''; });
        setTimeout(() => { document.querySelector('.pin-digit[data-index="0"]').focus(); }, 200);
    }

    function closePinModal() {
        document.getElementById('pinModal').classList.remove('open');
    }

    // PIN Input Auto-advance
    document.querySelectorAll('.pin-digit').forEach(input => {
        input.addEventListener('input', function() {
            const idx = parseInt(this.dataset.index);
            if (this.value.length === 1 && idx < 5) {
                document.querySelector(`.pin-digit[data-index="${idx + 1}"]`).focus();
            }
            checkPinComplete();
        });

        input.addEventListener('keydown', function(e) {
            const idx = parseInt(this.dataset.index);
            if (e.key === 'Backspace' && this.value === '' && idx > 0) {
                document.querySelector(`.pin-digit[data-index="${idx - 1}"]`).focus();
            }
        });
    });

    function checkPinComplete() {
        let pin = '';
        document.querySelectorAll('.pin-digit').forEach(input => { pin += input.value; });
        document.getElementById('confirmPinBtn').disabled = pin.length !== 6;
    }

    // ====== SUBMIT PAYMENT ======
    function submitPayment() {
        let pin = '';
        document.querySelectorAll('.pin-digit').forEach(input => { pin += input.value; });
        if (pin.length !== 6) return;

        const btn = document.getElementById('confirmPinBtn');
        const loading = document.getElementById('pinLoading');
        const errorDiv = document.getElementById('pinError');

        btn.style.display = 'none';
        loading.style.display = 'flex';
        errorDiv.style.display = 'none';

        fetch('{{ route("customer.checkout.pay") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                package_id: {{ $package->id }},
                payment_method_id: selectedPaymentMethodId,
                pin: pin,
                promo_code: document.getElementById('appliedPromoCode').value
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                closePinModal();
                // Show success
                document.getElementById('successTrxCode').textContent = data.transaction_code;
                document.getElementById('successModal').style.display = 'flex';
            } else {
                // Show error
                document.getElementById('pinErrorMsg').textContent = data.message;
                errorDiv.style.display = 'flex';
                btn.style.display = 'block';
                loading.style.display = 'none';
                // Clear PIN
                document.querySelectorAll('.pin-digit').forEach(input => { input.value = ''; });
                document.querySelector('.pin-digit[data-index="0"]').focus();
            }
        })
        .catch(() => {
            document.getElementById('pinErrorMsg').textContent = 'Terjadi kesalahan. Coba lagi.';
            errorDiv.style.display = 'flex';
            btn.style.display = 'block';
            loading.style.display = 'none';
        });
    }
</script>

<style>
    /* Force no scroll on checkout page */
    body { overflow: hidden !important; }
    main { padding-top: 70px !important; height: calc(100vh - 0px); overflow: hidden; }
    footer, .footer, .site-footer { display: none !important; }

    .checkout-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 15px 20px;
        height: calc(100vh - 70px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    /* ===== HEADER ===== */
    .checkout-header {
        margin-bottom: 12px;
    }

    .back-link {
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
        transition: color 0.2s;
    }
    .back-link:hover { color: #e2e8f0; }

    .checkout-title {
        font-size: 24px;
        font-weight: 700;
        color: white;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .checkout-title i { color: #10b981; }

    /* ===== BODY: TWO COLUMNS ===== */
    .checkout-body {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        align-items: start;
        flex: 1;
        overflow: hidden;
    }

    /* ===== LEFT: SUMMARY ===== */
    .summary-card {
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 18px;
        backdrop-filter: blur(10px);
    }

    .summary-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .summary-name {
        font-size: 20px;
        font-weight: 700;
        color: #f1f5f9;
        margin-bottom: 4px;
    }

    .summary-speed {
        display: flex;
        align-items: baseline;
        gap: 4px;
        margin-bottom: 8px;
    }
    .speed-num {
        font-size: 34px;
        font-weight: 800;
        background: linear-gradient(135deg, #fff, #94a3b8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1;
    }
    .speed-unit { font-size: 16px; color: #94a3b8; }

    .summary-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.08);
        margin: 8px 0;
    }

    .summary-price-row {
        display: flex;
        justify-content: space-between;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 4px;
    }
    .summary-price-row .value { color: #e2e8f0; }

    .summary-totals-box {
        margin-top: 12px;
        background: rgba(15, 23, 42, 0.4);
        padding: 12px;
        border-radius: 12px;
        border: 1px dashed rgba(255,255,255,0.08);
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .summary-total .label { color: #94a3b8; font-size: 13px; }
    .summary-total .amount {
        font-size: 18px;
        font-weight: 700;
        color: #fff;
    }

    /* Promo Input Box */
    .promo-container {
        margin: 16px 0;
    }
    .promo-label {
        font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase;
        letter-spacing: 0.5px; margin-bottom: 8px; display: block;
    }
    .promo-input-group {
        display: flex; gap: 8px;
    }
    .promo-input {
        flex: 1; background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff; padding: 10px 14px; border-radius: 10px; font-size: 13px; text-transform: uppercase;
        transition: border-color 0.2s;
    }
    .promo-input:focus { border-color: #6366f1; outline: none; }
    .promo-input:disabled { opacity: 0.6; cursor: not-allowed; }
    
    .btn-apply-promo {
        background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3);
        padding: 0 16px; border-radius: 10px; font-weight: 600; font-size: 12px; cursor: pointer; transition: all 0.2s;
    }
    .btn-apply-promo:hover { background: rgba(99, 102, 241, 0.25); color: #fff; }
    
    .promo-message {
        font-size: 12px; margin-top: 8px; display: flex; align-items: center; gap: 4px;
    }
    .promo-message.success { color: #10b981; }
    .promo-message.error { color: #ef4444; }

    .summary-features {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .features-title { color: #94a3b8; font-size: 10px; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
    .feature-item {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #cbd5e1;
        font-size: 11px;
        margin-bottom: 2px;
    }
    .feature-item i { color: #10b981; font-size: 12px; }

    /* ===== RIGHT: PAYMENT ===== */
    .payment-title {
        font-size: 16px;
        font-weight: 600;
        color: #f1f5f9;
        margin-bottom: 14px;
    }

    /* Payment Option Row */
    .payment-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(30, 41, 59, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 12px;
        padding: 12px 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 4px;
    }
    .payment-option:hover {
        background: rgba(30, 41, 59, 0.9);
        border-color: rgba(99, 102, 241, 0.4);
    }
    .payment-option.selected {
        background: rgba(30, 41, 59, 0.95);
        border-color: rgba(99, 102, 241, 0.5);
        box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);
    }

    .option-left { display: flex; align-items: center; gap: 12px; }
    .option-right { display: flex; align-items: center; gap: 12px; }
    .option-label { color: #e2e8f0; font-weight: 600; font-size: 15px; }
    .option-arrow { color: #64748b; font-size: 14px; transition: transform 0.3s; }

    .card-brands {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .card-brands img { width: 32px; height: auto; border-radius: 4px; }

    /* Expansion Panel */
    .payment-expand {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease, padding 0.3s ease;
        margin-bottom: 8px;
    }
    .payment-expand.open {
        max-height: 500px;
        padding: 12px 0;
    }

    /* Saved Methods List */
    .saved-methods-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .saved-method-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .saved-method-item:hover {
        background: rgba(15, 23, 42, 0.9);
        border-color: rgba(99, 102, 241, 0.3);
    }
    .saved-method-item.chosen {
        border-color: rgba(99, 102, 241, 0.6);
        background: rgba(99, 102, 241, 0.1);
    }

    .method-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .card-icon { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }

    .method-info { flex: 1; }
    .method-name { color: #e2e8f0; font-weight: 600; font-size: 14px; }
    .method-detail { color: #64748b; font-size: 12px; margin-top: 2px; }

    .method-check { color: transparent; font-size: 18px; transition: color 0.2s; }
    .saved-method-item.chosen .method-check { color: #6366f1; }

    /* No methods placeholder */
    .no-methods {
        text-align: center;
        padding: 20px;
        color: #64748b;
    }
    .no-methods i { font-size: 32px; margin-bottom: 8px; display: block; }
    .no-methods p { margin-bottom: 10px; }
    .add-method-link {
        color: #6366f1;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .add-method-link:hover { color: #818cf8; }

    /* Wallet Grid */
    .wallet-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        padding: 4px;
    }

    .wallet-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 12px 10px;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.25s;
    }

    .wallet-item.active:hover {
        border-color: rgba(99, 102, 241, 0.4);
        background: rgba(15, 23, 42, 0.9);
    }
    .wallet-item.active.chosen {
        border-color: rgba(99, 102, 241, 0.6);
        background: rgba(99, 102, 241, 0.1);
    }

    .wallet-item.inactive {
        opacity: 0.45;
        filter: grayscale(0.5);
    }
    .wallet-item.inactive:hover {
        opacity: 0.7;
        filter: grayscale(0);
    }

    .wallet-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .wallet-name { color: #e2e8f0; font-weight: 600; font-size: 13px; }

    .wallet-status { font-size: 11px; font-weight: 500; }
    .active-status { color: #10b981; }
    .inactive-status { color: #64748b; }

    /* Pay Button */
    .btn-pay {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 20px rgba(99, 102, 241, 0.3);
    }
    .btn-pay:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(99, 102, 241, 0.5);
    }
    .btn-pay:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }
    .btn-pay .pay-amount { margin-left: auto; }

    .payment-footer-note {
        text-align: center;
        color: #475569;
        font-size: 11px;
        margin-top: 10px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    /* ===== PIN MODAL ===== */
    .pin-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1050;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
    }
    .pin-modal-overlay.open {
        opacity: 1;
        pointer-events: all;
    }

    .pin-modal {
        background: linear-gradient(145deg, #1e293b, #0f172a);
        border: 1px solid rgba(99, 102, 241, 0.3);
        border-radius: 24px;
        padding: 40px;
        width: 400px;
        max-width: 90vw;
        text-align: center;
        position: relative;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5), 0 0 40px rgba(99, 102, 241, 0.1);
    }

    .pin-close {
        position: absolute;
        top: 16px;
        right: 16px;
        background: none;
        border: none;
        color: #64748b;
        font-size: 18px;
        cursor: pointer;
    }

    .pin-lock-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        color: #6366f1;
        font-size: 28px;
    }

    .pin-header h4 { color: #f1f5f9; font-size: 20px; margin-bottom: 6px; }
    .pin-header p { color: #64748b; font-size: 13px; margin-bottom: 24px; }

    .pin-input-group {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .pin-digit {
        width: 48px;
        height: 56px;
        background: rgba(15, 23, 42, 0.8);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        color: white;
        font-size: 24px;
        text-align: center;
        outline: none;
        transition: border-color 0.2s;
    }
    .pin-digit:focus {
        border-color: #6366f1;
        box-shadow: 0 0 12px rgba(99, 102, 241, 0.3);
    }

    .pin-error {
        color: #ef4444;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-confirm-pin {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        border: none;
        border-radius: 14px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-confirm-pin:disabled { opacity: 0.4; cursor: not-allowed; }
    .btn-confirm-pin:hover:not(:disabled) {
        box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
    }

    .pin-loading {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        color: #94a3b8;
        font-size: 14px;
    }

    /* ===== SUCCESS MODAL ===== */
    .success-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1060;
    }

    .success-modal {
        background: linear-gradient(145deg, #1e293b, #0f172a);
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 24px;
        padding: 50px 40px;
        width: 420px;
        max-width: 90vw;
        text-align: center;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5), 0 0 40px rgba(16, 185, 129, 0.1);
    }

    .success-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: #10b981;
        font-size: 40px;
        animation: successPulse 0.6s ease;
    }

    @keyframes successPulse {
        0% { transform: scale(0); opacity: 0; }
        60% { transform: scale(1.2); }
        100% { transform: scale(1); opacity: 1; }
    }

    .success-modal h3 { color: #f1f5f9; font-size: 22px; margin-bottom: 8px; }
    .success-modal p { color: #94a3b8; font-size: 14px; margin-bottom: 16px; }

    .success-trx {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #10b981;
        padding: 10px 20px;
        border-radius: 10px;
        font-family: monospace;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 24px;
        display: inline-block;
    }

    .btn-back-home {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 28px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        border-radius: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s;
    }
    .btn-back-home:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
        color: white;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .checkout-body {
            grid-template-columns: 1fr;
        }
        .summary-card { position: static; }
        .wallet-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endsection
