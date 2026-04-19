<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Dashboard') | Netify Admin</title>

    {{-- CSS --}}
    <link rel="website icon" type="png" href="img/Netify-logo-white.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    @vite('resources/css/admin-dashboard.css')
    
    {{-- Chart.js untuk grafik --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @stack('styles')
</head>

<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        @include('admin.layout.sidebar')

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Header -->
            @include('admin.layout.header')

            <!-- Content -->
            <div class="admin-content">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Mobile Menu Toggle -->
    <button class="btn btn-primary d-lg-none position-fixed bottom-3 end-3 rounded-circle shadow-lg" 
            style="width: 56px; height: 56px; z-index: 40;" 
            onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('.admin-sidebar');
            sidebar.classList.toggle('active');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.admin-sidebar');
            const mobileToggle = document.querySelector('.btn-primary.position-fixed');
            
            if (window.innerWidth <= 768 && 
                sidebar.classList.contains('active') && 
                !sidebar.contains(e.target) && 
                !mobileToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    </script>
    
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
        @if(session('error'))
            showToast('error', 'Kesalahan!', '{{ session('error') }}');
        @endif
        @if(session('warning'))
            showToast('warning', 'Peringatan!', '{{ session('warning') }}');
        @endif
        @if(session('info'))
            showToast('info', 'Info', '{{ session('info') }}');
        @endif
    </script>
    
    @stack('scripts')

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Generic Confirm Action (replaces confirmDelete)
        function confirmAction(event, defaultTitle = 'Apakah Anda yakin?', defaultText = 'Tindakan ini tidak dapat dibatalkan.', defaultIcon = 'warning') {
            event.preventDefault();
            
            let target = event.target;
            while (target && target.tagName !== 'FORM' && target.tagName !== 'A' && target.tagName !== 'BUTTON') {
                target = target.parentElement;
            }
            
            if (!target) return;

            const title = target.getAttribute('data-confirm-title') || defaultTitle;
            const text = target.getAttribute('data-confirm-text') || defaultText;
            const icon = target.getAttribute('data-confirm-icon') || defaultIcon;
            const confirmButtonText = target.getAttribute('data-confirm-button') || 'Ya, Lanjutkan!';
            const cancelButtonText = target.getAttribute('data-cancel-button') || 'Batal';
            const confirmColor = target.getAttribute('data-confirm-color') || '#e11d48';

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
                }
            });
            return false;
        }

        function confirmDelete(event) {
            // Check if there is specific data attribute even on the form calling this
            let target = event.target;
             while (target && target.tagName !== 'FORM') {
                target = target.parentElement;
            }
            const title = target ? target.getAttribute('data-confirm-title') || 'Hapus Item?' : 'Hapus Item?';
            const text = target ? target.getAttribute('data-confirm-text') || 'Tindakan ini tidak dapat dibatalkan.' : 'Tindakan ini tidak dapat dibatalkan.';
            
            return confirmAction(event, title, text, 'warning');
        }
    </script>
</body>

</html>
