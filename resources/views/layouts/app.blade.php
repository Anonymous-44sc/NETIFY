<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Netify | @yield('title')</title>

    {{-- CSS --}}
    <link rel="website icon" type="png" href="{{ asset('img/Netify-logo-white.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    <link rel="stylesheet" href="{{ asset('css/futuristic.css') }}">
</head>

<body>
    <!-- ════════ GLOBAL LOADING SCREEN ════════ -->
    <div id="netify-global-loader">
        <div class="loader-content">
            <img src="{{ asset('img/Netify-logo-white.png') }}" alt="Netify Logo" class="loader-logo">
            <div class="loader-text">LOADING...</div>
            <div class="loader-bar-wrap">
                <div class="loader-bar"></div>
            </div>
        </div>
    </div>
    
    <style>
        #netify-global-loader {
            position: fixed;
            inset: 0;
            background: #020617; /* Deepest blue/black */
            z-index: 9999999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }
        
        #netify-global-loader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .loader-logo {
            width: 80px;
            animation: pulseLogo 1.5s ease-in-out infinite alternate;
        }

        .loader-text {
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 4px;
            margin-left: 4px;
            font-family: 'Inter', sans-serif;
            animation: pulseLogo 1.5s ease-in-out infinite alternate;
        }

        .loader-bar-wrap {
            width: 140px;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            position: relative;
            overflow: hidden;
        }

        .loader-bar {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 0%;
            background: linear-gradient(90deg, #4f9cff, #8b5cf6);
            border-radius: 4px;
            transition: width 0.6s cubic-bezier(0.65, 0, 0.35, 1);
        }

        @keyframes pulseLogo {
            0% { transform: scale(0.95); opacity: 0.8; }
            100% { transform: scale(1.05); opacity: 1; text-shadow: 0 0 15px rgba(139,92,246,0.5); }
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loader = document.getElementById('netify-global-loader');
            
            // Show loader on links that change the page (not hashes, not blank targets, not downloads)
            document.addEventListener('click', (e) => {
                const target = e.target.closest('a');
                if (target && target.href && !target.hasAttribute('download') && target.target !== '_blank') {
                    const url = new URL(target.href);
                    // If it's on the same origin and not just a hash change
                    if (url.origin === window.location.origin) {
                        if (url.pathname !== window.location.pathname || url.search !== window.location.search) {
                            loader.classList.remove('hidden');
                        }
                    }
                }
            });

            // Handle browser navigation
            window.addEventListener('beforeunload', () => {
                loader.classList.remove('hidden');
                document.querySelector('.loader-bar').style.width = '60%';
                setTimeout(() => { document.querySelector('.loader-bar').style.width = '90%'; }, 500);
            });
            
            // Initial Load animation
            setTimeout(() => {
                const lb = document.querySelector('.loader-bar');
                if(lb && lb.style.width === '') lb.style.width = '30%';
            }, 10);
            
            // Check translation cookie
            function getCookieVal(name) {
                const arr = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
                return arr ? arr[2] : null;
            }
            
            const transCookie = getCookieVal('googtrans');
            const hasTranslation = transCookie && transCookie !== '/id/id' && transCookie.length > 5;
            
            window.addEventListener('load', () => {
                const lb = document.querySelector('.loader-bar');
                if (lb) lb.style.width = '70%';
                
                if (hasTranslation) {
                    // Give google translate time to parse first, to prevent snapping
                    let checkCt = 0;
                    const gtInterval = setInterval(() => {
                        checkCt++;
                        // If HTML class gets translated OR timeout 1.2s
                        if (document.documentElement.classList.contains('translated-ltr') || checkCt > 12) {
                            clearInterval(gtInterval);
                            if(lb) lb.style.width = '100%';
                            setTimeout(() => loader.classList.add('hidden'), 250);
                        }
                    }, 100);
                } else {
                    // No translation expected, hide as normal
                    if (lb) lb.style.width = '100%';
                    setTimeout(() => loader.classList.add('hidden'), 250);
                }
            });
        });
    </script>

    <div id="scroll-bg"></div>


    
    {{-- NAVBAR (hidden on customer pages — sidebar replaces it) --}}
    @auth
        @if(Auth::user()->role == 'customer' && Str::startsWith(Route::currentRouteName(), 'customer.'))
            {{-- No navbar for customer pages --}}
        @else
            @include('components.nav')
        @endif
    @else
        @include('components.nav')
    @endauth

    {{-- CUSTOMER SIDEBAR --}}
    @auth
        @if(Auth::user()->role == 'customer' && Str::startsWith(Route::currentRouteName(), 'customer.'))
            @include('components.customer-sidebar')
        @endif
    @endauth

    @auth
        @if(Auth::user()->role == 'customer' && Str::startsWith(Route::currentRouteName(), 'customer.'))
            <main class="has-customer-sidebar">
        @else
            <main style="padding-top: 70px;">
        @endif
    @else
        <main style="padding-top: 70px;">
    @endauth
        {{-- EMAIL VERIFICATION BANNER --}}
        @auth
            @if(auth()->user()->role === 'customer' && is_null(auth()->user()->email_verified_at))
                <div class="email-verify-banner">
                    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope-exclamation"></i>
                            <span>Hai! Email Anda belum diverifikasi. Yuk, verifikasi email untuk keamanan akun Anda 😊</span>
                        </div>
                        <a href="{{ route('customer.verify.show') }}" class="verify-btn">
                            <i class="bi bi-shield-check"></i> Verifikasi Sekarang
                        </a>
                    </div>
                </div>
                <style>
                    .email-verify-banner {
                        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(234, 88, 12, 0.15));
                        border: 1px solid rgba(245, 158, 11, 0.3);
                        border-radius: 12px;
                        padding: 10px 20px;
                        color: #fbbf24;
                        font-size: 13px;
                        animation: bannerPulse 3s ease-in-out infinite;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 16px;
                        backdrop-filter: blur(10px);
                        margin: 16px 50px 0; /* Add top and side margins to float it */
                    }
                    @media (max-width: 991px) {
                        .email-verify-banner {
                            margin: 16px 20px 0;
                            flex-direction: column;
                            align-items: flex-start;
                            gap: 10px;
                        }
                    }
                    @keyframes bannerPulse {
                        0%, 100% { background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(234, 88, 12, 0.15)); }
                        50% { background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(234, 88, 12, 0.2)); }
                    }
                    .email-verify-banner .container {
                        max-width: 100%;
                        padding: 0;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 16px;
                        width: 100%;
                    }
                    .email-verify-banner i { font-size: 16px; min-width: 16px;}
                    .verify-btn {
                        background: rgba(245, 158, 11, 0.2);
                        border: 1px solid rgba(245, 158, 11, 0.4);
                        color: #fbbf24;
                        padding: 6px 14px;
                        border-radius: 8px;
                        font-size: 12px;
                        font-weight: 600;
                        text-decoration: none;
                        transition: all 0.3s;
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        white-space: nowrap;
                    }
                    .verify-btn:hover {
                        background: rgba(245, 158, 11, 0.3);
                        color: #fcd34d;
                        transform: translateY(-1px);
                    }
                </style>
            @endif
        @endauth
        @yield('content')
    </main>

    {{-- FOOTER --}}
    {{-- FOOTER (hidden on customer pages) --}}
    @auth
        @if(Auth::user()->role == 'customer' && Str::startsWith(Route::currentRouteName(), 'customer.'))
            {{-- No footer for customer pages --}}
        @else
            @include('components.footer')
        @endif
    @else
        @include('components.footer')
    @endauth

    <!-- Toast Notification Container -->
    <div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px;"></div>
    
    <style>
        /* Professional Toast Notification Styling */
        .toast-notification {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(30, 41, 59, 0.9));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(59, 130, 246, 0.2);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(59, 130, 246, 0.1);
            min-width: 320px;
            max-width: 450px;
            transform: translateX(120%);
            animation: slideIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55) forwards;
            position: relative;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
        }
        
        .toast-notification::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--toast-accent, #3b82f6);
        }
        
        .toast-notification.success { --toast-accent: #10b981; }
        .toast-notification.error { --toast-accent: #ef4444; }
        .toast-notification.warning { --toast-accent: #f59e0b; }
        .toast-notification.info { --toast-accent: #3b82f6; }
        
        .toast-notification .toast-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            background: linear-gradient(135deg, var(--toast-accent), transparent);
            color: white;
            flex-shrink: 0;
        }
        
        .toast-notification .toast-content {
            flex: 1;
        }
        
        .toast-notification .toast-title {
            font-weight: 600;
            color: #f1f5f9;
            font-size: 14px;
            margin-bottom: 2px;
        }
        
        .toast-notification .toast-message {
            color: #94a3b8;
            font-size: 13px;
        }
        
        .toast-notification .toast-close {
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
            transition: color 0.2s;
            font-size: 18px;
        }
        
        .toast-notification .toast-close:hover {
            color: #f1f5f9;
        }
        
        .toast-notification .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: var(--toast-accent);
            animation: progressShrink 6s linear forwards;
        }
        
        @keyframes slideIn {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(120%); opacity: 0; }
        }
        
        @keyframes progressShrink {
            from { width: 100%; }
            to { width: 0%; }
        }
        
        @keyframes bounceOutRight {
            0% {
                transform: translateX(0);
                opacity: 1;
            }
            20% {
                opacity: 1;
                transform: translateX(-20px) scale(0.95); /* Sedikit mundur (bounce) */
            }
            100% {
                opacity: 0;
                transform: translateX(2000px) scale(0.8); /* Terlempar jauh ke kanan mengecil */
            }
        }

        .toast-notification.bouncing-out {
            animation: bounceOutRight 2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards !important;
        }
    </style>
    
    <script>
        // Global Toast Function
        function showToast(type, title, message, duration = 6000) {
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
                <button class="toast-close" onclick="event.stopPropagation(); removeToast(this.parentElement, false)">
                    <i class="bi bi-x"></i>
                </button>
                <div class="toast-progress" style="animation-duration: ${duration}ms;"></div>
            `;
            
            toast.onclick = function() { removeToast(this, true); };
            container.appendChild(toast);
            
            setTimeout(() => removeToast(toast), duration);
        }
        
        function removeToast(toast, clicked = false) {
            if (toast && toast.parentElement) {
                if (clicked) {
                    toast.classList.add('bouncing-out');
                    setTimeout(() => toast.remove(), 2000); // Wait for the 2s bounceOutRight animation to finish
                } else {
                    toast.classList.add('bouncing-out');
                    setTimeout(() => toast.remove(), 2000);
                }
            }
        }
        
        // Auto-show PHP session flash messages
        @if(session('success'))
            showToast('success', 'Berhasil!', '{{ session('success') }}');
        @endif
        @if(session('password_success'))
            showToast('success', 'Keamanan Diperbarui', '{{ session('password_success') }}');
        @endif
        @if(session('pin_success'))
            showToast('success', 'PIN Diperbarui', '{{ session('pin_success') }}');
        @endif
        @if(session('error'))
            showToast('error', 'Kesalahan!', '{{ session('error') }}');
        @endif
        @if(session('pin_error'))
            showToast('error', 'Gagal!', '{{ session('pin_error') }}');
        @endif
        @if(session('warning'))
            showToast('warning', 'Peringatan!', '{{ session('warning') }}');
        @endif
        @if(session('info'))
            showToast('info', 'Info', '{{ session('info') }}');
        @endif
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Generic Confirm Action (replaces confirmDelete)
        function confirmAction(event, defaultTitle = 'Apakah Anda yakin?', defaultText = 'Tindakan ini tidak dapat dibatalkan.', defaultIcon = 'warning') {
            event.preventDefault(); // Stop default form submit or link navigation
            
            // Find the element that triggered the event (Form or Link)
            let target = event.target;
            
            // If checking onsubmit (form), target is the form.
            // If checking onclick (link/button), we might be on an icon inside the link
            while (target && target.tagName !== 'FORM' && target.tagName !== 'A' && target.tagName !== 'BUTTON') {
                target = target.parentElement;
            }
            
            if (!target) return; // Safety check

            // Get custom messages from data attributes
            const title = target.getAttribute('data-confirm-title') || defaultTitle;
            const text = target.getAttribute('data-confirm-text') || defaultText;
            const icon = target.getAttribute('data-confirm-icon') || defaultIcon;
            const confirmButtonText = target.getAttribute('data-confirm-button') || 'Ya, Lanjutkan!';
            const cancelButtonText = target.getAttribute('data-cancel-button') || 'Batal';
            const confirmColor = target.getAttribute('data-confirm-color') || '#e11d48'; // Default Red

            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                background: '#0f172a',
                color: '#e2e8f0',
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#475569',
                confirmButtonText: confirmButtonText,
                cancelButtonText: cancelButtonText,
                reverseButtons: true,
                focusCancel: true,
                showClass: { popup: 'animate__animated animate__bounceIn' },
                hideClass: { popup: 'animate__animated animate__fadeOut' },
                customClass: { popup: 'swal2-bounce-custom' }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (target.tagName === 'FORM') {
                        target.submit();
                    } else if (target.tagName === 'A') {
                        window.location.href = target.href;
                    }
                    // For buttons that are not submit buttons, we might need custom logic, but usually we wrap in form.
                }
            });
            
            return false; // Ensure return false for onsubmit="return confirmAction()"
        }

        // Backward compatibility for existing confirmDelete calls
        function confirmDelete(event) {
            return confirmAction(event, 'Hapus Item?', 'Tindakan ini tidak dapat dibatalkan.', 'warning');
        }
    </script>
    <script src="{{ asset('js/futuristic.js') }}"></script>

    {{-- SIDEBAR TOGGLE (customer) --}}
    @auth
        @if(Auth::user()->role == 'customer' && Str::startsWith(Route::currentRouteName(), 'customer.'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toggle = document.getElementById('csbToggle');
                const sidebar = document.getElementById('csbSidebar');
                const overlay = document.getElementById('csbOverlay');

                if (toggle && sidebar && overlay) {
                    toggle.addEventListener('click', function() {
                        sidebar.classList.toggle('open');
                        overlay.classList.toggle('active');
                    });

                    overlay.addEventListener('click', function() {
                        sidebar.classList.remove('open');
                        overlay.classList.remove('active');
                    });
                }
            });
        </script>
        @endif
    @endauth

    <!-- Bootstrap JS for Interactive Components (Dropdown, Modal, Accordion) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ════════ GOOGLE TRANSLATE & LANGUAGE LOGIC ════════ -->
    <div id="google_translate_element" style="display:none;"></div>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({pageLanguage: 'id', autoDisplay: false}, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
        /* Hide the google translate top bar & elements */
        .skiptranslate > iframe.skiptranslate { display: none !important; visibility: hidden !important; }
        body { top: 0px !important; }
        #goog-gt-tt { display: none !important; box-shadow: none !important; }
        
        /* Remove translated text hover effects & highlights completely */
        .goog-text-highlight { 
            background-color: transparent !important; 
            box-shadow: none !important; 
            border: none !important; 
            outline: none !important;
        }
        
        /* Target Google's font tag wrapper */
        font[style] { 
            background-color: transparent !important;
            box-shadow: none !important;
            border: none !important;
            outline: none !important;
        }
        
        /* Ensure no hover artifacts */
        font:hover, .goog-text-highlight:hover {
            background-color: transparent !important;
            box-shadow: none !important;
            border: none !important;
            outline: none !important;
        }
    </style>

    <script>
        // Language Toggle Logic for UI
        document.addEventListener('DOMContentLoaded', function() {
            const langWrap = document.querySelector('.lang-wrap');
            const langTrigger = document.querySelector('.lang-trigger');
            if (langTrigger) {
                langTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const menu = langWrap.querySelector('.lang-dropdown-menu');
                    if (menu) menu.classList.toggle('active');
                    const profileDropdown = document.querySelector('.profile-dropdown:not(.lang-wrap)');
                    if (profileDropdown) profileDropdown.classList.remove('active');
                    const notifBell = document.querySelector('.notif-bell-wrap');
                    if (notifBell) notifBell.classList.remove('active');
                });
            }

            // Clean up other dropdowns logic handled in nav.blade.php but this is a global fallback
            document.addEventListener('click', function(e) {
                if (langWrap && !langWrap.contains(e.target)) {
                    const menu = langWrap.querySelector('.lang-dropdown-menu');
                    if (menu) menu.classList.remove('active');
                }
            });
        });

        // Initialize UI from localStorage
        const savedLang = localStorage.getItem('netify_lang_code');
        const savedFlag = localStorage.getItem('netify_lang_flag');
        const savedLabel = localStorage.getItem('netify_lang_label');
        
        if (savedLang && savedFlag && savedLabel && savedLang !== 'id') {
            const flagEls = document.querySelectorAll('.current-flag');
            const labelEls = document.querySelectorAll('.current-lang');
            flagEls.forEach(el => el.src = 'https://flagcdn.com/w40/' + savedFlag + '.png');
            labelEls.forEach(el => el.textContent = savedLabel);
        } else if (!savedLang || savedLang === 'id') {
            setCookie('googtrans', '', -1);
            setCookie('googtrans', '', -1, '.localhost');
        }

        function setCookie(name, value, days, domain) {
            var expires = "";
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            var domainStr = domain ? "; domain=" + domain : "";
            document.cookie = name + "=" + (value || "") + expires + "; path=/" + domainStr;
        }

        window.setLanguage = function(langCode, flag, label) {
            const loader = document.getElementById('netify-global-loader');
            const loaderBar = document.querySelector('.loader-bar');
            if (loader) {
                loader.classList.remove('hidden');
                if (loaderBar) loaderBar.style.width = '20%';
            }

            if (langCode === 'id') {
                setCookie('googtrans', '', -1);
                setCookie('googtrans', '', -1, '.localhost');
                setCookie('googtrans', '', -1, window.location.hostname);
                localStorage.setItem('netify_lang_code', 'id');
                localStorage.setItem('netify_lang_flag', 'id');
                localStorage.setItem('netify_lang_label', 'ID');
                
                if (loaderBar) loaderBar.style.width = '70%';
                // Untuk kembali ke base language (ID), lebih aman full-reload agar DOM bersih.
                setTimeout(() => window.location.reload(), 300);
            } else {
                setCookie('googtrans', '/id/' + langCode, 1);
                setCookie('googtrans', '/id/' + langCode, 1, '.localhost');
                setCookie('googtrans', '/id/' + langCode, 1, window.location.hostname);
                localStorage.setItem('netify_lang_code', langCode);
                localStorage.setItem('netify_lang_flag', flag);
                localStorage.setItem('netify_lang_label', label);
                
                // Live Inline Translation Trigger (No Reload)
                const gtCombo = document.querySelector('.goog-te-combo');
                if (gtCombo) {
                    gtCombo.value = langCode;
                    gtCombo.dispatchEvent(new Event('change'));
                    
                    if (loaderBar) loaderBar.style.width = '80%';
                    
                    // Wait for translation to apply
                    let checkCt = 0;
                    const gtInterval = setInterval(() => {
                        checkCt++;
                        // Usually body translates. Check for google-specific elements.
                        if (document.documentElement.classList.contains('translated-ltr') || checkCt > 25) {
                            clearInterval(gtInterval);
                            if (loaderBar) loaderBar.style.width = '100%';
                            setTimeout(() => loader.classList.add('hidden'), 400);
                            
                            // Visual Update (Label/Flag)
                            const flagEls = document.querySelectorAll('.current-flag');
                            const labelEls = document.querySelectorAll('.current-lang');
                            flagEls.forEach(el => el.src = 'https://flagcdn.com/w40/' + flag + '.png');
                            labelEls.forEach(el => el.textContent = label);
                        }
                    }, 100);
                } else {
                    // Fallback jika API belum load
                    window.location.reload();
                }
            }
        }
    </script>
</body>
</html>
