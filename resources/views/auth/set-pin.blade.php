@extends('layouts.app')

@section('title', 'Buat PIN Keamanan - Netify')

@section('content')
<div class="auth-scene" id="authScene">
    <div class="auth-bg">
        <div class="gradient-anim"></div>
        <span class="shape square s3"></span>
        <span class="shape square s4"></span>
        <span class="shape square s5"></span>
        <span class="shape hexagon h3"></span>
        <span class="shape hexagon h4"></span>
        <span class="shape trapezoid z1"></span>
        <span class="shape triangle t1"></span>
        <span class="shape triangle t2"></span>
    </div>

    <div class="auth-container">
        <div class="setpin-card">
            <div class="setpin-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h1 class="setpin-title">Buat PIN Keamanan</h1>
            <p class="setpin-desc">Akun Anda belum memiliki PIN keamanan. Silakan buat PIN 6 digit untuk mengamankan akun Anda.</p>

            <form action="{{ route('set-pin') }}" method="POST" id="setPinForm">
                @csrf
                <input type="hidden" name="pin" id="pinValue">

                <!-- Step 1: Create PIN -->
                <div id="step1">
                    <p class="step-label">Masukkan PIN baru</p>
                    <div class="pin-input-group" id="createPinGroup">
                        <input type="password" maxlength="1" class="pin-box" data-index="0" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="1" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="2" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="3" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="4" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="5" inputmode="numeric" autocomplete="off">
                    </div>
                    <button type="button" class="btn-setpin" id="nextStepBtn" disabled>Lanjutkan</button>
                </div>

                <!-- Step 2: Confirm PIN -->
                <div id="step2" style="display:none;">
                    <p class="step-label">Konfirmasi PIN</p>
                    <div class="pin-input-group" id="confirmPinGroup">
                        <input type="password" maxlength="1" class="pin-box" data-index="0" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="1" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="2" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="3" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="4" inputmode="numeric" autocomplete="off">
                        <input type="password" maxlength="1" class="pin-box" data-index="5" inputmode="numeric" autocomplete="off">
                    </div>
                    <p class="pin-error" id="pinError"></p>
                    <div class="setpin-actions">
                        <button type="button" class="btn-setpin-back" id="backBtn">Kembali</button>
                        <button type="button" class="btn-setpin" id="confirmBtn" disabled>Buat PIN</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let createdPin = '';

    function setupPinInputs(containerId, onComplete) {
        const container = document.getElementById(containerId);
        const inputs = container.querySelectorAll('.pin-box');
        
        inputs.forEach((input, idx) => {
            input.addEventListener('input', function(e) {
                const val = e.target.value.replace(/\D/g, '');
                e.target.value = val;
                if (val && idx < 5) inputs[idx + 1].focus();
                onComplete(getPin(inputs));
            });
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                    inputs[idx - 1].focus();
                    inputs[idx - 1].value = '';
                    onComplete(getPin(inputs));
                }
            });
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                pasted.split('').forEach((char, i) => { if (inputs[i]) inputs[i].value = char; });
                if (pasted.length > 0) inputs[Math.min(pasted.length, 5)].focus();
                onComplete(getPin(inputs));
            });
        });
    }

    function getPin(inputs) { return Array.from(inputs).map(i => i.value).join(''); }

    function clearPinInputs(containerId) {
        const inputs = document.getElementById(containerId).querySelectorAll('.pin-box');
        inputs.forEach(i => i.value = '');
        inputs[0].focus();
    }

    const nextBtn = document.getElementById('nextStepBtn');
    const confirmBtn = document.getElementById('confirmBtn');
    const backBtn = document.getElementById('backBtn');
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const pinError = document.getElementById('pinError');

    setupPinInputs('createPinGroup', function(pin) {
        nextBtn.disabled = pin.length < 6;
    });

    setupPinInputs('confirmPinGroup', function(pin) {
        confirmBtn.disabled = pin.length < 6;
    });

    nextBtn.addEventListener('click', function() {
        createdPin = getPin(document.querySelectorAll('#createPinGroup .pin-box'));
        step1.style.display = 'none';
        step2.style.display = 'block';
        pinError.textContent = '';
        clearPinInputs('confirmPinGroup');
    });

    backBtn.addEventListener('click', function() {
        step2.style.display = 'none';
        step1.style.display = 'block';
    });

    confirmBtn.addEventListener('click', function() {
        const confirmPin = getPin(document.querySelectorAll('#confirmPinGroup .pin-box'));
        if (confirmPin !== createdPin) {
            pinError.textContent = 'PIN tidak cocok! Silakan coba lagi.';
            clearPinInputs('confirmPinGroup');
            confirmBtn.disabled = true;
            return;
        }
        document.getElementById('pinValue').value = confirmPin;
        confirmBtn.disabled = true;
        confirmBtn.textContent = 'Menyimpan...';
        document.getElementById('setPinForm').submit();
    });

    // Focus first input
    document.querySelector('#createPinGroup .pin-box').focus();
});
</script>

<style>
    .setpin-card {
        background: linear-gradient(145deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.98));
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 50px 40px;
        text-align: center;
        max-width: 480px;
        width: 90%;
        margin: 0 auto;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(10px);
    }

    .setpin-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        font-size: 34px;
        color: white;
        box-shadow: 0 8px 30px rgba(99, 102, 241, 0.3);
    }

    .setpin-title {
        font-size: 26px;
        font-weight: 700;
        color: white;
        margin-bottom: 10px;
    }

    .setpin-desc {
        font-size: 14px;
        color: #94a3b8;
        margin-bottom: 35px;
        line-height: 1.6;
    }

    .step-label {
        font-size: 15px;
        color: #cbd5e1;
        margin-bottom: 20px;
        font-weight: 500;
    }

    .pin-input-group {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 24px;
    }

    .pin-box {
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

    .pin-box:focus {
        border-color: #6366f1;
        background: rgba(99, 102, 241, 0.1);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    .pin-error {
        color: #f87171;
        font-size: 13px;
        min-height: 20px;
        margin-bottom: 10px;
    }

    .btn-setpin {
        width: 100%;
        padding: 14px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-setpin:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .btn-setpin:not(:disabled):hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    .setpin-actions {
        display: flex;
        gap: 12px;
    }

    .btn-setpin-back {
        flex: 1;
        padding: 14px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: transparent;
        color: #94a3b8;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-setpin-back:hover {
        background: rgba(255, 255, 255, 0.05);
        color: white;
    }

    .setpin-actions .btn-setpin {
        flex: 2;
    }

    @media (max-width: 480px) {
        .pin-box {
            width: 42px;
            height: 50px;
            font-size: 20px;
        }
        .pin-input-group { gap: 6px; }
        .setpin-card { padding: 35px 20px; }
    }
</style>
@endsection
