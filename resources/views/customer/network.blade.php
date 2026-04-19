@extends('layouts.app')

@section('title', 'Network Monitoring - Netify Customer')

@section('content')
    <div class="network-monitoring">
        <!-- HEADER SECTION -->
        <div class="monitoring-header">
            <!-- Decorative orbs -->
            <div class="header-orb header-orb-1"></div>
            <div class="header-orb header-orb-2"></div>

            <div class="header-content">
                <!-- Live pill -->
                <div class="header-live-pill">
                    <span class="live-dot"></span>
                    LIVE MONITORING
                </div>

                <!-- Title with animated icon -->
                <div class="header-title-row">
                    <div class="header-icon-wrap">
                        <div class="header-icon-ring"></div>
                        <i class="bi bi-activity"></i>
                    </div>
                    <h1>Monitoring Jaringan</h1>
                </div>

                <p class="header-subtitle">Kesehatan jaringan dan metrik performa real-time</p>

                @if ($activeService)
                    <div class="service-badge">
                        <i class="bi bi-wifi"></i>
                        <span>{{ $activeService->package->package_name ?? 'Custom Package' }} &mdash; {{ $activeService->package->speed_mbps ?? 'N/A' }} Mbps</span>
                    </div>
                @endif

                <!-- Mini live stats -->
                <div class="header-stats-row">
                    <div class="header-stat">
                        <span class="header-stat-label">Uptime</span>
                        <span class="header-stat-value green">99.8%</span>
                        <span class="header-stat-sub">30 hari terakhir</span>
                    </div>
                    <div class="header-stat">
                        <span class="header-stat-label">Latensi</span>
                        <span class="header-stat-value blue">18ms</span>
                        <span class="header-stat-sub">Sangat Baik</span>
                    </div>
                    <div class="header-stat">
                        <span class="header-stat-label">Packet Loss</span>
                        <span class="header-stat-value green">0.1%</span>
                        <span class="header-stat-sub">Optimal</span>
                    </div>
                    <div class="header-stat">
                        <span class="header-stat-label">Status</span>
                        <span class="header-stat-value green">Normal</span>
                        <span class="header-stat-sub">Semua sistem aktif</span>
                    </div>
                </div>
            </div>

            <div class="header-actions">
                <button class="btn-primary" onclick="runSpeedTest()">
                    <i class="bi bi-lightning-charge"></i>
                    Jalankan Tes Kecepatan
                </button>
                <button class="btn-outline" onclick="refreshAllCharts()">
                    <i class="bi bi-arrow-clockwise"></i>
                    Muat Ulang Data
                </button>
            </div>
        </div>

        <!-- REAL-TIME METRICS -->
        <div class="metrics-grid">
            <div class="metric-card ping">
                <div class="metric-header">
                    <h3>Ping/Latensi</h3>
                    <div class="metric-status excellent">Sangat Baik</div>
                </div>
                <div class="metric-value">18ms</div>
                <div class="metric-trend">
                    <i class="bi bi-arrow-down"></i>
                    <span>2ms lebih rendah dari kemarin</span>
                </div>
                <div class="metric-chart">
                    <canvas id="pingChart"></canvas>
                </div>
            </div>
            
            <div class="metric-card jitter">
                <div class="metric-header">
                    <h3>Jitter</h3>
                    <div class="metric-status good">Baik</div>
                </div>
                <div class="metric-value">2ms</div>
                <div class="metric-trend">
                    <i class="bi bi-arrow-right"></i>
                    <span>Stabil</span>
                </div>
                <div class="metric-chart">
                    <canvas id="jitterChart"></canvas>
                </div>
            </div>
            
            <div class="metric-card packet-loss">
                <div class="metric-header">
                    <h3>Packet Loss</h3>
                    <div class="metric-status excellent">Sangat Baik</div>
                </div>
                <div class="metric-value">0.1%</div>
                <div class="metric-trend">
                    <i class="bi bi-check-circle"></i>
                    <span>Optimal</span>
                </div>
                <div class="metric-chart">
                    <canvas id="packetLossChart"></canvas>
                </div>
            </div>
            
            <div class="metric-card uptime">
                <div class="metric-header">
                    <h3>Uptime Layanan</h3>
                    <div class="metric-status excellent">Sangat Baik</div>
                </div>
                <div class="metric-value">99.8%</div>
                <div class="metric-trend">
                    <i class="bi bi-calendar-check"></i>
                    <span>30 hari terakhir</span>
                </div>
                <div class="metric-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 99.8%"></div>
                    </div>
                    <div class="progress-details">
                        <span>Uptime: 29.94/30 hari</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SPEED TEST SECTION -->
        <div class="speed-test-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-lightning-charge"></i> Tes Kecepatan
                </h2>
                <div class="time-filter">
                    <button class="time-btn active">Sekarang</button>
                    <button class="time-btn">Jam</button>
                    <button class="time-btn">Hari</button>
                </div>
            </div>
            
            <div class="speed-test-container">
                <div class="speed-test-result">
                    <div class="speed-test-item download">
                        <div class="speed-label">Kecepatan Download</div>
                        <div class="speed-value">92.4 Mbps</div>
                        <div class="speed-comparison">
                            <span class="comparison-label">vs Paket:</span>
                            <span class="comparison-value positive">+7.6%</span>
                        </div>
                        <div class="speed-bar">
                            <div class="speed-fill" style="width: 92.4%"></div>
                        </div>
                    </div>
                    
                    <div class="speed-test-item upload">
                        <div class="speed-label">Kecepatan Upload</div>
                        <div class="speed-value">45.2 Mbps</div>
                        <div class="speed-comparison">
                            <span class="comparison-label">vs Paket:</span>
                            <span class="comparison-value positive">+13.2%</span>
                        </div>
                        <div class="speed-bar">
                            <div class="speed-fill" style="width: 90.4%"></div>
                        </div>
                    </div>
                    
                    <div class="speed-test-item latency">
                        <div class="speed-label">Latensi</div>
                        <div class="speed-value">18 ms</div>
                        <div class="speed-comparison">
                            <span class="comparison-label">Waktu Respon:</span>
                            <span class="comparison-value excellent">Sangat Baik</span>
                        </div>
                        <div class="speed-bar latency-bar">
                            <div class="speed-fill" style="width: 95%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="speed-test-actions">
                    <button class="btn-primary large" onclick="runSpeedTest()">
                        <i class="bi bi-lightning-charge"></i>
                        Mulai Tes Kecepatan
                    </button>
                    <button class="btn-outline" onclick="viewTestHistory()">
                        <i class="bi bi-clock-history"></i>
                        Riwayat Tes
                    </button>
                </div>
            </div>
            
            <div class="speed-test-history">
                <h3>Tes Terbaru</h3>
                <div class="history-list">
                    <div class="history-item">
                        <div class="history-time">10:30 WIB</div>
                        <div class="history-speeds">
                            <span class="download-speed">92.4 Mbps</span>
                            <span class="upload-speed">45.2 Mbps</span>
                        </div>
                        <div class="history-status excellent">Sangat Baik</div>
                    </div>
                    <div class="history-item">
                        <div class="history-time">09:15 WIB</div>
                        <div class="history-speeds">
                            <span class="download-speed">88.7 Mbps</span>
                            <span class="upload-speed">42.1 Mbps</span>
                        </div>
                        <div class="history-status good">Baik</div>
                    </div>
                    <div class="history-item">
                        <div class="history-time">Kemarin, 08:00 WIB</div>
                        <div class="history-speeds">
                            <span class="download-speed">91.2 Mbps</span>
                            <span class="upload-speed">44.8 Mbps</span>
                        </div>
                        <div class="history-status excellent">Sangat Baik</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NETWORK DETAILS -->
        <div class="network-details">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-diagram-3"></i> Detail Jaringan
                </h2>
            </div>
            
            <div class="details-grid">
                <div class="detail-card">
                    <h3><i class="bi bi-router"></i> Informasi Router</h3>
                    <div class="detail-list">
                        <div class="detail-item">
                            <span class="detail-label">Model Router</span>
                            <span class="detail-value">Netify Router Pro</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Versi Firmware</span>
                            <span class="detail-value">v2.4.1</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Uptime</span>
                            <span class="detail-value">15 hari, 6 jam</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Perangkat Terhubung</span>
                            <span class="detail-value">8 perangkat</span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-card">
                    <h3><i class="bi bi-wifi"></i> Informasi Koneksi</h3>
                    <div class="detail-list">
                        <div class="detail-item">
                            <span class="detail-label">Tipe Koneksi</span>
                            <span class="detail-value">Fiber Optic</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Alamat IP</span>
                            <span class="detail-value">192.168.1.100</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Alamat MAC</span>
                            <span class="detail-value">00:1A:2B:3C:4D:5E</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Server DNS</span>
                            <span class="detail-value">8.8.8.8 / 8.8.4.4</span>
                        </div>
                    </div>
                </div>
                
                <div class="detail-card">
                    <h3><i class="bi bi-tools"></i> Alat Jaringan</h3>
                    <div class="tools-list">
                        <button class="tool-btn" onclick="restartRouter()">
                            <i class="bi bi-arrow-repeat"></i>
                            <span>Restart Router</span>
                        </button>
                        <button class="tool-btn" onclick="diagnoseNetwork()">
                            <i class="bi bi-heart-pulse"></i>
                            <span>Diagnosa Jaringan</span>
                        </button>
                        <button class="tool-btn" onclick="optimizeNetwork()">
                            <i class="bi bi-magic"></i>
                            <span>Optimalkan Pengaturan</span>
                        </button>
                        <button class="tool-btn" onclick="viewLogs()">
                            <i class="bi bi-file-text"></i>
                            <span>Lihat Log</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PERFORMANCE CHART -->
        <div class="performance-chart-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="bi bi-graph-up"></i> Riwayat Performa
                </h2>
                <div class="chart-filter">
                    <button class="filter-btn active">24 Jam</button>
                    <button class="filter-btn">7 Hari</button>
                    <button class="filter-btn">30 Hari</button>
                </div>
            </div>
            
            <div class="chart-container">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- STYLES FOR NETWORK MONITORING -->
    <style>
        .network-monitoring {
            width: 100%;
            padding: 24px 24px 20px 50px;
        }

        /* ═══ REDESIGNED MONITORING HEADER ═══ */
        .monitoring-header {
            position: relative;
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            overflow: hidden;
            border: 1px solid rgba(79, 156, 255, 0.25);
            background: linear-gradient(135deg,
                rgba(10, 18, 40, 0.97) 0%,
                rgba(15, 28, 60, 0.95) 40%,
                rgba(20, 15, 50, 0.97) 100%);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.06);
        }

        /* Animated mesh gradient background */
        .monitoring-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 10% 20%, rgba(79,156,255,0.18) 0%, transparent 60%),
                radial-gradient(ellipse 50% 60% at 90% 80%, rgba(139,92,246,0.18) 0%, transparent 60%),
                radial-gradient(ellipse 40% 40% at 50% 50%, rgba(16,185,129,0.06) 0%, transparent 60%);
            animation: headerGlow 8s ease-in-out infinite alternate;
            pointer-events: none;
        }

        /* Decorative grid lines */
        .monitoring-header::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(79,156,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(79,156,255,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        @keyframes headerGlow {
            0%   { opacity: 0.7; transform: scale(1); }
            100% { opacity: 1;   transform: scale(1.05); }
        }

        /* Glowing orbs */
        .header-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
        }
        .header-orb-1 {
            width: 300px; height: 300px;
            background: rgba(79, 156, 255, 0.12);
            top: -80px; left: -60px;
            animation: orbFloat 6s ease-in-out infinite alternate;
        }
        .header-orb-2 {
            width: 250px; height: 250px;
            background: rgba(139, 92, 246, 0.14);
            bottom: -60px; right: 100px;
            animation: orbFloat 8s ease-in-out infinite alternate-reverse;
        }
        @keyframes orbFloat {
            from { transform: translate(0, 0); }
            to   { transform: translate(20px, -20px); }
        }

        .header-content { position: relative; z-index: 2; }
        .header-actions { position: relative; z-index: 2; }

        /* Live status pill */
        .header-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: #10b981;
            margin-bottom: 14px;
            letter-spacing: 0.5px;
        }
        .live-dot {
            width: 7px; height: 7px;
            background: #10b981;
            border-radius: 50%;
            animation: livePulse 1.5s ease-in-out infinite;
        }
        @keyframes livePulse {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(16,185,129,0.4); }
            50%       { opacity: 0.7; box-shadow: 0 0 0 5px rgba(16,185,129,0); }
        }

        /* Animated icon */
        .header-icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 54px; height: 54px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(79,156,255,0.2), rgba(139,92,246,0.2));
            border: 1px solid rgba(79,156,255,0.3);
            margin-right: 16px;
            position: relative;
            flex-shrink: 0;
        }
        .header-icon-wrap i {
            font-size: 26px;
            background: linear-gradient(135deg, #4f9cff, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .header-icon-ring {
            position: absolute;
            inset: -4px;
            border-radius: 20px;
            border: 2px solid transparent;
            border-top-color: rgba(79,156,255,0.5);
            border-right-color: rgba(139,92,246,0.3);
            animation: spinRing 4s linear infinite;
        }
        @keyframes spinRing {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }

        /* Title row */
        .header-title-row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .header-content h1 {
            font-size: 30px;
            font-weight: 800;
            margin: 0;
            background: linear-gradient(135deg, #ffffff 0%, #93c5fd 50%, #c4b5fd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.1;
        }

        /* Mini stats row below subtitle */
        .header-stats-row {
            display: flex;
            gap: 24px;
            margin-top: 20px;
        }
        .header-stat {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .header-stat-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 600;
        }
        .header-stat-value {
            font-size: 18px;
            font-weight: 700;
            color: #e2e8f0;
        }
        .header-stat-value.green { color: #10b981; }
        .header-stat-value.blue  { color: #60a5fa; }
        .header-stat-sub {
            font-size: 11px;
            color: #475569;
        }

        @media (max-width: 768px) {
            .monitoring-header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }

        .header-content h1 {
            font-size: 32px;
            color: white;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-subtitle {
            color: #9ca3af;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .service-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 20px;
            color: #4f9cff;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f9cff, #8b5cf6);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3a8cff, #7b4cf6);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 156, 255, 0.3);
        }

        .btn-primary.large {
            padding: 16px 32px;
            font-size: 16px;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #9ca3af;
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            border-color: rgba(79, 156, 255, 0.4);
            color: #4f9cff;
        }

        /* METRICS GRID */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 1024px) {
            .metrics-grid {
                grid-template-columns: 1fr;
            }
        }

        .metric-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            transition: all 0.3s ease;
        }

        .metric-card:hover {
            border-color: rgba(79, 156, 255, 0.2);
            transform: translateY(-3px);
        }

        .metric-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .metric-header h3 {
            font-size: 16px;
            color: #9ca3af;
            font-weight: 500;
        }

        .metric-status {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .metric-status.excellent {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .metric-status.good {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        .metric-value {
            font-size: 36px;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
        }

        .metric-trend {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #10b981;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .metric-chart {
            height: 60px;
        }

        .metric-progress {
            margin-top: 15px;
        }

        .progress-bar {
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f9cff, #8b5cf6);
            border-radius: 3px;
        }

        .progress-details {
            display: flex;
            justify-content: space-between;
            color: #9ca3af;
            font-size: 12px;
        }

        /* SPEED TEST SECTION */
        .speed-test-section {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 22px;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .time-filter {
            display: flex;
            gap: 8px;
            background: rgba(255, 255, 255, 0.05);
            padding: 4px;
            border-radius: 12px;
        }

        .time-btn {
            padding: 8px 16px;
            background: transparent;
            border: none;
            border-radius: 8px;
            color: #9ca3af;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .time-btn.active,
        .time-btn:hover {
            background: rgba(79, 156, 255, 0.2);
            color: #4f9cff;
        }

        .speed-test-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
            margin-bottom: 30px;
        }

        .speed-test-result {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        @media (max-width: 768px) {
            .speed-test-result {
                grid-template-columns: 1fr;
            }
        }

        .speed-test-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
        }

        .speed-label {
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .speed-value {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 15px;
        }

        .speed-comparison {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .comparison-label {
            color: #9ca3af;
        }

        .comparison-value.positive {
            color: #10b981;
        }

        .comparison-value.excellent {
            color: #4f9cff;
            font-weight: 600;
        }

        .speed-bar {
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            overflow: hidden;
            margin-top: 10px;
        }

        .speed-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f9cff, #8b5cf6);
            border-radius: 4px;
        }

        .latency-bar .speed-fill {
            background: linear-gradient(90deg, #10b981, #34d399);
        }

        .speed-test-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .speed-test-history {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
        }

        .speed-test-history h3 {
            font-size: 18px;
            color: white;
            margin-bottom: 20px;
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: rgba(255, 255, 255, 0.01);
            border-radius: 12px;
        }

        .history-time {
            color: #9ca3af;
            font-size: 13px;
        }

        .history-speeds {
            display: flex;
            gap: 20px;
        }

        .download-speed, .upload-speed {
            font-size: 14px;
            font-weight: 600;
            color: white;
        }

        .history-status {
            font-size: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .history-status.excellent {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .history-status.good {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        /* NETWORK DETAILS */
        .network-details {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        @media (max-width: 1024px) {
            .details-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
        }

        .detail-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 25px;
        }

        .detail-card h3 {
            font-size: 18px;
            color: white;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .detail-label {
            color: #9ca3af;
            font-size: 14px;
        }

        .detail-value {
            color: white;
            font-size: 14px;
            font-weight: 600;
        }

        .tools-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .tool-btn {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 15px;
            color: #cbd5e1;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .tool-btn:hover {
            background: rgba(79, 156, 255, 0.1);
            border-color: rgba(79, 156, 255, 0.3);
            color: white;
        }

        .tool-btn i {
            font-size: 20px;
        }

        /* PERFORMANCE CHART */
        .performance-chart-section {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 30px;
        }

        .chart-filter {
            display: flex;
            gap: 8px;
            background: rgba(255, 255, 255, 0.05);
            padding: 4px;
            border-radius: 12px;
        }

        .filter-btn {
            padding: 8px 16px;
            background: transparent;
            border: none;
            border-radius: 8px;
            color: #9ca3af;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: rgba(79, 156, 255, 0.2);
            color: #4f9cff;
        }

        .chart-container {
            height: 300px;
            margin-top: 20px;
        }
    </style>

    <!-- NETWORK MONITORING SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize charts
            createNetworkCharts();
            createPerformanceChart();
            
            // Time filter buttons
            document.querySelectorAll('.time-btn, .filter-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const parent = this.closest('.time-filter') || this.closest('.chart-filter');
                    parent.querySelectorAll('button').forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });

        function createNetworkCharts() {
            // Ping Chart
            new Chart(document.getElementById('pingChart'), {
                type: 'line',
                data: {
                    labels: Array.from({length: 12}, (_, i) => i + 1),
                    datasets: [{
                        data: [22, 20, 19, 18, 19, 18, 17, 18, 19, 18, 18, 18],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { display: false },
                        y: { display: false, min: 0, max: 30 }
                    }
                }
            });

            // Jitter Chart
            new Chart(document.getElementById('jitterChart'), {
                type: 'line',
                data: {
                    labels: Array.from({length: 12}, (_, i) => i + 1),
                    datasets: [{
                        data: [3, 2, 2, 1, 2, 3, 2, 1, 2, 2, 2, 2],
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { display: false },
                        y: { display: false, min: 0, max: 5 }
                    }
                }
            });

            // Packet Loss Chart
            new Chart(document.getElementById('packetLossChart'), {
                type: 'line',
                data: {
                    labels: Array.from({length: 12}, (_, i) => i + 1),
                    datasets: [{
                        data: [0.5, 0.3, 0.2, 0.1, 0.2, 0.1, 0.1, 0.2, 0.1, 0.1, 0.1, 0.1],
                        borderColor: '#4f9cff',
                        backgroundColor: 'rgba(79, 156, 255, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { display: false },
                        y: { display: false, min: 0, max: 1 }
                    }
                }
            });
        }

        function createPerformanceChart() {
            const ctx = document.getElementById('performanceChart');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['12AM', '2AM', '4AM', '6AM', '8AM', '10AM', '12PM', '2PM', '4PM', '6PM', '8PM', '10PM'],
                    datasets: [
                        {
                            label: 'Download (Mbps)',
                            data: [88, 90, 92, 91, 93, 92, 94, 92, 91, 90, 89, 88],
                            borderColor: '#4f9cff',
                            backgroundColor: 'rgba(79, 156, 255, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Upload (Mbps)',
                            data: [42, 43, 44, 45, 44, 43, 45, 44, 43, 42, 41, 40],
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#9ca3af'
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#9ca3af' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#9ca3af' }
                        }
                    }
                }
            });
        }

        function runSpeedTest() {
            const btn = document.querySelector('.btn-primary[onclick="runSpeedTest()"]');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Testing...';
            btn.disabled = true;
            
            // Simulate speed test
            setTimeout(() => {
                const downloadValue = document.querySelector('.download .speed-value');
                const uploadValue = document.querySelector('.upload .speed-value');
                const latencyValue = document.querySelector('.latency .speed-value');
                
                const newDownload = Math.floor(Math.random() * 30) + 85;
                const newUpload = Math.floor(Math.random() * 20) + 40;
                const newLatency = Math.floor(Math.random() * 10) + 15;
                
                // Animate values
                animateNumber(downloadValue, parseFloat(downloadValue.textContent), newDownload, ' Mbps');
                animateNumber(uploadValue, parseFloat(uploadValue.textContent), newUpload, ' Mbps');
                animateNumber(latencyValue, parseFloat(latencyValue.textContent), newLatency, ' ms');
                
                // Update progress bars
                document.querySelector('.download .speed-fill').style.width = (newDownload / 100 * 100) + '%';
                document.querySelector('.upload .speed-fill').style.width = (newUpload / 50 * 100) + '%';
                document.querySelector('.latency .speed-fill').style.width = ((30 - newLatency) / 30 * 100) + '%';
                
                btn.innerHTML = originalText;
                btn.disabled = false;
                
                showToast('success', 'Berhasil', `Speed test completed: ${newDownload} Mbps download, ${newUpload} Mbps upload`);
            }, 3000);
        }

        function animateNumber(element, from, to, suffix = '') {
            let current = from;
            const increment = (to - from) / 50;
            const timer = setInterval(() => {
                current += increment;
                if ((increment > 0 && current >= to) || (increment < 0 && current <= to)) {
                    current = to;
                    clearInterval(timer);
                }
                element.textContent = current.toFixed(1) + suffix;
            }, 30);
        }

        function refreshAllCharts() {
            createNetworkCharts();
            createPerformanceChart();
            showToast('success', 'Berhasil', 'Data jaringan berhasil dimuat ulang.');
        }



        // Network tool functions
        function restartRouter() {
            Swal.fire({
                title: 'Restart Router?',
                text: 'Koneksi semua perangkat akan terputus sementara.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Restart!',
                cancelButtonText: 'Batal',
                background: 'rgba(15, 23, 42, 0.95)',
                color: '#f8fafc',
                backdrop: 'rgba(0, 0, 0, 0.6)',
                customClass: {
                    popup: 'border border-gray-700 rounded-3xl',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    showToast('success', 'Berhasil', 'Router sedang direstart. Koneksi akan kembali stabil dalam 2-3 menit.');
                }
            });
        }

        function diagnoseNetwork() {
            showToast('info', 'Diagnosa', 'Memulai diagnosa jaringan. Memeriksa koneksi...');
            setTimeout(() => {
                showToast('success', 'Berhasil', 'Diagnosa selesai: Tidak ada masalah. Jaringan sangat sehat.');
            }, 2000);
        }

        function optimizeNetwork() {
            showToast('info', 'Optimasi', 'Mengoptimalkan jaringan untuk performa maksimal...');
            setTimeout(() => {
                showToast('success', 'Berhasil', 'Optimasi jaringan selesai!');
            }, 1500);
        }

        function viewTestHistory() {
            showToast('info', 'Riwayat', 'Membuka riwayat tes kecepatan...');
        }

        function viewLogs() {
            showNotification('Opening network logs...', 'info');
        }
    </script>
@endsection
