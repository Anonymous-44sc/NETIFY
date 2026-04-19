@extends('layouts.app')

@section('title', 'Upgrade Paket - Netify')

@section('content')
<div class="customer-packages">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-wifi"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Upgrade Paket</h1>
            <p class="cust-page-header-sub">Pilih paket yang sesuai dengan kebutuhan internet Anda</p>
        </div>
    </div>

    <!-- ABSTRACT BACKGROUND LIGHTS -->
    <div class="cpwg-bg-lights">
        <div class="cpwg-orb cpwg-orb-1"></div>
        <div class="cpwg-orb cpwg-orb-2"></div>
        <div class="cpwg-orb cpwg-orb-3"></div>
    </div>

    <!-- PROMO CODE REDEMPTION SECTION -->
    <div class="promo-redeem-section" style="position:relative; z-index:2; margin: 0 20px 10px;">
        <div class="promo-redeem-box">
            <div class="promo-redeem-glow"></div>
            <div class="promo-redeem-inner">
                <div class="promo-redeem-left">
                    <div class="promo-redeem-icon">
                        <i class="bi bi-ticket-perforated-fill"></i>
                    </div>
                    <div class="promo-redeem-text">
                        <h3>Punya Kode Voucher?</h3>
                        <p>Masukkan kode promo untuk mendapatkan diskon spesial pada paket pilihanmu</p>
                    </div>
                </div>
                <div class="promo-redeem-right">
                    <div class="promo-input-group" id="promoInputGroup">
                        <input type="text" id="promoCodeInput" placeholder="Ketik kode voucher..." autocomplete="off" spellcheck="false">
                        <button type="button" id="promoApplyBtn" onclick="applyPromoCode()">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                    <div class="promo-result" id="promoResult" style="display:none;">
                        <div class="promo-result-content">
                            <i class="bi bi-check-circle-fill"></i>
                            <span id="promoResultText"></span>
                        </div>
                        <!-- Clear button removed: Code is now locked and quota is reserved -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PACKAGES GRID -->
    <div class="packages-grid-container">
        @foreach ($packages as $package)
            @php
                $isFeatured = $package->type === 'standard' || ($loop->count == 3 && $loop->iteration == 2);
                $mbps = $package->speed_mbps;
                if ($mbps >= 1_000_000) {
                    $sv = $mbps / 1_000_000;
                    $speedVal  = $sv == floor($sv) ? (int)$sv : round($sv, 2);
                    $speedUnit = 'Tbps';
                } elseif ($mbps >= 1_000) {
                    $sv = $mbps / 1_000;
                    $speedVal  = $sv == floor($sv) ? (int)$sv : round($sv, 2);
                    $speedUnit = 'Gbps';
                } else {
                    $speedVal  = $mbps;
                    $speedUnit = 'Mbps';
                }
            @endphp
            <div class="package-card-item {{ $isFeatured ? 'featured' : '' }}">
                <!-- Gradient overlay at bottom -->
                <div class="pkg-gradient-overlay"></div>

                <div class="package-content">
                    <!-- Name -->
                    <h3 class="package-name">{{ $package->package_name }}</h3>

                    <!-- Badge -->
                    @if ($isFeatured)
                        <div class="package-badge"><i class="bi bi-star-fill"></i> Populer</div>
                    @endif

                    <!-- Price -->
                    <div class="original-price-strike" style="display: none; color: #64748b; text-decoration: line-through; font-size: 13px; font-weight: 500; margin-bottom: 2px;">
                        Rp {{ number_format($package->price, 0, ',', '.') }}/bulan
                    </div>
                    <div class="package-price" data-original-price="{{ $package->price }}">
                        <span class="price-currency">Rp</span>
                        <span class="price-amount" style="transition: color 0.3s ease;">{{ number_format($package->price, 0, ',', '.') }}</span>
                        <span class="price-period">/bulan</span>
                        <span class="promo-badge-inline" style="display: none; background: rgba(16, 185, 129, 0.15); color: #34d399; padding: 2px 6px; border-radius: 6px; font-size: 11px; margin-left: 8px; font-weight: 800; border: 1px solid rgba(16, 185, 129, 0.3); vertical-align: top; margin-top: 5px;"></span>
                    </div>
                    <div class="price-subtitle">{{ $speedVal }} {{ $speedUnit }} · Tagihan Bulanan</div>

                    <!-- Features with dividers -->
                    @if ($package->features)
                        <div class="package-features">
                            @foreach (collect($package->features)->take(5) as $feature)
                                <div class="pkg-feature">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="package-action">
                    <a href="{{ route('customer.package.order', $package->id) }}" class="btn-pkg-select">
                        Pilih Paket
                    </a>
                </div>
            </div>
        @endforeach

        <!-- Custom Package Card -->
        <div class="package-card-item custom-package">
            <div class="custom-pkg-glow"></div>
            <div class="package-badge" style="background: linear-gradient(90deg, #8b5cf6, #ec4899);"><i class="bi bi-sliders"></i> Custom</div>
            
            <div class="package-content">
                <div class="package-name">Custom Package</div>
                
                <div class="custom-pkg-preview">
                    <div class="cpp-speed" id="cpCardSpeed">10 <span>Mbps</span></div>
                    <div class="cpp-type" id="cpCardType">Basic Plan</div>
                </div>

                <div class="package-price" style="margin-top: 10px;">
                    <span class="price-currency">Mulai</span>
                    <span class="price-amount" style="font-size: 22px;" id="cpCardPrice">Rp 160.000</span>
                </div>

                <div class="package-features">
                    <div class="pkg-feature"><i class="bi bi-check-circle-fill"></i> Hingga 10 Gbps kecepatan</div>
                    <div class="pkg-feature"><i class="bi bi-check-circle-fill"></i> Pilih tipe layanan</div>
                    <div class="pkg-feature"><i class="bi bi-check-circle-fill"></i> Langsung aktif setelah bayar</div>
                </div>
            </div>

            <div class="package-action">
                <button type="button" class="btn-glow primary" id="openCustomModal">
                    <i class="bi bi-sliders"></i> Buat Paket Custom
                </button>
            </div>
        </div>
    </div>

    <!-- WHY UPGRADE SECTION (Informational Content) -->
    <div class="cp-info-section">
        <h2 class="cp-info-title">Mengapa Harus Upgrade?</h2>
        <div class="cp-info-grid">
            <div class="cp-info-card">
                <div class="cp-info-icon"><i class="bi bi-rocket-takeoff"></i></div>
                <h3>Kecepatan Maksmal</h3>
                <p>Rasakan era baru internet tanpa hambatan. Download game besar, streaming 4K, hingga meeting online simultan tanpa buffer.</p>
            </div>
            <div class="cp-info-card">
                <div class="cp-info-icon"><i class="bi bi-shield-check"></i></div>
                <h3>Keamanan Anti-DDoS</h3>
                <p>Paket unggulan kami dilengkapi dengan proteksi lapis gantung yang aktif 24/7 menjaga data dari serangan tak diundang.</p>
            </div>
            <div class="cp-info-card">
                <div class="cp-info-icon"><i class="bi bi-headset"></i></div>
                <h3>Prioritas Teknisi</h3>
                <p>Tak perlu menunggu lama masuk antrean. Tiket kendala Anda akan otomatis ditempatkan di jalur cepat penyelesaian.</p>
            </div>
            <div class="cp-info-card">
                <div class="cp-info-icon"><i class="bi bi-infinity"></i></div>
                <h3>Tanpa Batasan FUP</h3>
                <p>Nikmati bandwidth internet sejati yang benar-benar unlimited tanpa pernah pusing memikirkan penurunan kecepatan di akhir bulan.</p>
            </div>
        </div>
    </div>

