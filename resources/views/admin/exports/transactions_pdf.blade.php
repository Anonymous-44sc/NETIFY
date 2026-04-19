<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Transaction Report</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            font-size: 11px;
        }
        .header {
            padding: 20px 0;
            border-bottom: 2px solid #5b8af5;
            margin-bottom: 20px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #5b8af5;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .report-title {
            float: right;
            text-align: right;
        }
        .report-title h1 {
            margin: 0;
            font-size: 20px;
            color: #1e293b;
        }
        .summary-grid {
            width: 100%;
            margin-bottom: 25px;
        }
        .summary-card {
            background: #f8fafc;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        .summary-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #1e293b;
            color: white;
            text-align: left;
            padding: 10px 8px;
            font-size: 10px;
        }
        td {
            padding: 8px 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        .status-badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-success { background: #dcfce7; color: #15803d; }
        .status-pending { background: #fef9c3; color: #a16207; }
        .status-failed { background: #fee2e2; color: #b91c1c; }
        
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            padding-bottom: 10px;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .text-right { text-align: right; }
        
        /* New Analytics Styles */
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .analytics-table {
            width: 100%;
            margin-bottom: 25px;
        }
        .analytics-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
        }
        .stat-row {
            margin-bottom: 8px;
            font-size: 10px;
        }
        .stat-label {
            float: left;
            color: #64748b;
        }
        .stat-value {
            float: right;
            font-weight: bold;
            color: #1e293b;
        }
        .metric-box {
            padding: 12px;
            border-radius: 8px;
            text-align: center;
        }
        .metric-success { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; }
        .metric-value-box { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
    </style>
</head>
<body>
    <div class="header clearfix">
        <div style="float: left;">
            <div class="logo">Netify</div>
            <div style="font-size: 9px; color: #64748b;">Financial Department</div>
        </div>
        <div class="report-title">
            <h1>Transaction History Report</h1>
            <div style="font-size: 11px;">Created: {{ date('d M Y, H:i') }}</div>
        </div>
    </div>

    <table class="summary-grid">
        <tr>
            <td style="border: none; padding: 0 10px 0 0; width: 33%;">
                <div class="summary-card">
                    <div class="summary-label">Total Volume</div>
                    <div class="summary-value">Rp {{ number_format($stats['total_volume'], 0, ',', '.') }}</div>
                </div>
            </td>
            <td style="border: none; padding: 0 10px; width: 33%;">
                <div class="summary-card">
                    <div class="summary-label">Total Successful</div>
                    <div class="summary-value">{{ $stats['success'] }} Trx</div>
                </div>
            </td>
            <td style="border: none; padding: 0 0 0 10px; width: 33%;">
                <div class="summary-card">
                    <div class="summary-label">Processed Items</div>
                    <div class="summary-value">{{ $stats['total'] }} Items</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Performance Analytics</div>
    
    <table class="analytics-table">
        <tr>
            <td style="width: 48%; vertical-align: top; padding-right: 15px; border: none;">
                <div class="analytics-card">
                    <div style="font-weight: bold; margin-bottom: 12px; color: #5b8af5; font-size: 10px; text-transform: uppercase;">Transaction Status</div>
                    <div class="stat-row clearfix">
                        <div class="stat-label">Successful</div>
                        <div class="stat-value" style="color: #15803d;">{{ $stats['success'] }}</div>
                    </div>
                    <div class="stat-row clearfix">
                        <div class="stat-label">Pending</div>
                        <div class="stat-value" style="color: #a16207;">{{ $stats['pending'] }}</div>
                    </div>
                    <div class="stat-row clearfix">
                        <div class="stat-label">Failed / Cancelled</div>
                        <div class="stat-value" style="color: #b91c1c;">{{ $stats['failed'] }}</div>
                    </div>
                    <div style="margin: 10px 0; border-top: 1px dashed #e2e8f0;"></div>
                    <div class="stat-row clearfix">
                        <div class="stat-label" style="font-weight: bold; color: #1e293b;">Total Requests</div>
                        <div class="stat-value">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </td>
            <td style="width: 52%; vertical-align: top; border: none;">
                <div class="analytics-card">
                    <div style="font-weight: bold; margin-bottom: 12px; color: #5b8af5; font-size: 10px; text-transform: uppercase;">Revenue by Method</div>
                    @forelse($stats['method_breakdown'] as $method => $data)
                    <div class="stat-row clearfix">
                        <div class="stat-label">{{ $method }}</div>
                        <div class="stat-value">
                            Rp {{ number_format($data['amount'], 0, ',', '.') }} 
                            <span style="font-weight: normal; color: #94a3b8; font-size: 9px;">({{ $data['count'] }})</span>
                        </div>
                    </div>
                    @empty
                    <div style="font-size: 10px; color: #94a3b8; text-align: center; padding: 15px 0;">No success data recorded</div>
                    @endforelse
                </div>
            </td>
        </tr>
    </table>

    <table style="width: 100%; margin-bottom: 30px;">
        <tr>
            <td style="width: 50%; border: none; padding-right: 10px;">
                <div class="metric-box metric-success">
                    <div style="font-size: 9px; filter: opacity(0.8); text-transform: uppercase; margin-bottom: 4px;">Overall Success Rate</div>
                    <div style="font-size: 18px; font-weight: bold;">{{ number_format($stats['success_rate'], 1) }}%</div>
                </div>
            </td>
            <td style="width: 50%; border: none; padding-left: 10px;">
                <div class="metric-box metric-value-box">
                    <div style="font-size: 9px; filter: opacity(0.8); text-transform: uppercase; margin-bottom: 4px;">Avg. Transaction Value</div>
                    <div style="font-size: 18px; font-weight: bold;">Rp {{ number_format($stats['avg_v'], 0, ',', '.') }}</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">Detailed Transaction Log</div>

    <table>
        <thead>
            <tr>
                <th width="10%">Trx ID</th>
                <th width="20%">Customer Name</th>
                <th width="20%">Email</th>
                <th width="15%">Method</th>
                <th width="12%">Status</th>
                <th width="13%" class="text-right">Amount</th>
                <th width="10%" class="text-right">Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td><strong>#{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $trx->user->name ?? 'Unknown' }}</td>
                <td>{{ $trx->user->email ?? '-' }}</td>
                <td>{{ $trx->payment_method }}</td>
                <td>
                    <span class="status-badge status-{{ $trx->status }}">
                        {{ $trx->status }}
                    </span>
                </td>
                <td class="text-right">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                <td class="text-right" style="color: #64748b;">{{ $trx->created_at->format('d/m/y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Netify Financial Report - Internal Use Only - Generated by Admin System
    </div>
</body>
</html>
