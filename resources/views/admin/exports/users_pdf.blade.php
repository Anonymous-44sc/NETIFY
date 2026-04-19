<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Customer Data Report</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .header {
            padding: 20px 0;
            border-bottom: 2px solid #5b8af5;
            margin-bottom: 30px;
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
            color: #666;
        }
        .report-title h1 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }
        .summary {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .summary-item {
            display: inline-block;
            width: 30%;
        }
        .summary-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 18px;
            font-weight: bold;
            color: #1e293b;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #5b8af5;
            color: white;
            text-align: left;
            padding: 12px 8px;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f1f5f9;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-verified {
            background-color: #dcfce7;
            color: #15803d;
        }
        .status-unverified {
            background-color: #fef9c3;
            color: #a16207;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #94a3b8;
            padding: 20px 0;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
</head>
<body>
    <div class="header clearfix">
        <div style="float: left;">
            <div class="logo">Netify</div>
            <div style="font-size: 10px; color: #64748b;">Premium Internet Services</div>
        </div>
        <div class="report-title">
            <h1>Customer Report</h1>
            <div style="font-size: 12px;">Generated on {{ date('d M Y, H:i') }}</div>
        </div>
    </div>

    <div class="summary">
        <div class="summary-item">
            <div class="summary-label">Total Customers</div>
            <div class="summary-value">{{ count($users) }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Verified</div>
            <div class="summary-value">{{ $users->whereNotNull('email_verified_at')->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Unverified</div>
            <div class="summary-value">{{ $users->whereNull('email_verified_at')->count() }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email / Phone</th>
                <th>Active Package</th>
                <th>Status</th>
                <th>Joined Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td><strong>#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $user->name }}</td>
                <td>
                    {{ $user->email }}<br>
                    <span style="color: #64748b;">{{ $user->phone ?: '-' }}</span>
                </td>
                <td>
                    @if($user->activeService)
                        {{ $user->activeService->package ? $user->activeService->package->package_name : 'Custom Package' }}
                    @else
                        No Package
                    @endif
                </td>
                <td>
                    <span class="status-badge {{ $user->email_verified_at ? 'status-verified' : 'status-unverified' }}">
                        {{ $user->email_verified_at ? 'VERIFIED' : 'UNVERIFIED' }}
                    </span>
                </td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} Netify Admin Panel. Confidential Data Report. Page 1 of 1
    </div>
</body>
</html>
