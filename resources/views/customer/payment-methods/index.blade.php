@extends('layouts.app')

@section('title', 'Metode Pembayaran')

@section('content')
<div class="cust-add-payment-wrapper">
    <div class="cust-add-payment-container">
        <!-- LEFT COLUMN: Form -->
        <div class="cust-payment-form-col">
            <div class="cust-form-header">
                <a href="{{ route('customer.home') }}" class="cust-back-link"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
                <h1>Metode Pembayaran</h1>
                <p>Tambah metode pembayaran baru atau kelola metode yang sudah ada.</p>
            </div>

            <!-- Tabs -->
            <ul class="nav nav-pills cust-payment-tabs mb-4" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-card-tab" data-bs-toggle="pill" data-bs-target="#pills-card" type="button" role="tab" aria-selected="true">
                        <i class="bi bi-credit-card-2-front"></i> Kartu Kredit/Debit
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-wallet-tab" data-bs-toggle="pill" data-bs-target="#pills-wallet" type="button" role="tab" aria-selected="false">
                        <i class="bi bi-wallet2"></i> E-Wallet
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <!-- CARD FORM -->
                <div class="tab-pane fade show active" id="pills-card" role="tabpanel" aria-labelledby="pills-card-tab">
                    <form action="{{ route('customer.payment-methods.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="card">
                        
                        <div class="mb-3">
                            <label class="cust-label">Penyedia Kartu</label>
                            <div class="cust-select-wrapper">
                                <select class="form-select cust-input" name="provider" required>
                                    <option value="" selected disabled>Pilih Bank / Provider</option>
                                    <option value="BCA">BCA (Debit/Credit)</option>
                                    <option value="BRI">BRI (Debit/Credit)</option>
                                    <option value="BNI">BNI (Debit/Credit)</option>
                                    <option value="Mandiri">Mandiri (Debit/Credit)</option>
                                    <option value="Visa">Visa</option>
                                    <option value="Mastercard">Mastercard</option>
                                </select>
                                <i class="bi bi-chevron-down cust-select-icon"></i>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="cust-label">Nomor Kartu</label>
                            <div class="cust-input-group">
                                <span class="cust-input-icon"><i class="bi bi-credit-card"></i></span>
                                <input type="text" class="form-control cust-input ps-5" name="account_number" id="cardNumberInput" placeholder="0000-0000-0000-0000" required>
                                <span class="cust-lock-icon"><i class="bi bi-lock-fill"></i></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="cust-label">Masa Berlaku</label>
                                <input type="date" class="form-control cust-input" name="expiry_date" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="cust-label">PIN Kartu <small class="text-muted">(Simulasi)</small></label>
                                <div class="cust-input-group">
                                    <input type="password" class="form-control cust-input" name="pin" maxlength="6" placeholder="******" required>
                                    <span class="cust-help-icon" title="PIN 6 digit untuk simulasi keamanan"><i class="bi bi-question-circle"></i></span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="cust-label">Nama Pemilik Kartu</label>
                            <input type="text" class="form-control cust-input" name="account_name" placeholder="Nama sesuai kartu" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 cust-btn-save">Simpan Kartu</button>
                    </form>
                </div>

                <!-- WALLET FORM -->
                <div class="tab-pane fade" id="pills-wallet" role="tabpanel" aria-labelledby="pills-wallet-tab">
                    <form action="{{ route('customer.payment-methods.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="type" value="wallet">

                        <div class="mb-3">
                            <label class="cust-label">Jenis E-Wallet</label>
                            <div class="cust-radio-grid">
                                <label class="cust-radio-card">
                                    <input type="radio" name="provider" value="GoPay" required>
                                    <span class="cust-radio-check"><i class="bi bi-check-lg"></i></span>
                                    <div class="cust-radio-content">
                                        <i class="bi bi-wallet2 text-primary"></i>
                                        <span>GoPay</span>
                                    </div>
                                </label>
                                <label class="cust-radio-card">
                                    <input type="radio" name="provider" value="OVO">
                                    <span class="cust-radio-check"><i class="bi bi-check-lg"></i></span>
                                    <div class="cust-radio-content">
                                        <i class="bi bi-wallet2 text-purple"></i>
                                        <span>OVO</span>
                                    </div>
                                </label>
                                <label class="cust-radio-card">
                                    <input type="radio" name="provider" value="DANA">
                                    <span class="cust-radio-check"><i class="bi bi-check-lg"></i></span>
                                    <div class="cust-radio-content">
                                        <i class="bi bi-wallet2 text-info"></i>
                                        <span>DANA</span>
                                    </div>
                                </label>
                                <label class="cust-radio-card">
                                    <input type="radio" name="provider" value="ShopeePay">
                                    <span class="cust-radio-check"><i class="bi bi-bag-check-fill text-warning"></i></span>
                                    <div class="cust-radio-content">
                                        <i class="bi bi-bag-check-fill text-warning"></i>
                                        <span>ShopeePay</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="cust-label">Nomor HP Terdaftar</label>
                            <div class="cust-input-group">
                                <span class="cust-input-text">+62</span>
                                <input type="text" class="form-control cust-input ps-5" name="account_number" placeholder="812 3456 7890" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="cust-label">Nama Akun</label>
                            <input type="text" class="form-control cust-input" name="account_name" placeholder="Nama pada akun E-Wallet" required>
                        </div>

                        <div class="mb-4">
                            <label class="cust-label">PIN E-Wallet <small class="text-muted">(Simulasi)</small></label>
                            <input type="password" class="form-control cust-input" name="pin" maxlength="6" placeholder="******" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 cust-btn-save">Simpan E-Wallet</button>
                    </form>
                </div>
            </div>
            
            <p class="cust-terms mt-4 text-center">
                Dengan menambahkan metode pembayaran, Anda menyetujui <a href="#">Syarat & Ketentuan</a> Netify.
            </p>
        </div>

        <!-- RIGHT COLUMN: Scrollable List -->
        <div class="cust-payment-visual-col">
            <div class="cust-visual-content w-100 h-100 d-flex flex-column">
                <h3 class="text-start mb-4">Metode Tersimpan</h3>
                
                <div class="cust-methods-list custom-scrollbar">
                    @forelse($paymentMethods as $method)
                        <div class="payment-list-item {{ $method->type == 'card' ? 'bg-gradient-primary' : 'bg-gradient-dark' }}">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="payment-icon-small">
                                    @if($method->type == 'card')
                                        <i class="bi bi-credit-card-2-front text-white"></i>
                                    @else
                                        <i class="bi bi-wallet2 text-white"></i>
                                    @endif
                                </div>
                                <div class="d-flex gap-2">
                                    @if($method->is_primary)
                                        <span class="badge bg-white text-dark rounded-pill">Utama</span>
                                    @endif
                                    <form action="{{ route('customer.payment-methods.destroy', $method->id) }}" method="POST" 
                                          onsubmit="return confirmAction(event)"
                                          data-confirm-title="Hapus Metode Pembayaran?"
                                          data-confirm-text="Apakah Anda yakin ingin menghapus {{ $method->provider }}? Tindakan ini tidak dapat dibatalkan."
                                          data-confirm-button="Ya, Hapus!">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-white p-0 opacity-75 hover-opacity-100">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <h5 class="text-white mb-0">{{ $method->provider }}</h5>
                            <p class="text-white-50 mb-0 font-monospace small">{{ $method->account_number }}</p>
                            <small class="text-white-50 d-block mt-1">{{ strtoupper($method->account_name) }}</small>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-wallet2 display-4 text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">Belum ada metode pembayaran tersimpan.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-auto pt-4 border-top border-white-10">
                    <div class="d-flex align-items-center gap-3 text-white-50 small justify-content-center">
                         <span><i class="bi bi-shield-lock-fill text-success me-1"></i> Data Terenkripsi</span>
                         <span><i class="bi bi-check-circle-fill text-success me-1"></i> 100% Aman</span>
                    </div>
                </div>
            </div>
            
            <!-- Decorative Elements -->
            <div class="cust-bg-circle verify-circle-1"></div>
            <div class="cust-bg-circle verify-circle-2"></div>
        </div>
    </div>
