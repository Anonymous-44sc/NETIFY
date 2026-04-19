@extends('layouts.app')

@section('title', 'Alat Lanjutan Jaringan - Netify')

@section('content')
<div class="advanced-tools-page">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-tools"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Alat Lanjutan</h1>
            <p class="cust-page-header-sub">Kontrol Penuh Konfigurasi Lanjutan Router Anda</p>
        </div>
    </div>

    <!-- MAIN GRID CONTAINER -->
    <div class="at-grid">
        
        <!-- SIDEBAR NAVIGATION -->
        <div class="at-sidebar">
            <button class="at-nav-btn active" onclick="switchTab('parental-control', this)">
                <i class="bi bi-shield-x"></i>
                <div class="at-nav-text">
                    <strong>Parental Control</strong>
                    <span>Filter akses dan waktu</span>
                </div>
            </button>

            <button class="at-nav-btn" onclick="switchTab('port-forwarding', this)">
                <i class="bi bi-arrow-left-right"></i>
                <div class="at-nav-text">
                    <strong>Port Forwarding</strong>
                    <span>Aturan traffic khusus</span>
                </div>
            </button>

            <button class="at-nav-btn" onclick="switchTab('qos-settings', this)">
                <i class="bi bi-activity"></i>
                <div class="at-nav-text">
                    <strong>QoS Settings</strong>
                    <span>Prioritas Bandwidth</span>
                </div>
            </button>
        </div>

        <!-- CONTENT AREA -->
        <div class="at-content-area">
            
            <!-- 1. PARENTAL CONTROL TAB -->
            <div id="parental-control" class="at-tab-pane active">
                <div class="at-pane-header">
                    <div class="at-pane-header-left">
                        <h2>Parental Control</h2>
                        <p>Batasi akses ke situs tertentu dan atur jadwal online anak.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" checked>
                        <span class="slider round"></span>
                    </label>
                </div>
                
                <div class="at-card mb-4">
                    <h3>Filter Situs Terlarang</h3>
                    <div class="at-input-group mt-3">
                        <input type="text" class="at-input" placeholder="Masukkan URL (ex: badsite.com)">
                        <button class="at-btn-primary"><i class="bi bi-plus"></i></button>
                    </div>
                    <div class="at-list mt-3">
                        <div class="at-list-item">
                            <span>casino-online.net</span>
                            <button class="at-btn-danger"><i class="bi bi-trash"></i></button>
                        </div>
                        <div class="at-list-item">
                            <span>malware-download.org</span>
                            <button class="at-btn-danger"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>
                </div>

                <div class="at-card">
                    <h3>Jadwal Istirahat (Waktu Offline)</h3>
                    <p class="text-muted small mb-3">Pilih jam dimana WiFi otomatis diblokir untuk perangkat anak.</p>
                    <div class="at-time-picker">
                        <div class="at-time-box">
                            <label>Mulai</label>
                            <input type="time" class="at-input w-100" value="22:00">
                        </div>
                        <div class="at-time-sep"><i class="bi bi-arrow-right"></i></div>
                        <div class="at-time-box">
                            <label>Selesai</label>
                            <input type="time" class="at-input w-100" value="06:00">
                        </div>
                    </div>
                    <button class="at-btn-primary w-100 mt-4" onclick="showToast('success', 'Berhasil', 'Aturan jadwal disimpan!')">Simpan Aturan</button>
                </div>
            </div>

            <!-- 2. PORT FORWARDING TAB -->
            <div id="port-forwarding" class="at-tab-pane">
                <div class="at-pane-header">
                    <div class="at-pane-header-left">
                        <h2>Port Forwarding</h2>
                        <p>Buka jalur khusus untuk aplikasi, game server, atau CCTV.</p>
                    </div>
                    <button class="at-btn-primary" onclick="showToast('info', 'Informasi', 'Formulir Tambah Port Terbuka')"><i class="bi bi-plus-lg"></i> Tambah Aturan</button>
                </div>

                <div class="at-table-responsive mt-3">
                    <table class="at-table">
                        <thead>
                            <tr>
                                <th>Nama Layanan</th>
                                <th>IP Internal</th>
                                <th>Protokol</th>
                                <th>P. Eksternal</th>
                                <th>P. Internal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Minecraft Server</td>
                                <td>192.168.1.100</td>
                                <td>TCP/UDP</td>
                                <td>25565</td>
                                <td>25565</td>
                                <td><span class="at-badge-active">Aktif</span></td>
                                <td><button class="at-btn-danger btn-sm"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>CCTV Camera 1</td>
                                <td>192.168.1.150</td>
                                <td>TCP</td>
                                <td>8080</td>
                                <td>80</td>
                                <td><span class="at-badge-active">Aktif</span></td>
                                <td><button class="at-btn-danger btn-sm"><i class="bi bi-trash"></i></button></td>
                            </tr>
                            <tr>
                                <td>Plex Media</td>
                                <td>192.168.1.105</td>
                                <td>TCP</td>
                                <td>32400</td>
                                <td>32400</td>
                                <td><span class="at-badge-inactive">Mati</span></td>
                                <td><button class="at-btn-danger btn-sm"><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. QoS SETTINGS TAB -->
            <div id="qos-settings" class="at-tab-pane">
                <div class="at-pane-header">
                    <div class="at-pane-header-left">
                        <h2>Quality of Service (QoS)</h2>
                        <p>Prioritaskan jenis trafik jaringan agar tidak ada yang lag saat bandwidth padat.</p>
                    </div>
                </div>

                <div class="at-card mb-4" style="background: rgba(99, 102, 241, 0.1); border-color: rgba(99, 102, 241, 0.2);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="mb-0"><i class="bi bi-joystick text-primary me-2"></i> Mode Auto-Gaming</h3>
                        <label class="switch">
                            <input type="checkbox" checked>
                            <span class="slider round"></span>
                        </label>
                    </div>
                    <p class="text-muted small m-0">Secara otomatis akan mengalokasikan ping terbaik dan bandwidth tinggi setiap kali sistem mendeteksi paket data game online (Valorant, MLBB, PUBG, dll).</p>
                </div>

                <div class="at-card">
                    <h3 class="mb-3">Prioritas Kategori Manual</h3>
                    
                    <div class="at-qos-item mt-3">
                        <div class="at-qos-label">
                            <i class="bi bi-camera-video me-2"></i> Streaming Video (Netflix, YouTube)
                            <span class="at-qos-val" id="qosVal1">Tinggi</span>
                        </div>
                        <input type="range" class="at-slider" min="1" max="3" value="3" oninput="updateQosText(this, 'qosVal1')">
                    </div>

                    <div class="at-qos-item">
                        <div class="at-qos-label">
                            <i class="bi bi-mic me-2"></i> VoIP / Meeting (Zoom, WA Call)
                            <span class="at-qos-val" id="qosVal2">Tinggi</span>
                        </div>
                        <input type="range" class="at-slider" min="1" max="3" value="3" oninput="updateQosText(this, 'qosVal2')">
                    </div>

                    <div class="at-qos-item">
                        <div class="at-qos-label">
                            <i class="bi bi-cloud-arrow-down me-2"></i> File Download (Torrent, Updates)
                            <span class="at-qos-val" id="qosVal3">Rendah</span>
                        </div>
                        <input type="range" class="at-slider" min="1" max="3" value="1" oninput="updateQosText(this, 'qosVal3')">
                    </div>

                    <button class="at-btn-primary w-100 mt-4" onclick="showToast('success', 'Berhasil', 'Profil QoS berhasil diterapkan!')">Simpan Profil QoS</button>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* ADVANCED TOOLS PAGE STYLING */
    .advanced-tools-page {
        width: 100%;
        padding: 0 0 20px 50px;
        min-height: 80vh;
    }

    .at-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 30px;
        margin-top: 20px;
        align-items: start;
    }

    /* Tabs / Sidebar */
    .at-sidebar {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .at-nav-btn {
        background: rgba(30, 41, 59, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        text-align: left;
        cursor: pointer;
        transition: all 0.3s ease;
        color: white;
    }

    .at-nav-btn:hover {
        background: rgba(30, 41, 59, 0.8);
        border-color: rgba(99, 102, 241, 0.2);
        transform: translateX(5px);
    }

    .at-nav-btn.active {
        background: linear-gradient(145deg, rgba(99, 102, 241, 0.15), rgba(79, 156, 255, 0.2));
        border-color: rgba(99, 102, 241, 0.4);
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.1);
    }

    .at-nav-btn i {
        font-size: 28px;
        color: #64748b;
        transition: color 0.3s ease;
    }
    .at-nav-btn.active i { color: #818cf8; filter: drop-shadow(0 0 8px rgba(129, 140, 248, 0.5)); }

    .at-nav-text strong {
        display: block;
        font-size: 16px;
        color: #f1f5f9;
        margin-bottom: 4px;
        font-weight: 600;
    }
    .at-nav-text span {
        display: block;
        font-size: 13px;
        color: #94a3b8;
    }

    /* Content Area */
    .at-content-area {
        background: rgba(15, 23, 42, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 30px;
        min-height: 500px;
    }

    .at-tab-pane {
        display: none;
        animation: fadeInAt 0.4s ease forwards;
    }
    .at-tab-pane.active {
        display: block;
    }

    @keyframes fadeInAt {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .at-pane-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
    }
    .at-pane-header h2 { font-size: 24px; font-weight: 700; margin-bottom: 8px; color: #fff; }
    .at-pane-header p { color: #94a3b8; font-size: 14px; margin: 0; }

    /* Forms & Cards */
    .at-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 16px;
        padding: 24px;
    }
    .at-card h3 { font-size: 16px; color: #f8fafc; font-weight: 600; margin-bottom: 15px; }

    .at-input-group { display: flex; gap: 10px; }
    .at-input {
        flex: 1;
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        padding: 12px 16px;
        border-radius: 10px;
        transition: all 0.3s;
    }
    .at-input:focus { outline: none; border-color: #6366f1; background: rgba(0,0,0,0.4); }

    .at-btn-primary {
        background: linear-gradient(135deg, #4f9cff, #8b5cf6);
        border: none; color: white; padding: 12px 24px;
        border-radius: 10px; font-weight: 600; cursor: pointer;
        transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; justify-content: center;
    }
    .at-btn-primary:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3); }

    .at-btn-danger {
        background: rgba(239, 68, 68, 0.1); color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.2);
        width: 38px; height: 38px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s;
    }
    .at-btn-danger:hover { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }

    /* Lists */
    .at-list { display: flex; flex-direction: column; gap: 10px; }
    .at-list-item {
        display: flex; justify-content: space-between; align-items: center;
        background: rgba(0, 0, 0, 0.15); padding: 12px 16px;
        border-radius: 10px; border-left: 3px solid #6366f1;
    }
    .at-list-item span { color: #cbd5e1; font-size: 14px; }

    /* Time Picker */
    .at-time-picker { display: flex; align-items: center; gap: 20px; }
    .at-time-box { flex: 1; }
    .at-time-box label { display: block; font-size: 12px; color: #94a3b8; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1px; }
    .at-time-sep { color: #64748b; font-size: 20px; padding-top: 20px; }

    /* Table */
    .at-table-responsive { overflow-x: auto; }
    .at-table { width: 100%; border-collapse: collapse; }
    .at-table th { text-align: left; padding: 15px; color: #94a3b8; font-size: 12px; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .at-table td { padding: 15px; color: #e2e8f0; font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.03); vertical-align: middle; }
    .at-table tr:hover td { background: rgba(255,255,255,0.02); }
    
    .at-badge-active { background: rgba(16, 185, 129, 0.15); color: #34d399; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .at-badge-inactive { background: rgba(255, 255, 255, 0.05); color: #94a3b8; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }

    /* QoS Slider */
    .at-qos-item { margin-bottom: 25px; }
    .at-qos-label { display: flex; justify-content: space-between; font-size: 14px; color: #cbd5e1; margin-bottom: 10px; }
    .at-qos-val { font-weight: 700; color: #818cf8; }
    
    .at-slider {
        -webkit-appearance: none;
        width: 100%;
        height: 6px;
        border-radius: 3px;
        background: rgba(255, 255, 255, 0.1);
        outline: none;
    }
    .at-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #8b5cf6;
        cursor: pointer;
        box-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
        transition: transform 0.1s;
    }
    .at-slider::-webkit-slider-thumb:hover { transform: scale(1.2); }

    /* Switch */
    .switch { position: relative; display: inline-block; width: 50px; height: 26px; }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(255, 255, 255, 0.1); transition: .4s; border-radius: 34px; }
    .slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
    input:checked + .slider { background-color: #10b981; }
    input:checked + .slider:before { transform: translateX(24px); }

    @media (max-width: 900px) {
        .at-grid { grid-template-columns: 1fr; }
        .at-sidebar { flex-direction: row; overflow-x: auto; padding-bottom: 10px; }
        .at-nav-btn { flex: 1; min-width: 200px; }
    }
</style>

<script>
    function switchTab(tabId, btnElement) {
        // Remove active class from all buttons and panes
        document.querySelectorAll('.at-nav-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.at-tab-pane').forEach(pane => pane.classList.remove('active'));
        
        // Add active class to clicked button and target pane
        btnElement.classList.add('active');
        document.getElementById(tabId).classList.add('active');
    }

    function updateQosText(sliderElement, valId) {
        const valSpan = document.getElementById(valId);
        const val = parseInt(sliderElement.value);
        if(val === 1) { valSpan.textContent = 'Rendah'; valSpan.style.color = '#94a3b8'; }
        else if(val === 2) { valSpan.textContent = 'Menengah'; valSpan.style.color = '#4f9cff'; }
        else { valSpan.textContent = 'Tinggi'; valSpan.style.color = '#818cf8'; }
    }
</script>
@endsection