</div>

<!-- ===== BEAUTIFUL CUSTOM PACKAGE MODAL ===== -->
<div class="cpm-overlay" id="customPkgOverlay">
    <div class="cpm-modal">
        <!-- Close -->
        <button class="cpm-close" id="closeCpmModal"><i class="bi bi-x-lg"></i></button>

        <!-- Header -->
        <div class="cpm-header">
            <div class="cpm-header-orb cpm-orb1"></div>
            <div class="cpm-header-orb cpm-orb2"></div>
            <div class="cpm-header-badge"><span class="cpm-badge-dot"></span> Custom Builder</div>
            <h2 class="cpm-title">Rancang Paket Anda</h2>
            <p class="cpm-subtitle">Sesuaikan kecepatan dan tipe layanan sesuai kebutuhan Anda</p>
        </div>

        <form action="{{ route('customer.custom.checkout') }}" method="POST" id="customPkgForm">
            @csrf
            <input type="hidden" name="speed_mbps" id="speedHidden" value="10">
            <input type="hidden" name="service_type" id="typeHidden" value="basic">

            <div class="cpm-body">
                <!-- LEFT COL -->
                <div class="cpm-left">
                    <!-- Speed Slider -->
                    <div class="cpm-section">
                        <div class="cpm-section-label">
                            <i class="bi bi-speedometer2"></i> Kecepatan Internet
                            <span class="cpm-speed-live" id="cpmSpeedDisplay">10 Mbps</span>
                        </div>
                        <div class="cpm-slider-wrap">
                            <input type="range" id="speedSlider" class="cpm-slider" min="10" max="10000" step="10" value="10">
                            <div class="cpm-slider-track" id="sliderTrack"></div>
                        </div>
                        <div class="cpm-slider-labels">
                            <span>10 Mbps</span>
                            <span>2.5 Gbps</span>
                            <span>5 Gbps</span>
                            <span>10 Gbps</span>
                        </div>
                        <div class="cpm-manual-input">
                            <label>Atau ketik langsung (Mbps):</label>
                            <div class="cpm-input-row">
                                <input type="number" id="speedManual" class="cpm-text-input" min="10" max="5000000" value="10" placeholder="10">
                                <span class="cpm-input-unit">Mbps</span>
                            </div>
                        </div>
                    </div>

                    <!-- Service Type -->
                    <div class="cpm-section">
                        <div class="cpm-section-label"><i class="bi bi-layers"></i> Tipe Layanan</div>
                        <div class="cpm-type-grid">
                            <label class="cpm-type-card" data-type="basic">
                                <input type="radio" name="_service_type" value="basic" checked>
                                <div class="cpm-type-inner">
                                    <div class="cpm-type-icon" style="background:rgba(100,116,139,0.2);color:#94a3b8;"><i class="bi bi-wifi"></i></div>
                                    <div class="cpm-type-name">Basic</div>
                                    <div class="cpm-type-cost">+ Rp 50.000</div>
                                    <div class="cpm-type-features">Stabil · Dynamic IP</div>
                                </div>
                            </label>
                            <label class="cpm-type-card" data-type="pro">
                                <input type="radio" name="_service_type" value="pro">
                                <div class="cpm-type-inner">
                                    <div class="cpm-type-icon" style="background:rgba(59,130,246,0.2);color:#60a5fa;"><i class="bi bi-wifi-2"></i></div>
                                    <div class="cpm-type-name">Pro</div>
                                    <div class="cpm-type-cost">+ Rp 100.000</div>
                                    <div class="cpm-type-features">Static IP · Backup</div>
                                </div>
                            </label>
                            <label class="cpm-type-card" data-type="premium">
                                <input type="radio" name="_service_type" value="premium">
                                <div class="cpm-type-inner">
                                    <div class="cpm-type-icon" style="background:rgba(139,92,246,0.2);color:#a78bfa;"><i class="bi bi-shield-check"></i></div>
                                    <div class="cpm-type-name">Premium</div>
                                    <div class="cpm-type-cost">+ Rp 200.000</div>
                                    <div class="cpm-type-features">SLA 99.9% · VIP</div>
                                </div>
                            </label>
                            <label class="cpm-type-card" data-type="business">
                                <input type="radio" name="_service_type" value="business">
                                <div class="cpm-type-inner">
                                    <div class="cpm-type-icon" style="background:rgba(245,158,11,0.2);color:#fbbf24;"><i class="bi bi-building"></i></div>
                                    <div class="cpm-type-name">Business</div>
                                    <div class="cpm-type-cost">+ Rp 450.000</div>
                                    <div class="cpm-type-features">BGP · SLA 99.99%</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COL: Live Preview -->
                <div class="cpm-right">
                    <div class="cpm-preview-card">
                        <div class="cpm-preview-header">
                            <span class="cpm-preview-live"><span class="live-dot-sm"></span> LIVE</span>
                            <span>Preview Paket</span>
                        </div>

                        <div class="cpm-preview-speed" id="previewSpeed">10 <small>Mbps</small></div>
                        <div class="cpm-preview-type" id="previewType">Basic Plan</div>

                        <div class="cpm-preview-divider"></div>

                        <div class="cpm-preview-row">
                            <span>Harga Base</span>
                            <span id="prevBase">Rp 110.000</span>
                        </div>
                        <div class="cpm-preview-row">
                            <span>Biaya Layanan</span>
                            <span id="prevService">Rp 50.000</span>
                        </div>
                        <div class="cpm-preview-row">
                            <span>PPN (11%)</span>
                            <span id="prevPPN">Rp 17.600</span>
                        </div>
                        <div class="cpm-preview-divider"></div>
                        <div class="cpm-preview-total-row">
                            <span>Total / Bulan</span>
                            <span class="cpm-preview-total" id="prevTotal">Rp 177.600</span>
                        </div>

                        <div class="cpm-preview-features" id="previewFeatures">
                            <div class="cpm-pf-item"><i class="bi bi-check-circle-fill"></i> Koneksi Stabil</div>
                            <div class="cpm-pf-item"><i class="bi bi-check-circle-fill"></i> Support 24/7</div>
                            <div class="cpm-pf-item"><i class="bi bi-check-circle-fill"></i> IP Dinamis</div>
                        </div>
                    </div>

                    <button type="submit" class="cpm-btn-process" id="cpmSubmitBtn">
                        <i class="bi bi-arrow-right-circle-fill"></i>
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // ===== CONSTANTS =====
    const RATE = 11000;
    const SERVICE = { basic: 50000, pro: 100000, premium: 200000, business: 450000 };
    const SERVICE_NAMES = { basic: 'Basic Plan', pro: 'Pro Plan', premium: 'Premium Plan', business: 'Business Plan' };
    const SERVICE_FEATURES = {
        basic:    ['Koneksi Stabil', 'Support 24/7', 'IP Dinamis'],
        pro:      ['Koneksi Stabil', 'Support Prioritas', 'IP Statis', 'Backup Link'],
        premium:  ['Koneksi Dedicated', 'Support VIP 24/7', 'IP Statis', 'SLA 99.9%'],
        business: ['Dedicated Line', 'Account Manager', 'IP Blok /29', 'SLA 99.99%', 'BGP Routing']
    };

    // ===== SMART SPEED FORMATTER =====
    function formatSpeed(mbps) {
        if (mbps >= 1_000_000) {
            const v = mbps / 1_000_000;
            return { val: v === Math.floor(v) ? v : v.toFixed(2), unit: 'Tbps' };
        }
        if (mbps >= 1_000) {
            const v = mbps / 1_000;
            return { val: v === Math.floor(v) ? v : parseFloat(v.toFixed(2)), unit: 'Gbps' };
        }
        return { val: mbps, unit: 'Mbps' };
    }

    function formatRp(n) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
    }

    let currentMbps = 10;
    let currentType = 'basic';

    function updateAll() {
        const sp = formatSpeed(currentMbps);
        const base = currentMbps * RATE;
        const svc  = SERVICE[currentType];
        const subtotal = base + svc;
        const ppn  = subtotal * 0.11;
        const total = subtotal + ppn;

        // Update hidden fields
        document.getElementById('speedHidden').value = currentMbps;
        document.getElementById('typeHidden').value  = currentType;

        // Update preview
        document.getElementById('previewSpeed').innerHTML = sp.val + ' <small>' + sp.unit + '</small>';
        document.getElementById('previewType').textContent = SERVICE_NAMES[currentType];
        document.getElementById('prevBase').textContent    = formatRp(base);
        document.getElementById('prevService').textContent = formatRp(svc);
        document.getElementById('prevPPN').textContent     = formatRp(ppn);
        document.getElementById('prevTotal').textContent   = formatRp(total);

        // Update features
        const feats = SERVICE_FEATURES[currentType];
        document.getElementById('previewFeatures').innerHTML = feats
            .map(f => `<div class="cpm-pf-item"><i class="bi bi-check-circle-fill"></i> ${f}</div>`)
            .join('');

        // Update card (mini preview)
        document.getElementById('cpCardSpeed').innerHTML = sp.val + ' <span>' + sp.unit + '</span>';
        document.getElementById('cpCardType').textContent = SERVICE_NAMES[currentType];
        document.getElementById('cpCardPrice').textContent = formatRp(total);

        // Update slider track fill
        const slider = document.getElementById('speedSlider');
        const pct = ((Math.min(currentMbps, 10000) - 10) / (10000 - 10)) * 100;
        slider.style.setProperty('--pct', pct + '%');
        document.getElementById('cpmSpeedDisplay').textContent = sp.val + ' ' + sp.unit;
    }

    // Slider
    const slider = document.getElementById('speedSlider');
    slider.addEventListener('input', function() {
        currentMbps = parseInt(this.value);
        document.getElementById('speedManual').value = currentMbps;
        updateAll();
    });

    // Manual input
    document.getElementById('speedManual').addEventListener('input', function() {
        let v = parseInt(this.value) || 10;
        v = Math.max(10, v);
        currentMbps = v;
        // Sync slider (clamp to 10000 for display)
        slider.value = Math.min(v, 10000);
        updateAll();
    });

    // Service type radio
    document.querySelectorAll('.cpm-type-card').forEach(card => {
        card.addEventListener('click', function() {
            currentType = this.dataset.type;
            document.querySelectorAll('.cpm-type-card').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            document.getElementById('typeHidden').value = currentType;
            updateAll();
        });
    });

    // Modal open/close
    document.getElementById('openCustomModal').addEventListener('click', () => {
        document.getElementById('customPkgOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    });
    document.getElementById('closeCpmModal').addEventListener('click', closeModal);
    document.getElementById('customPkgOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
    function closeModal() {
        document.getElementById('customPkgOverlay').classList.remove('open');
        document.body.style.overflow = '';
    }

    // Select first type card on load
    document.querySelector('.cpm-type-card[data-type="basic"]').classList.add('selected');
    updateAll();

    // ===== PROMO CODE REDEMPTION =====
    @php
        $sessPromoCode = session('active_promo_code');
        $sessDiscount = session('active_promo_discount', 0);
        
        if (!$sessPromoCode && auth()->check()) {
            $pendingPromo = \App\Models\Transaction::where('user_id', auth()->id())
                ->where('status', 'pending')
                ->whereNotNull('promo_code')
                ->first();
            if ($pendingPromo) {
                $article = \App\Models\Article::where('promo_code', $pendingPromo->promo_code)->first();
                if ($article && $article->isAccessible()) {
                    $sessPromoCode = $pendingPromo->promo_code;
                    $sessDiscount = $pendingPromo->promo_discount;
                    session(['active_promo_code' => $sessPromoCode, 'active_promo_discount' => $sessDiscount]);
                } else {
                    $pendingPromo->delete();
                }
            }
        }
    @endphp

    let activePromoCode = "{{ $sessPromoCode }}";
    let activeDiscount = parseInt("{{ $sessDiscount }}") || 0;

    document.addEventListener('DOMContentLoaded', () => {
        if (activePromoCode) {
            document.getElementById('promoInputGroup').style.display = 'none';
            const result = document.getElementById('promoResult');
            result.style.display = 'flex';
            result.classList.add('success');
            document.getElementById('promoResultText').textContent =
                `Kode ${activePromoCode} aktif! Diskon ${activeDiscount}% akan diterapkan saat checkout.`;
            
            setTimeout(() => updatePackagePrices(), 50);
        }
    });

    function formatRupiah(amount) {
        return Math.floor(amount).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function updatePackagePrices() {
        document.querySelectorAll('.package-card-item:not(.custom-package)').forEach(card => {
            const priceContainer = card.querySelector('.package-price');
            const linkBtn = card.querySelector('.btn-pkg-select');
            
            if(!priceContainer || !linkBtn) return;

            const originalPrice = parseFloat(priceContainer.getAttribute('data-original-price'));
            if(isNaN(originalPrice)) return;
            
            // Revert back to base url without promo query param
            let baseUrl = linkBtn.getAttribute('href').split('?')[0];

            const strikeEl = card.querySelector('.original-price-strike');
            const amountEl = priceContainer.querySelector('.price-amount');
            const badgeEl = priceContainer.querySelector('.promo-badge-inline');

            if (activeDiscount > 0) {
                // Apply discount dynamically mapping the actual JS math to server side logic: (Price - (Price * percent/100))
                const newPrice = originalPrice - (originalPrice * (activeDiscount / 100));
                
                strikeEl.style.display = 'block';
                badgeEl.style.display = 'inline-block';
                badgeEl.textContent = `-${activeDiscount}%`;
                
                amountEl.textContent = formatRupiah(newPrice);
                amountEl.style.color = '#34d399'; // Highlight new price in success green
                
                // Append promo_code to checkout URL
                linkBtn.setAttribute('href', baseUrl + '?promo_code=' + encodeURIComponent(activePromoCode));
            } else {
                // Remove discount, restore defaults
                strikeEl.style.display = 'none';
                badgeEl.style.display = 'none';
                amountEl.textContent = formatRupiah(originalPrice);
                amountEl.style.color = ''; // Inherit default CSS color
                
                linkBtn.setAttribute('href', baseUrl);
            }
        });
    }

    function applyPromoCode() {
        const input = document.getElementById('promoCodeInput');
        const code = input.value.trim().toUpperCase();
        const btn = document.getElementById('promoApplyBtn');
        const inputGroup = document.getElementById('promoInputGroup');

        if (!code) {
            inputGroup.classList.add('shake');
            setTimeout(() => inputGroup.classList.remove('shake'), 500);
            return;
        }

        btn.innerHTML = '<span class="promo-spinner"></span>';
        btn.disabled = true;

        fetch('{{ route("customer.promo.apply") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ promo_code: code })
        })
        .then(r => r.json())
        .then(data => {
            btn.innerHTML = '<i class="bi bi-arrow-right"></i>';
            btn.disabled = false;

            if (data.success) {
                activePromoCode = data.promo_code;
                activeDiscount = data.discount_percent;

                document.getElementById('promoInputGroup').style.display = 'none';
                const result = document.getElementById('promoResult');
                result.style.display = 'flex';
                result.classList.add('success');
                document.getElementById('promoResultText').textContent =
                    `Kode ${data.promo_code} aktif! Diskon ${data.discount_percent}% akan diterapkan saat checkout.`;

                updatePackagePrices(); // Dynamically update all prices on the cards

                if (typeof showToast === 'function') {
                    showToast('success', 'Voucher Aktif!', `Diskon ${data.discount_percent}% berhasil diterapkan.`);
                }
            } else {
                inputGroup.classList.add('error');
                setTimeout(() => inputGroup.classList.remove('error'), 2000);
                if (typeof showToast === 'function') {
                    showToast('error', 'Gagal', data.message);
                }
            }
        })
        .catch(() => {
            btn.innerHTML = '<i class="bi bi-arrow-right"></i>';
            btn.disabled = false;
            if (typeof showToast === 'function') {
                showToast('error', 'Error', 'Terjadi kesalahan jaringan.');
            }
        });
    }

    // Enter key to apply
    document.getElementById('promoCodeInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') applyPromoCode();
    });
</script>

<style>
    .customer-packages {
        width: 100%;
        padding: 0 0 20px 50px;
        position: relative;
    }

    /* Abstract Background Lights */
    .cpwg-bg-lights {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        overflow: hidden; pointer-events: none; z-index: 0;
    }
    .cpwg-orb {
        position: absolute; border-radius: 50%;
        filter: blur(120px); opacity: 0.6;
    }
    .cpwg-orb-1 {
        width: 400px; height: 400px;
        background: rgba(249, 115, 22, 0.15); /* Orange */
        top: -100px; left: -100px;
        animation: orbFloat 15s ease-in-out infinite alternate;
    }
    .cpwg-orb-2 {
        width: 500px; height: 500px;
        background: rgba(139, 92, 246, 0.12); /* Purple */
        bottom: -150px; right: 10%;
        animation: orbFloat 18s ease-in-out infinite alternate-reverse;
    }
    .cpwg-orb-3 {
        width: 300px; height: 300px;
        background: rgba(14, 165, 233, 0.12); /* Blue */
        top: 40%; left: 30%;
        animation: orbFloat 22s ease-in-out infinite alternate;
    }

    @keyframes orbFloat {
        0% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(30px, -50px) scale(1.1); }
        100% { transform: translate(-20px, 40px) scale(0.9); }
    }

    .packages-grid-container {
        position: relative; z-index: 1; /* Stay above lights */
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch; /* smooth scroll on iOS */
        scroll-behavior: smooth;
        gap: 30px;
        padding: 40px 20px 80px 20px; /* Extra bottom padding for hover transforms */
        
        /* Smooth fade effect at edges */
        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 60px, black calc(100% - 60px), transparent 100%);
        mask-image: linear-gradient(to right, transparent 0%, black 60px, black calc(100% - 60px), transparent 100%);
    }

    /* Hide scrollbar for Chrome, Safari and Opera */
    .packages-grid-container::-webkit-scrollbar {
        display: none;
    }

    /* Hide scrollbar for IE, Edge and Firefox */
    .packages-grid-container {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }

    .package-card-item {
        background: rgba(20, 20, 35, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 24px;
        padding: 32px 28px 28px;
        position: relative;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.4s ease, border-color 0.4s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        width: calc((100vw - 250px - 40px - 90px) / 4);
        min-width: 260px;
        flex-shrink: 0;
        animation: cardEntrance 0.6s ease-out backwards;
        z-index: 1;
    }
    .package-card-item:nth-child(1) { animation-delay: 0.1s; }
    .package-card-item:nth-child(2) { animation-delay: 0.2s; }
    .package-card-item:nth-child(3) { animation-delay: 0.3s; }
    .package-card-item:nth-child(4) { animation-delay: 0.4s; }
    .package-card-item:nth-child(5) { animation-delay: 0.5s; }

    @keyframes cardEntrance {
        from { opacity: 0; transform: translateY(30px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Purple/blue gradient overlay at bottom of card */
    .pkg-gradient-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 65%;
        background: linear-gradient(to top, rgba(88, 40, 220, 0.35), rgba(70, 60, 220, 0.15), transparent);
        pointer-events: none;
        z-index: 0;
        transition: height 0.4s ease, opacity 0.4s ease;
    }
    .package-card-item:hover .pkg-gradient-overlay {
        height: 80%;
        opacity: 0.9;
    }

    /* Shimmer sweep on hover */
    .package-card-item::after {
        content: '';
        position: absolute;
        top: -50%; left: -60%;
        width: 40%;
        height: 200%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
        transform: rotate(25deg);
        transition: left 0.7s ease;
        pointer-events: none;
        z-index: 3;
    }
    .package-card-item:hover::after { left: 130%; }

    .package-card-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(88, 40, 220, 0.25), 0 0 40px rgba(88, 40, 220, 0.1);
        border-color: rgba(139, 92, 246, 0.3);
    }

    .package-card-item.featured {
        border: 1px solid rgba(139, 92, 246, 0.4);
        animation: cardEntrance 0.6s ease-out backwards, featuredGlow 3s ease-in-out infinite;
    }
    .package-card-item.featured .pkg-gradient-overlay {
        height: 75%;
        background: linear-gradient(to top, rgba(88, 40, 220, 0.5), rgba(70, 60, 220, 0.2), transparent);
    }
    @keyframes featuredGlow {
        0%, 100% { box-shadow: 0 0 20px rgba(139,92,246,0.12), 0 8px 30px rgba(0,0,0,0.3); }
        50% { box-shadow: 0 0 40px rgba(139,92,246,0.22), 0 12px 40px rgba(0,0,0,0.4); }
    }

    .package-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .package-name {
        font-size: 28px;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 12px;
        letter-spacing: -0.5px;
    }

    .package-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 16px;
        backdrop-filter: blur(10px);
    }
    .package-badge i { font-size: 10px; color: #fbbf24; }

    .package-price {
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 2px;
        margin-bottom: 4px;
        border: none;
        padding: 0;
    }
    .price-currency {
        font-size: 20px;
        font-weight: 700;
        color: #e2e8f0;
        margin-right: 2px;
    }
    .price-amount {
        font-size: 38px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1;
    }
    .price-period {
        font-size: 15px;
        color: rgba(255,255,255,0.5);
        margin-left: 3px;
        font-weight: 400;
    }
    .price-subtitle {
        font-size: 13px;
        color: rgba(255,255,255,0.4);
        margin-bottom: 24px;
        font-style: italic;
    }

    .package-features {
        display: flex;
        flex-direction: column;
        gap: 0;
        margin-bottom: 24px;
        text-align: left;
    }
    .pkg-feature {
        display: flex;
        align-items: center;
        gap: 12px;
        color: rgba(255,255,255,0.85);
        font-size: 14px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,0.07);
        transition: transform 0.3s ease, color 0.3s;
    }
    .pkg-feature:last-child { border-bottom: none; }
    .package-card-item:hover .pkg-feature { transform: translateX(3px); }
    .pkg-feature i {
        color: rgba(255,255,255,0.4);
        font-size: 16px;
        flex-shrink: 0;
    }

    .package-action {
        position: relative;
        z-index: 2;
    }

    /* Dark rounded CTA button (matching reference) */
    .btn-pkg-select {
        display: block;
        width: 100%;
        padding: 15px 24px;
        background: rgba(10, 10, 20, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        letter-spacing: 0.3px;
    }
    .btn-pkg-select:hover {
        background: rgba(88, 40, 220, 0.4);
        border-color: rgba(139, 92, 246, 0.5);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(88, 40, 220, 0.3);
        color: #fff;
    }
    .btn-pkg-select::after {
        content: '';
        position: absolute;
        top: 0; left: -100%; width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
        transition: left 0.5s ease;
    }
    .btn-pkg-select:hover::after { left: 100%; }

    /* Keep btn-glow for custom package card */
    .btn-glow {
        display: flex; align-items: center; justify-content: center; gap: 10px;
        padding: 16px 28px; border-radius: 14px; font-weight: 600;
        text-decoration: none; transition: all 0.3s ease; width: 100%;
        text-transform: uppercase; letter-spacing: 0.5px; font-size: 14px;
        position: relative; overflow: hidden; border: none; cursor: pointer;
    }
    .btn-glow.primary { background: linear-gradient(135deg,#6366f1,#a855f7); color: white; box-shadow: 0 4px 20px rgba(99,102,241,0.4); }
    .btn-glow.primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(99,102,241,0.6); }
    .btn-glow.secondary { background: rgba(255,255,255,0.05); color: white; border: 1px solid rgba(255,255,255,0.15); }
    .btn-glow.secondary:hover { background: rgba(99,102,241,0.1); border-color: rgba(99,102,241,0.4); color: #c7d2fe; }

    /* --- WHY UPGRADE SECTION --- */
    .cp-info-section {
        margin-top: 20px;
        padding: 40px;
        background: rgba(15, 23, 42, 0.4);
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        position: relative;
        z-index: 1; /* Stay above lights */
    }
    
    .cp-info-title {
        font-size: 24px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 40px;
        background: linear-gradient(135deg, #fff, #9ca3af);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .cp-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 30px;
    }

    .cp-info-card {
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 24px;
        border-radius: 16px;
        transition: transform 0.3s ease, background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .cp-info-card:hover {
        transform: translateY(-8px);
        background: rgba(30, 41, 59, 0.8);
        border-color: rgba(79, 156, 255, 0.4);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3), 0 0 20px rgba(79, 156, 255, 0.15);
    }

    .cp-info-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(79, 156, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: #4f9cff;
        margin-bottom: 20px;
        transition: transform 0.3s ease, color 0.3s ease;
    }

    .cp-info-card:hover .cp-info-icon {
        transform: scale(1.1);
        color: #60a5fa;
        background: rgba(79, 156, 255, 0.15);
        box-shadow: inset 0 0 10px rgba(79, 156, 255, 0.3);
    }

    .cp-info-card h3 {
        font-size: 18px;
        font-weight: 600;
        color: #f1f5f9;
        margin-bottom: 12px;
        transition: color 0.3s;
    }

    .cp-info-card:hover h3 {
        color: #fff;
    }

    .cp-info-card p {
        font-size: 14px;
        color: #94a3b8;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 768px) {
        .cp-info-section {
            padding: 24px 16px;
        }
        .cp-info-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Custom Card */
    .package-card-item.custom-package { border: 2px dashed rgba(139,92,246,0.3); background: rgba(139,92,246,0.05); }
    .custom-pkg-glow { position: absolute; width: 200px; height: 200px; background: rgba(139,92,246,0.07); border-radius: 50%; top: -60px; right: -60px; pointer-events: none; }
    .custom-pkg-preview { margin: 12px 0 8px; }
    .cpp-speed { font-size: 36px; font-weight: 800; background: linear-gradient(135deg,#8b5cf6,#ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; line-height: 1; }
    .cpp-speed span { font-size: 16px; }
    .cpp-type { font-size: 12px; color: #94a3b8; margin-top: 2px; }

    /* ===== MODAL OVERLAY ===== */
    .cpm-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,0.75); backdrop-filter: blur(10px);
        z-index: 1050; display: flex; align-items: center; justify-content: center;
        opacity: 0; pointer-events: none; transition: opacity 0.3s;
    }
    .cpm-overlay.open { opacity: 1; pointer-events: all; }

    .cpm-modal {
        background: linear-gradient(145deg, #0f172a, #1e293b);
        border: 1px solid rgba(139,92,246,0.25); border-radius: 28px;
        width: 860px; max-width: 95vw; max-height: 90vh;
        overflow-y: auto; position: relative;
        box-shadow: 0 30px 80px rgba(0,0,0,0.6), 0 0 60px rgba(139,92,246,0.1);
    }
    .cpm-close {
        position: absolute; top: 16px; right: 16px; width: 34px; height: 34px;
        background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);
        border-radius: 50%; color: #94a3b8; font-size: 14px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s; z-index: 10;
    }
    .cpm-close:hover { background: rgba(255,255,255,0.12); color: white; }

    /* Modal Header */
    .cpm-header {
        position: relative; padding: 32px 36px 24px;
        border-bottom: 1px solid rgba(255,255,255,0.06); overflow: hidden;
    }
    .cpm-header-orb { position: absolute; border-radius: 50%; filter: blur(50px); pointer-events: none; }
    .cpm-orb1 { width: 200px; height: 200px; background: rgba(139,92,246,0.2); top: -60px; left: -40px; }
    .cpm-orb2 { width: 160px; height: 160px; background: rgba(236,72,153,0.15); bottom: -40px; right: 100px; }
    .cpm-header-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.3);
        padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
        color: #a78bfa; margin-bottom: 10px; letter-spacing: 1px; position: relative; z-index: 2;
    }
    .cpm-badge-dot { width: 6px; height: 6px; background: #a78bfa; border-radius: 50%; animation: livePulse 1.5s infinite; }
    .cpm-title { font-size: 26px; font-weight: 800; color: white; margin: 0 0 6px; position: relative; z-index: 2; }
    .cpm-subtitle { color: #64748b; font-size: 14px; margin: 0; position: relative; z-index: 2; }

    /* Body */
    .cpm-body { display: grid; grid-template-columns: 1fr 280px; gap: 24px; padding: 24px 36px 32px; }

    /* Section */
    .cpm-section { margin-bottom: 24px; }
    .cpm-section-label {
        display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600;
        color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 14px;
    }
    .cpm-section-label i { color: #8b5cf6; }
    .cpm-speed-live {
        margin-left: auto; font-size: 15px; font-weight: 800; 
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-transform: none; letter-spacing: 0;
    }

    /* Slider */
    .cpm-slider-wrap { position: relative; margin-bottom: 8px; }
    .cpm-slider {
        -webkit-appearance: none; width: 100%; height: 6px;
        background: linear-gradient(to right, #8b5cf6 var(--pct, 0%), rgba(255,255,255,0.1) var(--pct, 0%));
        border-radius: 3px; outline: none; cursor: pointer;
    }
    .cpm-slider::-webkit-slider-thumb {
        -webkit-appearance: none; width: 20px; height: 20px; border-radius: 50%;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        box-shadow: 0 0 0 3px rgba(139,92,246,0.3), 0 2px 8px rgba(0,0,0,0.4);
        cursor: pointer; transition: box-shadow 0.2s;
    }
    .cpm-slider::-webkit-slider-thumb:hover { box-shadow: 0 0 0 6px rgba(139,92,246,0.25), 0 2px 8px rgba(0,0,0,0.4); }
    .cpm-slider-labels { display: flex; justify-content: space-between; margin-bottom: 14px; }
    .cpm-slider-labels span { font-size: 10px; color: #475569; }

    .cpm-manual-input label { font-size: 11px; color: #64748b; display: block; margin-bottom: 6px; }
    .cpm-input-row { display: flex; align-items: center; gap: 8px; }
    .cpm-text-input {
        background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
        border-radius: 10px; color: white; padding: 8px 12px; font-size: 14px; width: 120px;
        outline: none; transition: border-color 0.2s;
    }
    .cpm-text-input:focus { border-color: #8b5cf6; }
    .cpm-input-unit { color: #64748b; font-size: 13px; }

    /* Service Type Cards */
    .cpm-type-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .cpm-type-card { cursor: pointer; }
    .cpm-type-card input { display: none; }
    .cpm-type-inner {
        padding: 14px; background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.08); border-radius: 14px;
        text-align: center; transition: all 0.25s;
    }
    .cpm-type-card.selected .cpm-type-inner, .cpm-type-card:hover .cpm-type-inner {
        border-color: rgba(139,92,246,0.5); background: rgba(139,92,246,0.1);
        box-shadow: 0 0 20px rgba(139,92,246,0.15);
    }
    .cpm-type-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin: 0 auto 8px; font-size: 17px; }
    .cpm-type-name { font-weight: 700; color: #f1f5f9; font-size: 14px; margin-bottom: 3px; }
    .cpm-type-cost { font-size: 11px; color: #8b5cf6; font-weight: 600; margin-bottom: 4px; }
    .cpm-type-features { font-size: 10px; color: #475569; }

    /* Right Preview */
    .cpm-preview-card {
        background: rgba(15,23,42,0.8); border: 1px solid rgba(139,92,246,0.2);
        border-radius: 20px; padding: 20px; margin-bottom: 16px;
    }
    .cpm-preview-header { display: flex; align-items: center; justify-content: space-between; font-size: 11px; color: #64748b; margin-bottom: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    .cpm-preview-live { display: flex; align-items: center; gap: 5px; color: #10b981; }
    .live-dot-sm { width: 6px; height: 6px; background: #10b981; border-radius: 50%; animation: livePulse 1.5s infinite; }
    .cpm-preview-speed { font-size: 34px; font-weight: 800; color: white; line-height: 1; margin-bottom: 6px; }
    .cpm-preview-speed small { font-size: 16px; color: #94a3b8; }
    .cpm-preview-type { font-size: 12px; color: #8b5cf6; font-weight: 600; margin-bottom: 14px; }
    .cpm-preview-divider { height: 1px; background: rgba(255,255,255,0.07); margin: 10px 0; }
    .cpm-preview-row { display: flex; justify-content: space-between; font-size: 11px; color: #64748b; margin-bottom: 5px; }
    .cpm-preview-total-row { display: flex; justify-content: space-between; align-items: baseline; margin-top: 4px; }
    .cpm-preview-total-row span:first-child { font-size: 11px; color: #94a3b8; }
    .cpm-preview-total { font-size: 18px; font-weight: 800; color: #fff; }
    .cpm-preview-features { margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.06); display: flex; flex-direction: column; gap: 5px; }
    .cpm-pf-item { display: flex; align-items: center; gap: 7px; font-size: 11px; color: #cbd5e1; }
    .cpm-pf-item i { color: #10b981; font-size: 11px; }

    .cpm-btn-process {
        width: 100%; padding: 14px; border: none; border-radius: 14px;
        background: linear-gradient(135deg, #8b5cf6, #ec4899);
        color: white; font-size: 14px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 10px;
        transition: all 0.3s; box-shadow: 0 4px 20px rgba(139,92,246,0.4);
        letter-spacing: 0.3px;
    }
    .cpm-btn-process:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(139,92,246,0.6); }

    @keyframes livePulse {
        0%, 100% { opacity: 1; }
        50%       { opacity: 0.4; }
    }

    /* ===== PROMO REDEMPTION STYLES ===== */
    .promo-redeem-box {
        position: relative;
        background: linear-gradient(145deg, rgba(30,41,59,0.8), rgba(15,23,42,0.9));
        border: 1px solid rgba(245,158,11,0.25);
        border-radius: 20px;
        padding: 2px;
        overflow: hidden;
    }
    .promo-redeem-box::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 20px;
        padding: 2px;
        background: linear-gradient(135deg, #f59e0b, #ec4899, #8b5cf6, #f59e0b);
        background-size: 300% 300%;
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        animation: gradientBorder 4s ease infinite;
        pointer-events: none;
    }
    @keyframes gradientBorder {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .promo-redeem-glow {
        position: absolute;
        width: 300px; height: 300px;
        background: rgba(245,158,11,0.06);
        border-radius: 50%;
        top: -120px; right: -80px;
        filter: blur(60px);
        pointer-events: none;
    }
    .promo-redeem-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 24px 28px;
        position: relative;
        z-index: 2;
        flex-wrap: wrap;
    }
    .promo-redeem-left {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
        min-width: 240px;
    }
    .promo-redeem-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(236,72,153,0.15));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #fbbf24;
        flex-shrink: 0;
        animation: iconFloat 3s ease-in-out infinite;
    }
    @keyframes iconFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-4px); }
    }
    .promo-redeem-text h3 {
        color: #f1f5f9;
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 4px;
    }
    .promo-redeem-text p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
        line-height: 1.4;
    }
    .promo-redeem-right {
        flex-shrink: 0;
        min-width: 300px;
    }
    .promo-input-group {
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.3s;
    }
    .promo-input-group:focus-within {
        border-color: rgba(245,158,11,0.5);
        box-shadow: 0 0 20px rgba(245,158,11,0.1);
    }
    .promo-input-group.error {
        border-color: rgba(239,68,68,0.6);
        box-shadow: 0 0 20px rgba(239,68,68,0.15);
    }
    .promo-input-group input {
        flex: 1;
        background: transparent;
        border: none;
        color: #f1f5f9;
        padding: 14px 16px;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        outline: none;
    }
    .promo-input-group input::placeholder {
        color: #475569;
        text-transform: none;
        letter-spacing: 0;
        font-weight: 400;
    }
    .promo-input-group button {
        background: linear-gradient(135deg, #f59e0b, #ec4899);
        border: none;
        color: white;
        width: 46px; height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s;
        border-radius: 0 12px 12px 0;
        flex-shrink: 0;
    }
    .promo-input-group button:hover {
        filter: brightness(1.15);
    }
    .promo-result {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        border-radius: 14px;
        animation: fadeInUp 0.3s ease;
    }
    .promo-result.success {
        background: rgba(16,185,129,0.1);
        border: 1px solid rgba(16,185,129,0.3);
    }
    .promo-result-content {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #10b981;
        font-size: 13px;
        font-weight: 600;
    }
    .promo-clear-btn {
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        color: #94a3b8;
        width: 28px; height: 28px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
        transition: all 0.2s;
    }
    .promo-clear-btn:hover { background: rgba(239,68,68,0.15); color: #ef4444; border-color: rgba(239,68,68,0.3); }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%, 60% { transform: translateX(-6px); }
        40%, 80% { transform: translateX(6px); }
    }
    .promo-input-group.shake { animation: shake 0.4s ease; }
    .promo-spinner {
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        display: inline-block;
        animation: spin 0.6s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    @media (max-width: 768px) {
        .promo-redeem-inner { flex-direction: column; gap: 16px; }
        .promo-redeem-right { min-width: 100%; width: 100%; }
    }
</style>
@endsection
