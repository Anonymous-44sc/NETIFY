@extends('layouts.app')

@section('title', 'Verifikasi Email - Netify')

@section('content')
<div class="verify-page">
    <div class="verify-container">
        {{-- STEP 1: Request OTP --}}
        <div class="verify-card" id="requestStep">
            <div class="verify-icon">
                <i class="bi bi-envelope-paper"></i>
            </div>
            <h2>Verifikasi Email Anda</h2>
            <p class="verify-desc">
                Kami akan mengirimkan kode verifikasi 6 digit ke email Anda di
                <strong>{{ auth()->user()->email }}</strong>
            </p>

            <form action="{{ route('customer.verify.send') }}" method="POST">
                @csrf
                <button type="submit" class="btn-send-otp">
                    <i class="bi bi-send"></i> Kirim Kode Verifikasi
                </button>
            </form>
        </div>

        {{-- STEP 2: Enter OTP (shown after sending) --}}
        @if(session('otp_sent'))
        <div class="verify-card" id="verifyStep">
            <div class="verify-icon success">
                <i class="bi bi-envelope-check"></i>
            </div>
            <h2>Masukkan Kode Verifikasi</h2>
            <p class="verify-desc">
                Kode verifikasi telah dikirim ke email Anda.
            </p>

            {{-- DEMO: Show OTP code in a special demo box --}}
            <div class="demo-otp-box">
                <div class="demo-label">
                    <i class="bi bi-info-circle"></i> Mode Demo — Kode verifikasi Anda:
                </div>
                <div class="demo-code">{{ session('otp_code') }}</div>
                <div class="demo-note">Pada versi production, kode ini akan dikirim ke email asli Anda.</div>
            </div>

            <form action="{{ route('customer.verify.confirm') }}" method="POST">
                @csrf
                <div class="otp-input-group">
                    <input type="text" name="otp[]" maxlength="1" class="otp-box" inputmode="numeric" autofocus>
                    <input type="text" name="otp[]" maxlength="1" class="otp-box" inputmode="numeric">
                    <input type="text" name="otp[]" maxlength="1" class="otp-box" inputmode="numeric">
                    <input type="text" name="otp[]" maxlength="1" class="otp-box" inputmode="numeric">
                    <input type="text" name="otp[]" maxlength="1" class="otp-box" inputmode="numeric">
                    <input type="text" name="otp[]" maxlength="1" class="otp-box" inputmode="numeric">
                </div>

                @if(session('otp_error'))
                    <div class="otp-error">
                        <i class="bi bi-exclamation-circle"></i> {{ session('otp_error') }}
                    </div>
                @endif

                <button type="submit" class="btn-verify-otp">
                    <i class="bi bi-shield-check"></i> Verifikasi
                </button>
            </form>

            <div class="resend-section">
                <span>Tidak menerima kode?</span>
                <form action="{{ route('customer.verify.send') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-resend">Kirim Ulang</button>
                </form>
            </div>
        </div>
        @endif

        {{-- SUCCESS STATE --}}
        @if(session('verified_success'))
        <div class="verify-card">
            <div class="verify-icon verified">
                <i class="bi bi-check-circle"></i>
            </div>
            <h2>Email Terverifikasi!</h2>
            <p class="verify-desc">
                Selamat! Email Anda telah berhasil diverifikasi. Anda sekarang dapat mengakses semua fitur Netify.
            </p>
            <a href="{{ route('customer.home') }}" class="btn-go-home">
                <i class="bi bi-house"></i> Kembali ke Beranda
            </a>
        </div>
        @endif
    </div>
</div>

<style>
    .verify-page {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .verify-container {
        width: 100%;
        max-width: 480px;
    }

    .verify-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        padding: 40px;
        text-align: center;
        margin-bottom: 20px;
    }

    .verify-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        margin: 0 auto 24px;
        border: 2px solid rgba(245, 158, 11, 0.2);
    }

    .verify-icon.success {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, 0.2);
    }

    .verify-icon.verified {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.2);
        animation: verifiedPop 0.5s ease;
    }

    @keyframes verifiedPop {
        0% { transform: scale(0.5); opacity: 0; }
        70% { transform: scale(1.1); }
        100% { transform: scale(1); opacity: 1; }
    }

    .verify-card h2 {
        color: white;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .verify-desc {
        color: #94a3b8;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 30px;
    }

    .verify-desc strong {
        color: #e2e8f0;
    }

    .btn-send-otp, .btn-verify-otp {
        width: 100%;
        padding: 14px 24px;
        background: linear-gradient(135deg, #f59e0b, #ea580c);
        border: none;
        color: white;
        font-size: 15px;
        font-weight: 600;
        border-radius: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-send-otp:hover, .btn-verify-otp:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
    }

    .btn-verify-otp {
        background: linear-gradient(135deg, #4f9cff, #8b5cf6);
    }

    .btn-verify-otp:hover {
        box-shadow: 0 8px 25px rgba(79, 156, 255, 0.3);
    }

    .btn-go-home {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 32px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        font-weight: 600;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-go-home:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        color: white;
    }

    /* DEMO OTP BOX */
    .demo-otp-box {
        background: rgba(59, 130, 246, 0.08);
        border: 1px dashed rgba(59, 130, 246, 0.3);
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 28px;
    }

    .demo-label {
        color: #60a5fa;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .demo-code {
        font-family: 'Courier New', monospace;
        font-size: 36px;
        font-weight: 800;
        letter-spacing: 12px;
        color: #60a5fa;
        text-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
        padding: 8px 0;
    }

    .demo-note {
        color: #64748b;
        font-size: 11px;
        font-style: italic;
        margin-top: 8px;
    }

    /* OTP INPUT */
    .otp-input-group {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-bottom: 20px;
    }

    .otp-box {
        width: 52px;
        height: 60px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        text-align: center;
        font-size: 24px;
        font-weight: 700;
        color: white;
        outline: none;
        transition: all 0.2s ease;
        caret-color: #6366f1;
    }

    .otp-box:focus {
        border-color: #6366f1;
        background: rgba(99, 102, 241, 0.1);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    .otp-error {
        color: #f87171;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .resend-section {
        margin-top: 24px;
        color: #64748b;
        font-size: 13px;
    }

    .btn-resend {
        background: none;
        border: none;
        color: #6366f1;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
        text-decoration: underline;
    }

    .btn-resend:hover {
        color: #818cf8;
    }

    @media (max-width: 480px) {
        .otp-box {
            width: 42px;
            height: 50px;
            font-size: 20px;
        }
        .otp-input-group { gap: 6px; }
        .demo-code { font-size: 28px; letter-spacing: 8px; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const otpBoxes = document.querySelectorAll('.otp-box');
    if (otpBoxes.length === 0) return;

    otpBoxes.forEach((box, idx) => {
        box.addEventListener('input', function(e) {
            const val = e.target.value.replace(/\D/g, '');
            e.target.value = val;
            if (val && idx < 5) otpBoxes[idx + 1].focus();
        });

        box.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                otpBoxes[idx - 1].focus();
                otpBoxes[idx - 1].value = '';
            }
        });

        box.addEventListener('paste', function(e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            pasted.split('').forEach((char, i) => {
                if (otpBoxes[i]) otpBoxes[i].value = char;
            });
            if (pasted.length > 0) otpBoxes[Math.min(pasted.length, 5)].focus();
        });
    });

    // Auto-hide request step if verify step is showing
    const verifyStep = document.getElementById('verifyStep');
    const requestStep = document.getElementById('requestStep');
    if (verifyStep && requestStep) {
        requestStep.style.display = 'none';
    }
});
</script>
@endsection
