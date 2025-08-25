<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Employee Business Report</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px; /* Slightly smaller font */
            line-height: 1.4; /* tighter line height */
            color: #2d3748;
            background-color: #f1f5f9;
            margin: 10px; /* reduced margin */
            padding: 10px; /* reduced padding */
        }

        .container {
            max-width: 100%;
            margin: auto;
            background-color: #fff;
            padding: 15px; /* reduced padding */
            box-shadow: none; /* remove shadow for PDF */
            border-radius: 5px;
        }

        .header, .footer {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 18px;
            color: #2b6cb0;
            border-bottom: 2px solid #2b6cb0;
            display: inline-block;
            padding-bottom: 4px;
            margin-bottom: 0;
        }

        .section-title {
            font-size: 14px;
            color: #2c5282;
            margin-top: 20px;
            margin-bottom: 10px;
            border-left: 4px solid #2c5282;
            padding-left: 8px;
        }

        .info-table, .business-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            background-color: #fafafa;
            font-size: 11px;
        }

        .info-table td {
            padding: 6px 10px;
            vertical-align: top;
        }

        .info-table td:first-child {
            font-weight: bold;
            color: #2b6cb0;
            width: 25%;
        }

        .business-table th {
            background-color: #ebf8ff;
            color: #2a4365;
            border: 1px solid #cbd5e0;
            padding: 6px 8px;
        }

        .business-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            text-align: center;
            white-space: nowrap; /* prevent wrapping */
        }

        .business-table tbody tr:hover {
            background-color: #f0f8ff;
        }

        .goal-box {
            background-color: #e6fffa;
            border: 1px solid #38b2ac;
            padding: 10px;
            font-size: 12px;
            color: #234e52;
            border-radius: 5px;
            margin-top: 20px;
        }

        .footer {
            font-size: 10px;
            color: #718096;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Monthly Business Report</h1>
        </div>

        <div class="section-title">Employee Information</div>
        <table class="info-table">
            <tr>
                <td>Name:</td>
                <td>{{ $employee->user->name }}</td>
                <td>Report Month:</td>
                <td>{{ \Carbon\Carbon::now()->format('F Y') }}</td>
            </tr>
        </table>

        <div class="section-title">Daily Business Records</div>

        @php
            $startOfMonth = \Carbon\Carbon::now()->startOfMonth();
            $endOfMonth = \Carbon\Carbon::now()->endOfMonth();
            $period = \Carbon\CarbonPeriod::create($startOfMonth, $endOfMonth);

            $totalBusiness = 0;
        @endphp

        <table class="business-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Today's Business</th>
                    <th>Attendance</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($period as $date)
                    @php
                        $dateKey = $date->format('Y-m-d');
                        $businessRecord = $groupedBusiness[$dateKey] ?? null;
                        $businessAmount = $businessRecord['total_business'] ?? '-';

                        $attendance = $attendanceRecords[$dateKey]->status ?? null;
                        $attendanceShort = '-';
                        if ($attendance === 'present') {
                            $attendanceShort = 'P';
                        } elseif ($attendance === 'absent') {
                            $attendanceShort = 'A';
                        }

                        if (is_numeric($businessAmount)) {
                            $totalBusiness += $businessAmount;
                        }
                    @endphp
                    <tr>
                        <td>{{ $date->format('d M, Y') }}</td>
                        <td>{{ is_numeric($businessAmount) ? $businessAmount : '-' }}</td>
                        <td>{{ $attendanceShort }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $monthlyGoal = $groupedBusiness->first()['goal_business'] ?? 'N/A';
        @endphp

        <div class="goal-box">
            <strong>Total Monthly Business:</strong> {{ $totalBusiness }}<br>
            <strong>Business Goal:</strong> {{ $monthlyGoal }}
        </div>

        <div class="footer">
            Report generated on {{ now()->format('d M, Y h:i A') }}
        </div>
    </div>
</body>
</html>
