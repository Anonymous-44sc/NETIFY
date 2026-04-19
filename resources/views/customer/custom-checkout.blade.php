@extends('layouts.app')

@section('title', 'Custom Package Checkout')

@section('content')
<div class="custom-checkout-page">
    <!-- Header -->
    <div class="cco-header">
        <a href="{{ route('customer.packages.list') }}" class="cco-back-link">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h1 class="cco-title">
            <i class="bi bi-shield-lock-fill"></i> Pembayaran Aman
        </h1>
    </div>

    <div class="cco-body">
        <!-- LEFT: Package Summary -->
        <div class="cco-summary">
            <div class="cco-summary-card">
                <div class="cco-summary-badge">
                    <i class="bi bi-gear-fill"></i> Paket Custom
                </div>

                <h2 class="cco-summary-name">{{ $package->package_name }}</h2>

                <div class="cco-speed-display">
                    @php
                        $mbps = $packageRequest->speed_mbps;
                        if ($mbps >= 1_000_000) {
                            $val = $mbps / 1_000_000;
                            $speedVal = $val == floor($val) ? (int)$val : round($val, 2);
                            $speedUnit = 'Tbps';
                        } elseif ($mbps >= 1_000) {
                            $val = $mbps / 1_000;
                            $speedVal = $val == floor($val) ? (int)$val : round($val, 2);
                            $speedUnit = 'Gbps';
                        } else {
                            $speedVal = $mbps;
                            $speedUnit = 'Mbps';
                        }
                    @endphp
                    <span class="speed-num">{{ $speedVal }}</span>
                    <span class="speed-unit">{{ $speedUnit }}</span>
                </div>

                <div class="cco-type-badge cco-type-{{ $packageRequest->service_type }}">
                    {{ ucfirst($packageRequest->service_type) }} Plan
                </div>

                <div class="cco-divider"></div>

                <div class="cco-price-row">
                    <span class="cco-price-label">Harga Base</span>
                    <span class="cco-price-val">Rp {{ number_format($packageRequest->speed_mbps * 11000, 0, ',', '.') }}</span>
                </div>
                <div class="cco-price-row">
                    <span class="cco-price-label">Biaya Layanan ({{ ucfirst($packageRequest->service_type) }})</span>
                    <span class="cco-price-val">Rp {{ number_format($packageRequest->price - ($packageRequest->speed_mbps * 11000), 0, ',', '.') }}</span>
                </div>
                <div class="cco-price-row">
                    <span class="cco-price-label">PPN (11%)</span>
                    <span class="cco-price-val">Rp {{ number_format($packageRequest->price * 0.11, 0, ',', '.') }}</span>
                </div>

                <div class="cco-divider"></div>

                <!-- Promo Input Area -->
                <div class="promo-container" style="margin: 16px 0;">
                    <label class="promo-label" style="font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; display: block;">Punya Voucher Promo?</label>
                    <div class="promo-input-group" style="display: flex; gap: 8px;">
                        <input type="text" id="promoInput" class="promo-input" placeholder="Masukkan kode voucher" value="{{ $activePromoCode ?? request('promo_code') }}" {{ ($activePromoCode ?? request('promo_code')) ? 'readonly disabled' : '' }} style="flex: 1; background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255, 255, 255, 0.1); color: #fff; padding: 10px 14px; border-radius: 10px; font-size: 13px; text-transform: uppercase; transition: border-color 0.2s; {{ ($activePromoCode ?? request('promo_code')) ? 'background: rgba(255,255,255,0.05); color: #fff;' : '' }}">
                        <button type="button" class="btn-apply-promo" onclick="applyPromo()" style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); padding: 0 16px; border-radius: 10px; font-weight: 600; font-size: 12px; cursor: pointer; transition: all 0.2s; {{ ($activePromoCode ?? request('promo_code')) ? 'display: none;' : '' }}">Gunakan</button>
                    </div>
                    <div id="promoMessage" class="promo-message" style="font-size: 12px; margin-top: 8px; display: flex; align-items: center; gap: 4px;"></div>
                </div>

                <!-- Summary Totals -->
                <div class="summary-totals-box" style="margin-top: 12px; background: rgba(15, 23, 42, 0.4); padding: 12px; border-radius: 12px; border: 1px dashed rgba(255,255,255,0.08);">
                    <div class="cco-price-row" id="discountRow" style="display: none; margin-bottom: 8px;">
                        <span class="cco-price-label text-success" style="color: #10b981 !important;"><i class="bi bi-tag-fill"></i> Diskon (<span id="discountPercent">0</span>%)</span>
                        <span class="cco-price-val text-success" style="color: #10b981 !important;">- Rp <span id="discountAmount">0</span></span>
                    </div>

                    <div class="cco-total">
                        <span class="cco-total-label">Total Pembayaran</span>
                        <div class="text-end">
                            <span class="amount-original" id="originalTotalAmount" style="display: none; text-decoration: line-through; color: #64748b; font-size: 13px; font-weight: normal; margin-right: 6px;">Rp {{ number_format($packageRequest->price * 1.11, 0, ',', '.') }}</span>
                            <span class="cco-total-val" id="finalTotalAmount" data-base-price="{{ $packageRequest->price }}" data-tax-percent="0.11">Rp {{ number_format($packageRequest->price * 1.11, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Hidden inputs for submission -->
                <input type="hidden" id="appliedPromoCode" value="">
                <input type="hidden" id="appliedDiscountPercent" value="0">

                @if($package->features)
                <div class="cco-features">
                    <div class="cco-features-title">Termasuk dalam paket:</div>
                    @foreach($package->features as $feature)
                    <div class="cco-feature-item">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ $feature }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- RIGHT: Payment Methods -->
        <div class="cco-payment">
            <h3 class="cco-payment-title">Pilih Metode Pembayaran</h3>

            <!-- CREDIT/DEBIT CARD -->
            <div class="cco-payment-option" id="cardOption" onclick="selectPaymentType('card')">
                <div class="cco-option-left">
                    <div class="cco-card-brands">
                        <img src="https://img.icons8.com/color/32/visa.png" alt="Visa">
                        <img src="https://img.icons8.com/color/32/mastercard-logo.png" alt="Mastercard">
                    </div>
                </div>
                <div class="cco-option-right">
                    <span class="cco-option-label">Credit / Debit Card</span>
                    <i class="bi bi-chevron-right cco-option-arrow"></i>
                </div>
            </div>
            <div class="cco-payment-expand" id="cardExpand">
                @if($cards->count() > 0)
                    <div class="cco-saved-list">
                        @foreach($cards as $card)
                        <div class="cco-saved-item" onclick="selectMethod({{ $card->id }}, 'card', '{{ $card->provider }}')" data-method-id="{{ $card->id }}">
                            <div class="cco-method-icon card-icon"><i class="bi bi-credit-card-2-front-fill"></i></div>
                            <div class="cco-method-info">
                                <div class="cco-method-name">{{ $card->provider }}</div>
                                <div class="cco-method-detail">**** **** **** {{ substr($card->account_number, -4) }}</div>
                            </div>
                            <div class="cco-method-check"><i class="bi bi-check-circle-fill"></i></div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="cco-no-method">
                        <i class="bi bi-credit-card"></i>
                        <p>Belum ada kartu tersimpan</p>
                        <a href="{{ route('customer.payment-methods') }}">+ Tambah Kartu</a>
                    </div>
                @endif
            </div>

            <!-- E-WALLET -->
            <div class="cco-payment-option" id="walletOption" onclick="selectPaymentType('wallet')">
                <div class="cco-option-left">
                    <i class="bi bi-wallet2" style="font-size: 24px; color: #10b981;"></i>
                </div>
                <div class="cco-option-right">
                    <span class="cco-option-label">E-Wallet</span>
                    <i class="bi bi-chevron-down cco-option-arrow" id="walletArrow"></i>
                </div>
            </div>
            <div class="cco-payment-expand" id="walletExpand">
                <div class="cco-wallet-grid">
                    @foreach($supportedWallets as $sw)
                    <div class="cco-wallet-item {{ $sw['is_active'] ? 'active' : 'inactive' }}"
                         @if($sw['is_active'])
                             onclick="selectMethod({{ $sw['payment_method_id'] }}, 'wallet', '{{ $sw['name'] }}')" data-method-id="{{ $sw['payment_method_id'] }}"
                         @else
                             onclick="window.location='{{ route('customer.payment-methods') }}?add={{ strtolower($sw['name']) }}'"
                         @endif>
                        <div class="cco-wallet-icon" style="background: {{ $sw['color'] }}20; color: {{ $sw['color'] }};"><i class="bi {{ $sw['icon'] }}"></i></div>
                        <div class="cco-wallet-name">{{ $sw['name'] }}</div>
                        <div class="cco-wallet-status {{ $sw['is_active'] ? 'active-status' : 'inactive-status' }}">
                            <i class="bi {{ $sw['is_active'] ? 'bi-check-circle-fill' : 'bi-plus-circle' }}"></i>
                            {{ $sw['is_active'] ? 'Aktif' : 'Tambah' }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Pay Button -->
            <button class="cco-btn-pay" id="payButton" onclick="showPinModal()" disabled>
                <i class="bi bi-lock-fill"></i>
                <span>Bayar Sekarang</span>
                <span class="cco-pay-amount" id="payButtonAmount">Rp {{ number_format($packageRequest->price * 1.11, 0, ',', '.') }}</span>
            </button>
            <div class="cco-footer-note">
                <i class="bi bi-shield-check"></i> Transaksi dilindungi enkripsi end-to-end
            </div>
        </div>
    </div>
</div>

<!-- PIN Modal -->
<div class="cco-pin-overlay" id="pinModal">
    <div class="cco-pin-modal">
        <button class="cco-pin-close" onclick="closePinModal()"><i class="bi bi-x-lg"></i></button>
        <div class="cco-pin-header">
            <div class="cco-pin-lock-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h4>Verifikasi PIN</h4>
            <p id="pinMethodLabel">Masukkan PIN metode pembayaran Anda</p>
        </div>
        <div class="cco-pin-inputs" id="pinInputGroup">
            <input type="password" maxlength="1" class="cco-pin-digit" data-index="0" inputmode="numeric" autofocus>
            <input type="password" maxlength="1" class="cco-pin-digit" data-index="1" inputmode="numeric">
            <input type="password" maxlength="1" class="cco-pin-digit" data-index="2" inputmode="numeric">
            <input type="password" maxlength="1" class="cco-pin-digit" data-index="3" inputmode="numeric">
            <input type="password" maxlength="1" class="cco-pin-digit" data-index="4" inputmode="numeric">
            <input type="password" maxlength="1" class="cco-pin-digit" data-index="5" inputmode="numeric">
        </div>
        <div class="cco-pin-error" id="pinError" style="display:none;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span id="pinErrorMsg">PIN salah</span>
        </div>
        <button class="cco-confirm-btn" id="confirmPinBtn" onclick="submitPayment()" disabled>Konfirmasi Pembayaran</button>
        <div class="cco-pin-loading" id="pinLoading" style="display:none;">
            <div class="spinner-border text-primary"></div>
            <span>Memproses pembayaran...</span>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="cco-success-overlay" id="successModal" style="display:none;">
    <div class="cco-success-modal">
        <div class="cco-success-icon"><i class="bi bi-check-circle-fill"></i></div>
        <h3>Pembayaran Berhasil!</h3>
        <p>Paket custom Anda <strong>langsung aktif</strong> sekarang.</p>
        <div class="cco-trx-code" id="successTrxCode"></div>
        <a href="{{ route('customer.home') }}" class="cco-btn-home">
            <i class="bi bi-house"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<script>
    let selectedMethodId = null;
    let selectedMethodType = null;
    let selectedProvider = '';
    let currentDiscountPercent = 0;

    // Auto-apply promo on load if present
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
            msgDiv.style.color = '#ef4444';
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
                msgDiv.style.color = '#10b981';
                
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
                msgDiv.style.color = '#ef4444';
            }
        })
        .catch(err => {
            btn.innerHTML = 'Gunakan';
            btn.disabled = false;
            msgDiv.textContent = 'Terjadi kesalahan sistem.';
            msgDiv.style.color = '#ef4444';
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

    function selectPaymentType(type) {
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
            walletArrow.className = 'bi bi-chevron-down cco-option-arrow';
        } else {
            walletExpand.classList.toggle('open');
            cardExpand.classList.remove('open');
            walletOption.classList.toggle('selected');
            cardOption.classList.remove('selected');
            walletArrow.className = walletExpand.classList.contains('open') ? 'bi bi-chevron-up cco-option-arrow' : 'bi bi-chevron-down cco-option-arrow';
        }
    }

    function selectMethod(id, type, provider) {
        selectedMethodId = id;
        selectedMethodType = type;
        selectedProvider = provider;

        // E-wallet: redirect to the dedicated payment page with email input
        if (type === 'wallet') {
            window.location.href = '/customer/package/custom/{{ $packageRequest->id }}/ewallet/' + id;
            return;
        }

        document.querySelectorAll('.cco-saved-item, .cco-wallet-item.active').forEach(el => el.classList.remove('chosen'));
        const el = document.querySelector(`[data-method-id="${id}"]`);
        if (el) el.classList.add('chosen');

        document.getElementById('payButton').disabled = false;
    }

    function showPinModal() {
        if (!selectedMethodId) return;
        document.getElementById('pinModal').classList.add('open');
        document.getElementById('pinMethodLabel').textContent = 'Masukkan PIN untuk ' + selectedProvider;
        document.getElementById('pinError').style.display = 'none';
        document.querySelectorAll('.cco-pin-digit').forEach(i => i.value = '');
        setTimeout(() => document.querySelector('.cco-pin-digit[data-index="0"]').focus(), 200);
    }

    function closePinModal() {
        document.getElementById('pinModal').classList.remove('open');
    }

    document.querySelectorAll('.cco-pin-digit').forEach(input => {
        input.addEventListener('input', function() {
            const idx = parseInt(this.dataset.index);
            if (this.value.length === 1 && idx < 5) {
                document.querySelector(`.cco-pin-digit[data-index="${idx + 1}"]`).focus();
            }
            let pin = '';
            document.querySelectorAll('.cco-pin-digit').forEach(i => pin += i.value);
            document.getElementById('confirmPinBtn').disabled = pin.length !== 6;
        });
        input.addEventListener('keydown', function(e) {
            const idx = parseInt(this.dataset.index);
            if (e.key === 'Backspace' && this.value === '' && idx > 0) {
                document.querySelector(`.cco-pin-digit[data-index="${idx - 1}"]`).focus();
            }
        });
    });

    function submitPayment() {
        let pin = '';
        document.querySelectorAll('.cco-pin-digit').forEach(i => pin += i.value);
        if (pin.length !== 6) return;

        const btn = document.getElementById('confirmPinBtn');
        const loading = document.getElementById('pinLoading');
        const errorDiv = document.getElementById('pinError');

        btn.style.display = 'none';
        loading.style.display = 'flex';
        errorDiv.style.display = 'none';

        fetch('{{ route("customer.custom.pay.process") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                package_request_id: {{ $packageRequest->id }},
                payment_method_id: selectedMethodId,
                pin: pin,
                promo_code: document.getElementById('appliedPromoCode').value
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closePinModal();
                document.getElementById('successTrxCode').textContent = data.transaction_code;
                document.getElementById('successModal').style.display = 'flex';
            } else {
                document.getElementById('pinErrorMsg').textContent = data.message;
                errorDiv.style.display = 'flex';
                btn.style.display = 'block';
                loading.style.display = 'none';
                document.querySelectorAll('.cco-pin-digit').forEach(i => i.value = '');
                document.querySelector('.cco-pin-digit[data-index="0"]').focus();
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
    body { overflow: hidden !important; }
    main { padding-top: 0 !important; height: 100vh; overflow: hidden; }
    footer, .footer { display: none !important; }

    .custom-checkout-page {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px 24px;
        height: 100vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    /* Header */
    .cco-header { margin-bottom: 14px; }
    .cco-back-link { color: #94a3b8; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 6px; transition: color 0.2s; }
    .cco-back-link:hover { color: #e2e8f0; }
    .cco-title { font-size: 22px; font-weight: 700; color: white; display: flex; align-items: center; gap: 10px; margin: 0; }
    .cco-title i { color: #10b981; }

    /* Body */
    .cco-body { display: grid; grid-template-columns: 300px 1fr; gap: 20px; flex: 1; overflow: hidden; }

    /* Summary Card */
    .cco-summary-card {
        background: rgba(30, 41, 59, 0.8);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        padding: 18px;
        backdrop-filter: blur(10px);
        overflow-y: auto;
    }
    .cco-summary-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        color: white; padding: 4px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 600; margin-bottom: 12px;
    }
    .cco-summary-name { font-size: 16px; font-weight: 700; color: #f1f5f9; margin-bottom: 10px; }
    .cco-speed-display { display: flex; align-items: baseline; gap: 4px; margin-bottom: 10px; }
    .cco-speed-display .speed-num { font-size: 38px; font-weight: 800; background: linear-gradient(135deg, #fff, #94a3b8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; line-height: 1; }
    .cco-speed-display .speed-unit { font-size: 16px; color: #94a3b8; }

    .cco-type-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-bottom: 12px; }
    .cco-type-basic    { background: rgba(100,116,139,0.2); color: #94a3b8; }
    .cco-type-pro      { background: rgba(59,130,246,0.2); color: #60a5fa; }
    .cco-type-premium  { background: rgba(139,92,246,0.2); color: #a78bfa; }
    .cco-type-business { background: rgba(245,158,11,0.2); color: #fbbf24; }

    .cco-divider { height: 1px; background: rgba(255,255,255,0.08); margin: 10px 0; }
    .cco-price-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
    .cco-price-label { color: #94a3b8; font-size: 11px; }
    .cco-price-val { color: #e2e8f0; font-size: 11px; }
    .cco-total-row { display: flex; justify-content: space-between; align-items: center; }
    .cco-total-label { color: #94a3b8; font-size: 13px; }
    .cco-total-amount { font-size: 18px; font-weight: 700; color: #fff; }

    .cco-features { margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.06); }
    .cco-features-title { color: #64748b; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; }
    .cco-feature-item { display: flex; align-items: center; gap: 6px; color: #cbd5e1; font-size: 12px; margin-bottom: 4px; }
    .cco-feature-item i { color: #10b981; font-size: 12px; }

    /* Payment */
    .cco-payment { display: flex; flex-direction: column; overflow-y: auto; }
    .cco-payment-title { font-size: 15px; font-weight: 600; color: #f1f5f9; margin-bottom: 12px; }
    .cco-payment-option {
        display: flex; align-items: center; justify-content: space-between;
        background: rgba(30,41,59,0.6); border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px; padding: 12px 16px; cursor: pointer; transition: all 0.25s; margin-bottom: 4px;
    }
    .cco-payment-option:hover, .cco-payment-option.selected {
        border-color: rgba(99,102,241,0.4);
        background: rgba(30,41,59,0.95);
    }
    .cco-option-left { display: flex; align-items: center; gap: 10px; }
    .cco-option-right { display: flex; align-items: center; gap: 10px; }
    .cco-option-label { color: #e2e8f0; font-weight: 600; font-size: 15px; }
    .cco-option-arrow { color: #64748b; font-size: 13px; transition: transform 0.3s; }
    .cco-card-brands { display: flex; gap: 6px; }
    .cco-card-brands img { width: 28px; border-radius: 4px; }

    .cco-payment-expand { max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s; margin-bottom: 4px; }
    .cco-payment-expand.open { max-height: 400px; padding: 10px 0; }

    .cco-saved-list { display: flex; flex-direction: column; gap: 8px; }
    .cco-saved-item {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 16px;
        background: rgba(15,23,42,0.6); border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px; cursor: pointer; transition: all 0.2s;
    }
    .cco-saved-item:hover { border-color: rgba(99,102,241,0.3); }
    .cco-saved-item.chosen { border-color: rgba(99,102,241,0.6); background: rgba(99,102,241,0.1); }
    .cco-method-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; }
    .card-icon { background: rgba(59,130,246,0.15); color: #3b82f6; }
    .cco-method-info { flex: 1; }
    .cco-method-name { color: #e2e8f0; font-weight: 600; font-size: 13px; }
    .cco-method-detail { color: #64748b; font-size: 11px; }
    .cco-method-check { color: transparent; font-size: 16px; transition: color 0.2s; }
    .cco-saved-item.chosen .cco-method-check { color: #6366f1; }
    .cco-no-method { text-align: center; padding: 16px; color: #64748b; }
    .cco-no-method i { font-size: 28px; display: block; margin-bottom: 6px; }
    .cco-no-method a { color: #6366f1; text-decoration: none; }

    .cco-wallet-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
    .cco-wallet-item {
        display: flex; flex-direction: column; align-items: center; gap: 5px;
        padding: 10px; background: rgba(15,23,42,0.6);
        border: 1px solid rgba(255,255,255,0.06); border-radius: 12px; cursor: pointer; transition: all 0.25s;
    }
    .cco-wallet-item.active:hover { border-color: rgba(99,102,241,0.4); }
    .cco-wallet-item.active.chosen { border-color: rgba(99,102,241,0.6); background: rgba(99,102,241,0.1); }
    .cco-wallet-item.inactive { opacity: 0.5; }
    .cco-wallet-icon { width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; }
    .cco-wallet-name { color: #e2e8f0; font-weight: 600; font-size: 12px; }
    .cco-wallet-status { font-size: 10px; }
    .active-status { color: #10b981; }
    .inactive-status { color: #64748b; }

    .cco-btn-pay {
        display: flex; align-items: center; justify-content: center; gap: 10px;
        width: 100%; padding: 14px; border: none; border-radius: 14px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white; font-size: 15px; font-weight: 700; cursor: pointer;
        transition: all 0.3s; margin-top: 14px; text-transform: uppercase; letter-spacing: 0.5px;
        box-shadow: 0 4px 20px rgba(99,102,241,0.3);
    }
    .cco-btn-pay:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(99,102,241,0.5); }
    .cco-btn-pay:disabled { opacity: 0.4; cursor: not-allowed; }
    .cco-pay-amount { margin-left: auto; }
    .cco-footer-note { text-align: center; color: #475569; font-size: 11px; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 6px; }

    /* PIN Modal */
    .cco-pin-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,0.7); backdrop-filter: blur(8px);
        display: flex; align-items: center; justify-content: center; z-index: 1050;
        opacity: 0; pointer-events: none; transition: opacity 0.3s;
    }
    .cco-pin-overlay.open { opacity: 1; pointer-events: all; }
    .cco-pin-modal {
        background: linear-gradient(145deg, #1e293b, #0f172a);
        border: 1px solid rgba(99,102,241,0.3); border-radius: 24px;
        padding: 36px; width: 380px; max-width: 90vw; text-align: center;
        position: relative; box-shadow: 0 25px 60px rgba(0,0,0,0.5);
    }
    .cco-pin-close { position: absolute; top: 14px; right: 14px; background: none; border: none; color: #64748b; font-size: 16px; cursor: pointer; }
    .cco-pin-lock-icon { width: 56px; height: 56px; border-radius: 50%; background: rgba(99,102,241,0.15); display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #6366f1; font-size: 26px; }
    .cco-pin-header h4 { color: #f1f5f9; font-size: 18px; margin-bottom: 4px; }
    .cco-pin-header p { color: #64748b; font-size: 12px; margin-bottom: 20px; }
    .cco-pin-inputs { display: flex; justify-content: center; gap: 10px; margin-bottom: 16px; }
    .cco-pin-digit { width: 44px; height: 52px; text-align: center; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; color: white; font-size: 20px; outline: none; transition: border-color 0.2s; }
    .cco-pin-digit:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.2); }
    .cco-pin-error { display: flex; align-items: center; justify-content: center; gap: 8px; color: #ef4444; font-size: 13px; margin-bottom: 12px; }
    .cco-confirm-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border: none; border-radius: 12px; color: white; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
    .cco-confirm-btn:disabled { opacity: 0.4; cursor: not-allowed; }
    .cco-pin-loading { display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 12px; color: #94a3b8; font-size: 13px; }

    /* Success Modal */
    .cco-success-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); display: flex; align-items: center; justify-content: center; z-index: 1060; }
    .cco-success-modal { background: linear-gradient(145deg, #1e293b, #0f172a); border: 1px solid rgba(16,185,129,0.3); border-radius: 24px; padding: 40px; width: 380px; max-width: 90vw; text-align: center; box-shadow: 0 25px 60px rgba(0,0,0,0.5); }
    .cco-success-icon { font-size: 56px; color: #10b981; margin-bottom: 16px; }
    .cco-success-modal h3 { color: #f1f5f9; font-size: 22px; margin-bottom: 6px; }
    .cco-success-modal p { color: #94a3b8; font-size: 14px; margin-bottom: 12px; }
    .cco-trx-code { background: rgba(255,255,255,0.05); border-radius: 8px; padding: 8px 16px; font-family: monospace; color: #10b981; font-size: 14px; margin-bottom: 20px; }
    .cco-btn-home { display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 12px; text-decoration: none; font-weight: 600; }
</style>
@endsection
