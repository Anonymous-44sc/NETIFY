@extends('layouts.app')

@section('title', 'Pengaturan Jaringan - Netify')

@section('content')
<div class="customer-settings">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-router"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Pengaturan Jaringan</h1>
            <p class="cust-page-header-sub">Konfigurasi WiFi dan keamanan jaringan Anda</p>
        </div>
    </div>

    <div class="settings-grid">
        <!-- WIFI CONFIGURATION -->
        <div class="settings-card">
            <div class="card-header">
                <h3><i class="bi bi-wifi"></i> Konfigurasi WiFi Utama</h3>
            </div>
            <form action="#" method="POST" onsubmit="event.preventDefault(); confirmAction('Konfigurasi WiFi Utama', 'Pengaturan WiFi diperbarui!');">
                <div class="form-group">
                    <label>Nama WiFi (SSID)</label>
                    <input type="text" class="form-control" value="Netify_Home_5G" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="password-input">
                        <input type="password" class="form-control" value="supersecret123" id="wifiPass" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword('wifiPass')">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Frekuensi</label>
                    <select class="form-control">
                        <option>Dual Band (2.4GHz & 5GHz)</option>
                        <option>2.4GHz Only</option>
                        <option>5GHz Only</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Keamanan</label>
                    <select class="form-control">
                        <option>WPA2-PSK (Recommended)</option>
                        <option>WPA3-SAE</option>
                        <option>WPA/WPA2-PSK</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary w-100">Simpan Perubahan</button>
            </form>
        </div>

        <!-- GUEST NETWORK -->
        <div class="settings-card">
            <div class="card-header">
                <h3><i class="bi bi-people"></i> Jaringan Tamu</h3>
                <label class="switch">
                    <input type="checkbox" checked>
                    <span class="slider round"></span>
                </label>
            </div>
            <form action="#" method="POST" class="guest-settings" onsubmit="event.preventDefault(); confirmAction('Jaringan Tamu', 'Pengaturan Jaringan Tamu diperbarui!');">
                <div class="form-group">
                    <label>Nama WiFi Tamu</label>
                    <input type="text" class="form-control" value="Netify_Guest">
                </div>
                <div class="form-group">
                    <label>Password Tamu</label>
                    <div class="password-input">
                        <input type="password" class="form-control" value="guest1234" id="guestPass">
                        <button type="button" class="toggle-pass" onclick="togglePassword('guestPass')">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Durasi Akses</label>
                    <select class="form-control">
                        <option>Selalu Aktif</option>
                        <option>1 Jam</option>
                        <option>4 Jam</option>
                        <option>1 Hari</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary w-100 mt-2">Update Jaringan Tamu</button>
            </form>
        </div>


    </div>
</div>

<style>
    .customer-settings {
        width: 100%;
        padding: 0 0 20px 50px;
    }



    .settings-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }

    @media (max-width: 768px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
    }

    .settings-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 25px;
        display: flex;
        flex-direction: column;
    }

    .settings-card.full-width {
        grid-column: 1 / -1;
    }

    .settings-card form,
    .guest-settings {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        justify-content: space-between;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .card-header h3 {
        color: white;
        font-size: 18px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #9ca3af;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 12px 15px;
        color: white;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #4f9cff;
        background: rgba(79, 156, 255, 0.05);
    }

    .password-input {
        position: relative;
    }

    .toggle-pass {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
    }

    /* Switch Toggle */
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(255, 255, 255, 0.1);
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
    }

    input:checked + .slider {
        background-color: #10b981;
    }

    input:checked + .slider:before {
        transform: translateX(24px);
    }

    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }

    .tools-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    @media (max-width: 768px) {
        .tools-grid {
            grid-template-columns: 1fr;
        }
    }

    .tool-item {
        background: rgba(255, 255, 255, 0.02);
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        transition: all 0.3s;
    }

    .tool-item:hover {
        background: rgba(255, 255, 255, 0.05);
        transform: translateY(-5px);
    }

    .tool-icon {
        width: 50px;
        height: 50px;
        background: rgba(79, 156, 255, 0.1);
        color: #4f9cff;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 15px;
    }

    .tool-info h4 {
        color: white;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .tool-info p {
        color: #9ca3af;
        font-size: 13px;
        margin-bottom: 15px;
        height: 40px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #4f9cff, #8b5cf6);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s;
        margin-top: auto;
    }

    .btn-primary:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    .btn-outline.small {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-outline.small:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
    }
</style>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = input.nextElementSibling.querySelector('i');
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }

    function showSuccess(message) {
        showToast('success', 'Status Jaringan', message);
    }

    function confirmAction(title, successMessage) {
        Swal.fire({
            title: 'Simpan Perubahan?',
            text: `Anda akan menyimpan perubahan untuk ${title}.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal',
            background: 'rgba(15, 23, 42, 0.95)',
            color: '#f8fafc',
            backdrop: 'rgba(0, 0, 0, 0.6)',
            customClass: {
                popup: 'border border-gray-700 rounded-3xl',
            }
        }).then((result) => {
            if (result.isConfirmed) {
                showSuccess(successMessage);
            }
        });
    }
</script>
@endsection