</div>

<style>
    /* VARIABLES */
    :root {
        --cust-bg-dark: #0f172a;
        --cust-bg-card: #1e293b;
        --cust-border: rgba(255,255,255,0.1);
        --cust-primary: #6366f1;
        --cust-primary-hover: #4f46e5;
        --cust-text: #f1f5f9;
        --cust-text-muted: #94a3b8;
    }

    /* GLOBAL */
    body { background: var(--cust-bg-dark); overflow: hidden; /* Prevent page scroll */ }
    footer { display: none !important; } /* Hide Footer */
    
    .cust-add-payment-wrapper {
        height: 100vh; /* Fixed height instead of min-height */
        display: flex;
        align-items: center; justify-content: center;
        padding: 20px;
    }

    .cust-add-payment-container {
        display: flex;
        width: 100%;
        max-width: 950px;
        background: var(--cust-bg-card);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        border: 1px solid var(--cust-border);
        transform: translateY(-40px); /* Move slightly upwards */
    }

    /* LEFT COLUMN */
    .cust-payment-form-col {
        flex: 1.4;
        padding: 35px; /* Reduced from 50px */
    }

    .cust-back-link {
        display: inline-flex; align-items: center; gap: 8px;
        text-decoration: none; color: var(--cust-text-muted);
        font-size: 0.85rem; margin-bottom: 15px; transition: color 0.2s;
    }
    
    .cust-form-header h1 {
        font-size: 1.5rem; /* Reduced from 1.75rem */
        font-weight: 700; color: var(--cust-text); margin-bottom: 5px;
    }
    .cust-form-header p { color: var(--cust-text-muted); margin-bottom: 25px; font-size: 0.9rem; }

    /* TABS */
    .cust-payment-tabs .nav-link {
        background: transparent; color: var(--cust-text-muted);
        border: 1px solid var(--cust-border);
        border-radius: 10px; margin-right: 10px;
        padding: 10px 20px; font-weight: 500; /* Compact padding */
        display: flex; align-items: center; gap: 8px;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    /* FORM ELEMENTS */
    .cust-label {
        display: block; font-size: 0.85rem; font-weight: 500;
        color: var(--cust-text-muted); margin-bottom: 6px;
    }
    .cust-input {
        background: #0f172a; border: 1px solid var(--cust-border);
        color: var(--cust-text); padding: 10px 15px; /* Compact padding */
        border-radius: 10px; font-size: 0.9rem;
    }
    
    /* RIGHT COLUMN */
    .cust-select-wrapper { position: relative; }
    .cust-select-icon {
        position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
        color: var(--cust-text-muted); pointer-events: none;
    }

    .cust-input-group { position: relative; }
    .cust-input-icon {
        position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
        color: var(--cust-text-muted); font-size: 1.1rem;
    }
    .cust-input-text {
        position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
        color: var(--cust-text); font-weight: 600; font-size: 0.95rem;
    }
    .cust-lock-icon {
        position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
        color: var(--cust-text-muted);
    }
    .cust-help-icon {
        position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
        color: var(--cust-text-muted); cursor: help;
    }

    /* RIGHT COLUMN */
    .cust-payment-visual-col {
        flex: 1;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-left: 1px solid var(--cust-border);
        position: relative;
        padding: 35px; /* Reduced from 50px */
        overflow: hidden;
    }
    
    .cust-visual-content {
        position: relative; z-index: 2;
    }
    
    .cust-visual-icon {
        width: 80px; height: 80px; background: rgba(99, 102, 241, 0.1);
        color: var(--cust-primary); border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2.5rem; margin: 0 auto 25px;
    }
    .cust-visual-content h3 { color: var(--cust-text); margin-bottom: 15px; font-weight: 700; }
    .cust-visual-content p { color: var(--cust-text-muted); font-size: 0.9rem; line-height: 1.6; margin-bottom: 30px; }

    /* METHODS LIST */
    .cust-methods-list {
        flex: 1;
        overflow-y: auto;
        padding-right: 10px;
        max-height: 500px;
    }

    .payment-list-item {
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid rgba(255,255,255,0.05);
        transition: transform 0.2s;
    }

    /* RADIO GRID (Cards) */
    .cust-radio-grid {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;
    }
    .cust-radio-card {
        position: relative; cursor: pointer; display: block;
        margin-bottom: 0;
    }
    .cust-radio-card input { position: absolute; opacity: 0; cursor: pointer; height: 0; width: 0; }
    .cust-radio-content {
        background: #0f172a; border: 1px solid var(--cust-border);
        padding: 15px; border-radius: 12px;
        display: flex; align-items: center; gap: 12px;
        transition: all 0.2s;
    }
    .cust-radio-card input:checked ~ .cust-radio-content {
        border-color: var(--cust-primary);
        background: rgba(99, 102, 241, 0.05);
    }
    .cust-radio-check {
        position: absolute; top: -8px; right: -8px;
        width: 24px; height: 24px; background: var(--cust-primary);
        border-radius: 50%; color: white; display: flex;
        align-items: center; justify-content: center; font-size: 0.8rem;
        opacity: 0; transform: scale(0.8); transition: all 0.2s;
        z-index: 2; border: 2px solid var(--cust-bg-card);
    }
    .cust-radio-card input:checked ~ .cust-radio-check { opacity: 1; transform: scale(1); }

    .cust-btn-save {
        padding: 16px; font-weight: 600; font-size: 1rem;
        border-radius: 12px;
        background: rgba(15, 23, 42, 0.6); /* Dark background */
        border: 1px solid rgba(99, 102, 241, 0.2); /* Subtle border */
        color: #64748b; /* Muted text */
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin-top: 10px;
        width: 100%;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .cust-btn-save:hover {
        background: var(--cust-primary);
        color: #ffffff;
        border-color: var(--cust-primary);
        box-shadow: 0 0 25px rgba(99, 102, 241, 0.6), 0 0 10px rgba(99, 102, 241, 0.4); /* Neon glow */
        transform: translateY(-2px);
        text-shadow: 0 0 8px rgba(255, 255, 255, 0.4);
    }
    .bg-gradient-primary { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); }
    .bg-gradient-dark { background: linear-gradient(135deg, #334155 0%, #475569 100%); }

    /* Custom Scrollbar */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.4); }

    .border-white-10 { border-color: rgba(255,255,255,0.1) !important; }
    .hover-opacity-100:hover { opacity: 1 !important; }
    
    .cust-bg-circle {
        position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.4; z-index: 1;
    }
    .verify-circle-1 {
        width: 300px; height: 300px; background: #6366f1; top: -50px; right: -50px;
    }
    .verify-circle-2 {
        width: 250px; height: 250px; background: #8b5cf6; bottom: -50px; left: -50px;
    }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .cust-add-payment-container { flex-direction: column; }
        .cust-payment-visual-col { padding: 40px 20px; border-left: none; border-top: 1px solid var(--cust-border); }
        .cust-payment-form-col { padding: 30px 20px; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // TAB SWITCHING LOGIC
        const tabs = document.querySelectorAll('.cust-payment-tabs .nav-link');
        const panes = document.querySelectorAll('.tab-pane');

        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs
                tabs.forEach(t => t.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Hide all panes
                panes.forEach(pane => {
                    pane.classList.remove('show', 'active');
                });
                
                // Show target pane
                const targetId = this.getAttribute('data-bs-target');
                const targetPane = document.querySelector(targetId);
                if(targetPane) {
                    targetPane.classList.add('show', 'active');
                }
            });
        });

        // RADIO INPUT INTERACTION FIX
        // Ensure clicking the card triggers the radio input
        const radioCards = document.querySelectorAll('.cust-radio-card');
        radioCards.forEach(card => {
            card.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                if(radio) {
                    radio.checked = true;
                }
            });
        });

        // CARD NUMBER FORMATTING
        const cardInput = document.getElementById('cardNumberInput');
        if(cardInput) {
            cardInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, ''); // Remove non-digits
                value = value.substring(0, 16); // Limit to 16 digits
                
                // Add dashes every 4 digits
                let formattedValue = value.match(/.{1,4}/g)?.join('-') || value;
                e.target.value = formattedValue;
            });
        }
    });
</script>
@endsection
