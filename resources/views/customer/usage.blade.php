@extends('layouts.app')

@section('title', 'Penggunaan Data - Netify')

@section('content')
<div class="customer-usage">
    <!-- HEADER -->
    <div class="cust-page-header">
        <div class="cust-page-header-accent"></div>
        <div class="cust-page-header-icon"><i class="bi bi-graph-up-arrow"></i></div>
        <div class="cust-page-header-text">
            <h1 class="cust-page-header-title">Penggunaan Data</h1>
            <p class="cust-page-header-sub">Pantau konsumsi data internet Anda bulan ini</p>
        </div>
        <div class="date-selector" style="margin-left:auto;">
            <i class="bi bi-calendar"></i>
            <span>{{ now()->format('F Y') }}</span>
        </div>
    </div>

    <!-- MAIN STATS -->
    <div class="usage-overview">
        <div class="usage-card total">
            <div class="card-icon">
                <i class="bi bi-pie-chart"></i>
            </div>
            <div class="card-info">
                <span class="label">Total Penggunaan</span>
                <h2 class="value">485.2 <small>GB</small></h2>
                <span class="trend up">
                    <i class="bi bi-arrow-up"></i> 12% dari bulan lalu
                </span>
            </div>
        </div>

        <div class="usage-card download">
            <div class="card-icon">
                <i class="bi bi-download"></i>
            </div>
            <div class="card-info">
                <span class="label">Download</span>
                <h2 class="value">420.5 <small>GB</small></h2>
                <div class="progress-bar-mini">
                    <div class="fill" style="width: 85%"></div>
                </div>
            </div>
        </div>

        <div class="usage-card upload">
            <div class="card-icon">
                <i class="bi bi-upload"></i>
            </div>
            <div class="card-info">
                <span class="label">Upload</span>
                <h2 class="value">64.7 <small>GB</small></h2>
                <div class="progress-bar-mini">
                    <div class="fill" style="width: 15%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="usage-grid">
        <!-- DAILY CHART -->
        <div class="chart-card">
            <div class="card-header">
                <h3>Tren Penggunaan Harian</h3>
                <div class="card-actions">
                    <button class="btn-icon active"><i class="bi bi-bar-chart"></i></button>
                    <button class="btn-icon"><i class="bi bi-bezier"></i></button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="dailyUsageChart"></canvas>
            </div>
        </div>

        <!-- CATEGORY BREAKDOWN -->
        <div class="breakdown-card">
            <div class="card-header">
                <h3>Penggunaan per Kategori</h3>
            </div>
            <div class="category-list">
                <div class="category-item">
                    <div class="cat-icon video">
                        <i class="bi bi-play-circle"></i>
                    </div>
                    <div class="cat-details">
                        <span class="name">Streaming Video</span>
                        <div class="progress">
                            <div class="fill video" style="width: 65%"></div>
                        </div>
                    </div>
                    <span class="cat-value">315 GB</span>
                </div>

                <div class="category-item">
                    <div class="cat-icon gaming">
                        <i class="bi bi-controller"></i>
                    </div>
                    <div class="cat-details">
                        <span class="name">Gaming</span>
                        <div class="progress">
                            <div class="fill gaming" style="width: 20%"></div>
                        </div>
                    </div>
                    <span class="cat-value">97 GB</span>
                </div>

                <div class="category-item">
                    <div class="cat-icon social">
                        <i class="bi bi-instagram"></i>
                    </div>
                    <div class="cat-details">
                        <span class="name">Media Sosial</span>
                        <div class="progress">
                            <div class="fill social" style="width: 10%"></div>
                        </div>
                    </div>
                    <span class="cat-value">48 GB</span>
                </div>

                <div class="category-item">
                    <div class="cat-icon browsing">
                        <i class="bi bi-globe"></i>
                    </div>
                    <div class="cat-details">
                        <span class="name">Browsing & Lainnya</span>
                        <div class="progress">
                            <div class="fill browsing" style="width: 5%"></div>
                        </div>
                    </div>
                    <span class="cat-value">25 GB</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .customer-usage {
        width: 100%;
        padding: 0 0 20px 50px;
    }



    .date-selector {
        background: rgba(255, 255, 255, 0.1);
        padding: 10px 20px;
        border-radius: 12px;
        color: white;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 500;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .usage-overview {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    @media (max-width: 768px) {
        .usage-overview {
            grid-template-columns: 1fr;
        }
    }

    .usage-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        position: relative;
        overflow: hidden;
    }

    .usage-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.02));
        transform: skewX(-20deg);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .usage-card.total .card-icon {
        background: rgba(79, 156, 255, 0.1);
        color: #4f9cff;
    }

    .usage-card.download .card-icon {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .usage-card.upload .card-icon {
        background: rgba(139, 92, 246, 0.1);
        color: #8b5cf6;
    }

    .card-info {
        flex: 1;
    }

    .usage-card .label {
        color: #9ca3af;
        font-size: 14px;
        display: block;
        margin-bottom: 5px;
    }

    .usage-card .value {
        color: white;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
        line-height: 1;
    }

    .usage-card .value small {
        font-size: 16px;
        color: #9ca3af;
        font-weight: 500;
    }

    .trend {
        font-size: 12px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .trend.up {
        color: #ef4444; /* Usage up is "bad" or high consumption, or could be neutral */
    }

    .progress-bar-mini {
        height: 6px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 3px;
        margin-top: 8px;
        overflow: hidden;
    }

    .usage-card.download .progress-bar-mini .fill {
        background: #10b981;
        height: 100%;
    }

    .usage-card.upload .progress-bar-mini .fill {
        background: #8b5cf6;
        height: 100%;
    }

    .usage-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    @media (max-width: 992px) {
        .usage-grid {
            grid-template-columns: 1fr;
        }
    }

    .chart-card, .breakdown-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 25px;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .card-header h3 {
        color: white;
        font-size: 18px;
        margin: 0;
    }

    .btn-icon {
        background: rgba(255, 255, 255, 0.05);
        border: none;
        color: #9ca3af;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-icon.active, .btn-icon:hover {
        background: #4f9cff;
        color: white;
    }

    .chart-container {
        height: 300px;
        position: relative;
    }

    .category-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .category-item {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .cat-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .cat-icon.video { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .cat-icon.gaming { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }
    .cat-icon.social { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .cat-icon.browsing { background: rgba(16, 185, 129, 0.1); color: #10b981; }

    .cat-details {
        flex: 1;
    }

    .cat-details .name {
        display: block;
        color: white;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .cat-details .progress {
        height: 6px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 3px;
        overflow: hidden;
    }

    .cat-details .fill {
        height: 100%;
        border-radius: 3px;
    }

    .cat-details .fill.video { background: #ef4444; }
    .cat-details .fill.gaming { background: #8b5cf6; }
    .cat-details .fill.social { background: #f59e0b; }
    .cat-details .fill.browsing { background: #10b981; }

    .cat-value {
        color: white;
        font-weight: 600;
        font-size: 14px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('dailyUsageChart').getContext('2d');
        
        // Gradient for grid line
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(79, 156, 255, 0.5)');
        gradient.addColorStop(1, 'rgba(79, 156, 255, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['1', '5', '10', '15', '20', '25', '30'],
                datasets: [{
                    label: 'Penggunaan (GB)',
                    data: [12, 19, 15, 25, 22, 30, 28],
                    borderColor: '#4f9cff',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#1e1e2d',
                    pointBorderColor: '#4f9cff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#9ca3af'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9ca3af'
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
