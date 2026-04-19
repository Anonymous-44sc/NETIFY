@extends('layouts.app')

@php
    $isRegister = request()->routeIs('register');
@endphp

@section('title', $isRegister ? 'Register' : 'Login')

@section('content')
    @if ($isRegister)
        {{-- ========== REGISTER: SPLIT LAYOUT (PropertyGuru style) ========== --}}
        <div class="reg-split-layout" id="authScene">
            <!-- Background -->
            <div class="auth-bg">
                <div class="gradient-anim"></div>
                <span class="shape square s3"></span>
                <span class="shape square s4"></span>
                <span class="shape square s5"></span>
                <span class="shape square s6"></span>
                <span class="shape square s7"></span>
                <span class="shape hexagon h3"></span>
                <span class="shape hexagon h4"></span>
                <span class="shape trapezoid z1"></span>
                <span class="shape trapezoid z2"></span>
                <span class="shape trapezoid z3"></span>
                <span class="shape triangle t1"></span>
                <span class="shape triangle t2"></span>
                <span class="shape triangle t3"></span>
            </div>

            <!-- LEFT PANEL: Info & Benefits -->
            <div class="reg-info-panel">
                <div class="reg-info-inner">
                    <img src="{{ asset('img/Netify-logo-white.png') }}" class="reg-info-logo" alt="Netify">

                    <h1 class="reg-headline">
                        Don't miss where your <span class="reg-highlight">next client</span> is looking
                    </h1>
                    <p class="reg-headline-sub">
                        Join the #1 internet platform and take your experience to the next level
                    </p>

                    <div class="reg-benefits">
                        <div class="reg-benefit-item">
                            <div class="reg-benefit-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <strong>5.4x More Visibility</strong>
                                <p>Get your profile in front of more potential customers</p>
                            </div>
                        </div>
                        <div class="reg-benefit-item">
                            <div class="reg-benefit-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <strong>Exclusive Growth Tools</strong>
                                <p>Advanced features to support and grow your business</p>
                            </div>
                        </div>
                        <div class="reg-benefit-item">
                            <div class="reg-benefit-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <strong>Stay Ahead of the Market</strong>
                                <p>Get the latest updates & data to expand your network</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT PANEL: Registration Form -->
            <div class="reg-form-panel">
                <div class="reg-form-card">
                    <h2 class="reg-form-title">Your success starts here.</h2>
                    <p class="reg-form-subtitle">Make your work productive and efficient!</p>

                    <form action="{{ route('register') }}" method="POST" class="reg-form" id="authForm">
                        @csrf

                        <!-- Name -->
                        <div class="reg-field">
                            <label>Full Name*</label>
                            <input type="text" name="name" placeholder="Enter your full name" required autofocus>
                        </div>

                        <!-- Phone & Email row -->
                        <div class="reg-field-row">
                            <div class="reg-field">
                                <label>Phone Number*</label>
                                <input type="tel" name="phone" placeholder="081234567890" required>
                            </div>
                            <div class="reg-field">
                                <label>Email*</label>
                                <input type="email" name="email" placeholder="you@example.com" required>
                            </div>
                        </div>

                        <!-- NIK & Birth Date row -->
                        <div class="reg-field-row">
                            <div class="reg-field">
                                <label>NIK*</label>
                                <input type="text" name="nik" placeholder="16-digit NIK" required maxlength="16">
                            </div>
                            <div class="reg-field">
                                <label>Birth Date*</label>
                                <input type="date" name="birth_date" required>
                            </div>
                        </div>

                        <!-- Password & Confirm row -->
                        <div class="reg-field-row">
                            <div class="reg-field">
                                <label>Password*</label>
                                <input type="password" name="password" placeholder="Minimum 8 characters" required minlength="8">
                            </div>
                            <div class="reg-field">
                                <label>Confirm Password*</label>
                                <input type="password" name="password_confirmation" placeholder="Re-enter password" required>
                            </div>
                        </div>

                        <!-- Hidden PIN -->
                        <input type="hidden" name="pin" id="pinField">

                        <!-- Submit -->
                        <button type="submit" class="reg-submit-btn" id="submitBtn">
                            REGISTER
                        </button>
                    </form>

                    <div class="reg-footer">
                        <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- ========== LOGIN: ORIGINAL CENTERED CARD ========== --}}
        <div class="auth-scene" id="authScene">
            <div class="auth-bg">
                <div class="gradient-anim"></div>
                <span class="shape square s3"></span>
                <span class="shape square s4"></span>
                <span class="shape square s5"></span>
                <span class="shape square s6"></span>
                <span class="shape square s7"></span>
                <span class="shape hexagon h3"></span>
                <span class="shape hexagon h4"></span>
                <span class="shape trapezoid z1"></span>
                <span class="shape trapezoid z2"></span>
                <span class="shape trapezoid z3"></span>
                <span class="shape triangle t1"></span>
                <span class="shape triangle t2"></span>
                <span class="shape triangle t3"></span>
            </div>

            <div class="auth-container">
                <div class="auth-card" id="authCard">
                    <div class="auth-brand">
                        <img src="{{ asset('img/Netify-logo-white.png') }}" class="auth-logo" alt="logo">
                        <div class="brand-logo">LOGIN TO NETIFY</div>
                        <div class="auth-header">
                            <p class="auth-subtitle">Welcome back!</p>
                        </div>
                    </div>

                    <form action="{{ route('login') }}" method="POST" class="auth-form" id="authForm">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input" placeholder="Enter your email" required
                                autofocus value="{{ old('email') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-input" placeholder="Enter your password"
                                required>
                        </div>
                        <input type="hidden" name="pin" id="loginPinField">
                        <div class="form-group">
                            <label class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input">
                                <span class="form-check-label">Remember me</span>
                            </label>
                        </div>
                        <div class="auth-btn">
                            <button type="submit" class="btn-auth" id="submitBtn">LOGIN</button>
                        </div>
                    </form>

                    <div class="auth-footer">
                        <p>
                            Don't have an account?
                            <a href="{{ route('register') }}" class="switch-link">Register Now</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ========== PIN MODAL (REGISTER - CREATE PIN) ========== -->
    <div class="pin-modal-overlay" id="pinCreateModal">
        <div class="pin-modal">
            <div class="pin-modal-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <h2 class="pin-modal-title" id="pinModalTitle">Buat PIN Keamanan</h2>
            <p class="pin-modal-desc" id="pinModalDesc">Masukkan 6 digit PIN untuk mengamankan akun Anda</p>
            
            <div class="pin-input-group" id="pinInputGroup">
                <input type="password" maxlength="1" class="pin-box" data-index="0" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="1" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="2" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="3" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="4" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="5" inputmode="numeric" autocomplete="off">
            </div>

            <p class="pin-error" id="pinError"></p>
            
            <div class="pin-modal-actions">
                <button class="btn-pin-cancel" id="pinCancelBtn">Batal</button>
                <button class="btn-pin-confirm" id="pinConfirmBtn" disabled>Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- ========== PIN MODAL (LOGIN - ENTER PIN) ========== -->
    <div class="pin-modal-overlay" id="pinLoginModal">
        <div class="pin-modal">
            <div class="pin-modal-icon">
                <i class="bi bi-key-fill"></i>
            </div>
            <h2 class="pin-modal-title">Masukkan PIN</h2>
            <p class="pin-modal-desc">Masukkan 6 digit PIN keamanan Anda</p>
            
            <div class="pin-input-group" id="loginPinInputGroup">
                <input type="password" maxlength="1" class="pin-box" data-index="0" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="1" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="2" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="3" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="4" inputmode="numeric" autocomplete="off">
                <input type="password" maxlength="1" class="pin-box" data-index="5" inputmode="numeric" autocomplete="off">
            </div>

            <p class="pin-error" id="loginPinError"></p>
            
            <div class="pin-modal-actions">
                <button class="btn-pin-cancel" id="loginPinCancelBtn">Batal</button>
                <button class="btn-pin-confirm" id="loginPinConfirmBtn" disabled>Masuk</button>
            </div>
        </div>
    </div>

    <!-- TOAST CONTAINER -->
    <div id="toast-container"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        // ============ TOAST NOTIFICATION SYSTEM ============
        window.showToast = function(type, title, message, duration = 4000) {
            const container = document.getElementById('toast-container');
            const icons = {
                success: 'bi-check-circle-fill',
                error: 'bi-x-circle-fill',
                warning: 'bi-exclamation-triangle-fill',
                info: 'bi-info-circle-fill'
            };
            
            const toast = document.createElement('div');
            toast.className = `toast-notification ${type}`;
            toast.innerHTML = `
                <div class="toast-icon"><i class="bi ${icons[type]}"></i></div>
                <div class="toast-content">
                    <div class="toast-title">${title}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="bi bi-x"></i>
                </button>
                <div class="toast-progress" style="animation-duration: ${duration}ms;"></div>
            `;
            
            container.appendChild(toast);
            
            // Slide in animation
            requestAnimationFrame(() => {
                toast.classList.add('show');
            });

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }

        // Check for server-side errors
        @if($errors->any())
            @foreach($errors->all() as $error)
                showToast('error', 'Login Gagal', '{{ $error }}');
            @endforeach
        @endif

        @if(session('success'))
            showToast('success', 'Berhasil', '{{ session('success') }}');
        @endif

        @if(session('error'))
            showToast('error', 'Kesalahan', '{{ session('error') }}');
        @endif

        @if(session('pin_error'))
            showToast('error', 'PIN Salah', '{{ session('pin_error') }}');
        @endif

        const isRegister = {{ $isRegister ? 'true' : 'false' }};
        const form = document.getElementById('authForm');
        const submitBtn = document.getElementById('submitBtn');

        // ============ PIN INPUT HELPER ============
        function setupPinInputs(containerId, onComplete) {
            const container = document.getElementById(containerId);
            const inputs = container.querySelectorAll('.pin-box');
            
            inputs.forEach((input, idx) => {
                input.addEventListener('input', function(e) {
                    const val = e.target.value.replace(/\D/g, '');
                    e.target.value = val;
                    if (val && idx < 5) {
                        inputs[idx + 1].focus();
                    }
                    onComplete(getPin(inputs));
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                        inputs[idx - 1].focus();
                        inputs[idx - 1].value = '';
                        onComplete(getPin(inputs));
                    }
                });

                // Handle paste
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                    pasted.split('').forEach((char, i) => {
                        if (inputs[i]) inputs[i].value = char;
                    });
                    if (pasted.length > 0) inputs[Math.min(pasted.length, 5)].focus();
                    onComplete(getPin(inputs));
                });
            });
        }

        function getPin(inputs) {
            return Array.from(inputs).map(i => i.value).join('');
        }

        function clearPinInputs(containerId) {
            const inputs = document.getElementById(containerId).querySelectorAll('.pin-box');
            inputs.forEach(i => i.value = '');
            inputs[0].focus();
        }

        // ============ REGISTER FLOW ============
        if (isRegister) {
            const pinModal = document.getElementById('pinCreateModal');
            const pinConfirmBtn = document.getElementById('pinConfirmBtn');
            const pinCancelBtn = document.getElementById('pinCancelBtn');
            const pinError = document.getElementById('pinError');
            const pinField = document.getElementById('pinField');
            const pinTitle = document.getElementById('pinModalTitle');
            const pinDesc = document.getElementById('pinModalDesc');
            let step = 'create'; // 'create' or 'confirm'
            let createdPin = '';

            setupPinInputs('pinInputGroup', function(pin) {
                pinConfirmBtn.disabled = pin.length < 6;
            });

            form.addEventListener('submit', function(e) {
                // Client-side validations
                const phone = document.querySelector('input[name="phone"]');
                const nik = document.querySelector('input[name="nik"]');
                const birthDate = document.querySelector('input[name="birth_date"]');
                const password = document.querySelector('input[name="password"]');

                if (phone && phone.value.trim() !== '') {
                    const phoneDigits = phone.value.replace(/\D/g, '');
                    if (phoneDigits.length < 10) {
                        e.preventDefault();
                        alert('Phone number must be at least 10 digits');
                        return false;
                    }
                }

                if (nik && nik.value.length !== 16) {
                    e.preventDefault();
                    alert('NIK must be exactly 16 digits');
                    return false;
                }

                if (birthDate && birthDate.value) {
                    const birth = new Date(birthDate.value);
                    const today = new Date();
                    let age = today.getFullYear() - birth.getFullYear();
                    const monthDiff = today.getMonth() - birth.getMonth();
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) age--;
                    if (age < 17) {
                        e.preventDefault();
                        alert('You must be at least 17 years old to register');
                        return false;
                    }
                }

                if (password && password.value.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long');
                    return false;
                }

                // If PIN not set yet, show modal
                if (!pinField.value) {
                    e.preventDefault();
                    step = 'create';
                    pinTitle.textContent = 'Buat PIN Keamanan';
                    pinDesc.textContent = 'Masukkan 6 digit PIN untuk mengamankan akun Anda';
                    pinError.textContent = '';
                    clearPinInputs('pinInputGroup');
                    pinConfirmBtn.textContent = 'Lanjutkan';
                    pinModal.classList.add('active');
                    setTimeout(() => document.querySelector('#pinInputGroup .pin-box').focus(), 300);
                }
            });

            pinConfirmBtn.addEventListener('click', function() {
                const pin = getPin(document.querySelectorAll('#pinInputGroup .pin-box'));
                
                if (step === 'create') {
                    createdPin = pin;
                    step = 'confirm';
                    pinTitle.textContent = 'Konfirmasi PIN';
                    pinDesc.textContent = 'Masukkan ulang PIN Anda untuk memastikan';
                    pinError.textContent = '';
                    clearPinInputs('pinInputGroup');
                    pinConfirmBtn.textContent = 'Buat Akun';
                    pinConfirmBtn.disabled = true;
                } else {
                    // Confirm step
                    if (pin !== createdPin) {
                        pinError.textContent = 'PIN tidak cocok! Silakan coba lagi.';
                        clearPinInputs('pinInputGroup');
                        pinConfirmBtn.disabled = true;
                        return;
                    }
                    // Success — set PIN and submit form
                    pinField.value = pin;
                    pinModal.classList.remove('active');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'CREATING ACCOUNT...';
                    submitBtn.style.opacity = '0.8';
                    form.submit();
                }
            });

            pinCancelBtn.addEventListener('click', function() {
                pinModal.classList.remove('active');
                createdPin = '';
                step = 'create';
            });
        }

        // ============ LOGIN FLOW ============
        if (!isRegister) {
            const loginPinModal = document.getElementById('pinLoginModal');
            const loginPinConfirmBtn = document.getElementById('loginPinConfirmBtn');
            const loginPinCancelBtn = document.getElementById('loginPinCancelBtn');
            const loginPinError = document.getElementById('loginPinError');
            const loginPinField = document.getElementById('loginPinField');

            setupPinInputs('loginPinInputGroup', function(pin) {
                loginPinConfirmBtn.disabled = pin.length < 6;
            });

            form.addEventListener('submit', function(e) {
                // If PIN hasn't been entered yet, show PIN modal
                if (!loginPinField.value) {
                    e.preventDefault();
                    loginPinError.textContent = '';
                    clearPinInputs('loginPinInputGroup');
                    loginPinModal.classList.add('active');
                    setTimeout(() => document.querySelector('#loginPinInputGroup .pin-box').focus(), 300);
                }
            });

            loginPinConfirmBtn.addEventListener('click', function() {
                const pin = getPin(document.querySelectorAll('#loginPinInputGroup .pin-box'));
                loginPinField.value = pin;
                loginPinModal.classList.remove('active');
                submitBtn.disabled = true;
                submitBtn.textContent = 'LOGGING IN...';
                submitBtn.style.opacity = '0.8';
                form.submit();
            });

            loginPinCancelBtn.addEventListener('click', function() {
                loginPinModal.classList.remove('active');
            });

            // Show error from server if PIN was wrong
            @if(session('pin_error'))
                loginPinError.textContent = '{{ session('pin_error') }}';
                loginPinModal.classList.add('active');
                setTimeout(() => document.querySelector('#loginPinInputGroup .pin-box').focus(), 300);
            @endif
        }

        // ============ SHARED UTILITIES ============
        // Set max date for birth date (17 years ago)
        const birthDateInput = document.querySelector('input[name="birth_date"]');
        if (birthDateInput) {
            const today = new Date();
            const minDate = new Date(today.getFullYear() - 100, today.getMonth(), today.getDate());
            const maxDate = new Date(today.getFullYear() - 17, today.getMonth(), today.getDate());
            birthDateInput.min = minDate.toISOString().split('T')[0];
            birthDateInput.max = maxDate.toISOString().split('T')[0];
            birthDateInput.placeholder = 'YYYY-MM-DD';
        }

        // Auto format phone number
        const phoneInput = document.querySelector('input[name="phone"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 0) {
                    value = value.substring(0, 13);
                    if (value.length > 4) value = value.replace(/(\d{4})(\d{4})/, '$1-$2');
                    if (value.length > 9) value = value.replace(/(\d{4})-(\d{4})(\d{4})/, '$1-$2-$3');
                }
                e.target.value = value;
            });
        }

        // Auto format NIK (only numbers, max 16)
        const nikInput = document.querySelector('input[name="nik"]');
        if (nikInput) {
            nikInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = value.substring(0, 16);
            });
        }
    });
    </script>

    <style>
        /* ===============================
           ENHANCED AUTH VISUALS
        ================================ */
        .brand-logo {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #ffffff;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5), 0 0 20px rgba(255, 255, 255, 0.3);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .auth-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            z-index: 10;
            max-width: none !important;
            width: 100% !important;
        }

        .auth-container.register-mode {
            /* padding-bottom removed; using translateY on card instead */
        }

        .auth-card {
            background: rgba(15, 23, 42, 0.6) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 24px !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
            padding: 40px !important;
            width: 100%;
            max-width: 440px; /* Default for login */
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===============================
           REGISTER SPLIT LAYOUT (PropertyGuru-style)
        ================================ */
        .reg-split-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
            position: relative;
        }

        /* Left info panel */
        .reg-info-panel {
            flex: 1;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 120px 50px 60px;
            position: relative;
            z-index: 10;
        }

        .reg-info-inner {
            max-width: 480px;
        }

        .reg-info-logo {
            width: 100px;
            height: auto;
            margin-bottom: 36px;
            filter: drop-shadow(0 0 20px rgba(79, 156, 255, 0.3));
        }

        .reg-headline {
            font-size: 36px;
            font-weight: 800;
            color: #f1f5f9;
            line-height: 1.25;
            margin-bottom: 16px;
        }

        .reg-highlight {
            color: #60a5fa;
            text-shadow: 0 0 20px rgba(96, 165, 250, 0.3);
        }

        .reg-headline-sub {
            font-size: 15px;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 40px;
        }

        .reg-benefits {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .reg-benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .reg-benefit-icon {
            width: 28px;
            height: 28px;
            min-width: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            margin-top: 2px;
        }

        .reg-benefit-item strong {
            display: block;
            color: #e2e8f0;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .reg-benefit-item p {
            color: #94a3b8;
            font-size: 13px;
            line-height: 1.5;
            margin: 0;
        }

        /* Right form panel */
        .reg-form-panel {
            flex: 1;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 100px 40px 40px;
            position: relative;
            z-index: 10;
        }

        .reg-form-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, rgba(59, 130, 246, 0.08), transparent 70%);
            pointer-events: none;
        }

        .reg-form-card {
            width: 100%;
            max-width: 520px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px 36px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .reg-form-title {
            font-size: 28px;
            font-weight: 800;
            color: #f1f5f9;
            margin-bottom: 6px;
        }

        .reg-form-subtitle {
            font-size: 14px;
            color: #94a3b8;
            margin-bottom: 28px;
        }

        .reg-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .reg-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .reg-field input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #ffffff;
            font-size: 14px;
            outline: none;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .reg-field input::placeholder {
            color: #475569;
        }

        .reg-field input:focus {
            background: rgba(0, 0, 0, 0.4);
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .reg-field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .reg-submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
            position: relative;
            overflow: hidden;
            margin-top: 4px;
        }

        .reg-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -10px rgba(59, 130, 246, 0.6);
        }

        .reg-submit-btn::after {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.2), transparent);
            transform: skewX(-20deg);
            transition: 0.5s;
        }

        .reg-submit-btn:hover::after {
            left: 150%;
        }

        .reg-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        .reg-footer a {
            color: #60a5fa;
            text-decoration: none;
            font-weight: 600;
        }

        .reg-footer a:hover {
            text-decoration: underline;
        }

        /* Responsive: stack vertically on mobile */
        @media (max-width: 992px) {
            .reg-split-layout {
                flex-direction: column;
            }
            .reg-info-panel {
                padding: 100px 30px 40px;
            }
            .reg-form-panel {
                padding: 20px 30px 40px;
            }
        }

        @media (max-width: 576px) {
            .reg-field-row {
                grid-template-columns: 1fr;
            }
            .reg-headline {
                font-size: 26px;
            }
            .reg-form-card {
                padding: 30px 24px;
            }
            .reg-info-panel {
                padding: 90px 20px 30px;
            }
        }

        /* Additional styles for new fields */
        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 0px !important;
            margin-bottom: 4px !important;
        }

        .form-check-input {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .form-check-label {
            font-size: 14px;
            color: #64748b;
            cursor: pointer;
        }

        input[type="date"] {
            color: #475569;
        }

        input[type="date"]:invalid {
            color: #94a3b8;
        }

        /* Form Controls Enhancement */
        .form-group {
            margin-bottom: 4px !important;
        }
        
        .form-label {
            display: block;
            margin-bottom: 2px !important;
            font-size: 13px;
            font-weight: 600;
            color: #94a3b8 !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%;
            padding: 10px 14px !important;
            border-radius: 8px;
            background: rgba(15, 23, 42, 0.4) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #ffffff !important;
            font-size: 14px !important;
            height: 42px !important;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.2) !important;
            transition: all 0.3s ease !important;
        }

        .form-input::placeholder {
            color: #475569 !important;
        }

        .form-input:focus {
            outline: none !important;
            background: rgba(0, 0, 0, 0.4) !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15) !important;
        }

        /* Submit Button Enhancement */
        .btn-auth {
            width: 100%;
            padding: 16px !important;
            background: linear-gradient(135deg, #3b82f6, #6366f1) !important;
            color: white !important;
            border: none !important;
            border-radius: 12px !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s ease !important;
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5) !important;
            position: relative;
            overflow: hidden;
        }

        .btn-auth:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 15px 25px -10px rgba(59, 130, 246, 0.6) !important;
        }
        
        .btn-auth::after {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.2), transparent);
            transform: skewX(-20deg);
            transition: 0.5s;
        }
        
        .btn-auth:hover::after {
            left: 150%;
        }

        /* Error message styling */
        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        .form-input.error {
            border-color: #ef4444 !important;
        }

        .form-input.error+.error-message {
            display: block;
        }

        /* ========== PIN MODAL STYLES ========== */
        .pin-modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .pin-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .pin-modal {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            text-align: center;
            max-width: 420px;
            width: 90%;
            transform: scale(0.9) translateY(20px);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .pin-modal-overlay.active .pin-modal {
            transform: scale(1) translateY(0);
        }

        .pin-modal-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
            color: white;
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
        }

        .pin-modal-title {
            font-size: 22px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }

        .pin-modal-desc {
            font-size: 14px;
            color: #94a3b8;
            margin-bottom: 30px;
        }

        .pin-input-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .pin-box {
            width: 50px;
            height: 58px;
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
            border-color: #3b82f6;
            background: rgba(0, 0, 0, 0.4);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .pin-error {
            color: #f87171;
            font-size: 13px;
            min-height: 20px;
            margin-bottom: 10px;
        }

        .pin-modal-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .btn-pin-cancel {
            padding: 12px 28px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: transparent;
            color: #94a3b8;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 14px;
        }

        .btn-pin-cancel:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .btn-pin-confirm {
            padding: 12px 28px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
        }

        .btn-pin-confirm:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-pin-confirm:not(:disabled):hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -10px rgba(59, 130, 246, 0.6);
        }

        @media (max-width: 480px) {
            .pin-box {
                width: 42px;
                height: 50px;
                font-size: 20px;
            }
            .pin-input-group {
                gap: 6px;
            }
            .pin-modal {
                padding: 30px 20px;
            }
        }

        /* ============ TOAST NOTIFICATION STYLES ============ */
        #toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast-notification {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 12px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
            min-width: 300px;
            max-width: 400px;
            transform: translateX(120%);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
            color: white;
        }

        .toast-notification.show {
            transform: translateX(0);
        }

        .toast-notification::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
        }

        .toast-notification.success { border-left: 4px solid #10b981; }
        .toast-notification.success .toast-icon { color: #10b981; background: rgba(16, 185, 129, 0.1); }
        
        .toast-notification.error { border-left: 4px solid #ef4444; }
        .toast-notification.error .toast-icon { color: #ef4444; background: rgba(239, 68, 68, 0.1); }

        .toast-notification.warning { border-left: 4px solid #f59e0b; }
        .toast-notification.warning .toast-icon { color: #f59e0b; background: rgba(245, 158, 11, 0.1); }

        .toast-notification .toast-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .toast-notification .toast-content {
            flex: 1;
        }

        .toast-notification .toast-title {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .toast-notification .toast-message {
            font-size: 13px;
            color: #94a3b8;
            line-height: 1.4;
        }

        .toast-notification .toast-close {
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
        }

        .toast-notification .toast-close:hover {
            color: white;
        }

        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(255, 255, 255, 0.2);
            animation: progressShrink linear forwards;
        }
        
        @keyframes progressShrink {
            from { width: 100%; }
            to { width: 0%; }
        }
    </style>
@endsection
