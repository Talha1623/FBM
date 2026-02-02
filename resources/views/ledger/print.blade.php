<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger Report - Print</title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 15mm;
            }
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background: white;
            font-size: 12px;
            line-height: 1.5;
        }

        .print-header {
            text-align: center;
            border-bottom: 3px solid #003471;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo-container {
            margin-bottom: 10px;
        }

        .logo-img {
            max-width: 150px;
            height: auto;
            max-height: 80px;
            object-fit: contain;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #003471;
            text-transform: uppercase;
        }

        .company-info {
            font-size: 11px;
            color: #666;
            margin: 8px 0;
            line-height: 1.6;
        }

        .company-info div {
            margin: 3px 0;
        }

        .report-title {
            font-size: 20px;
            font-weight: bold;
            margin-top: 10px;
            color: #333;
        }

        .report-info {
            margin: 15px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            padding: 3px 0;
        }

        .info-label {
            font-weight: bold;
            color: #666;
        }

        .info-value {
            color: #333;
        }

        .ledger-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 11px;
        }

        .ledger-table th {
            background: #003471;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #003471;
        }

        .ledger-table td {
            padding: 8px;
            border: 1px solid #ddd;
            color: #333;
        }

        .ledger-table tbody tr:nth-child(even) {
            background: #f8f9fa;
        }

        .ledger-table tbody tr:hover {
            background: #e9ecef;
        }

        .amount-positive {
            color: #065f46;
            font-weight: 600;
        }

        .amount-negative {
            color: #991b1b;
            font-weight: 600;
        }

        .total-section {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px solid #003471;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 14px;
        }

        .total-label {
            font-weight: bold;
            color: #333;
        }

        .total-value {
            font-weight: 700;
            color: #003471;
            font-size: 16px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
            font-size: 10px;
            color: #666;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #003471;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .print-button:hover {
            background: #004a9f;
        }

        @media print {
            .print-button {
                display: none;
            }
        }

        .employee-header {
            background: #eff6ff;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #3b82f6;
        }

        .employee-name {
            font-size: 16px;
            font-weight: bold;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print Report</button>

    <div class="print-header">
        <div class="logo-container">
            @php
                $logoPath = \App\Models\Setting::get('logo_path', 'images/WhatsApp Image 2026-01-05 at 2.18.52 PM.jpeg');
                $logoUrl = str_starts_with($logoPath, 'storage/') ? asset('storage/' . str_replace('storage/', '', $logoPath)) : (str_starts_with($logoPath, 'logos/') ? asset('storage/' . $logoPath) : asset($logoPath));
                $companyName = \App\Models\Setting::get('company_name', 'Financial Ledger Report');
                $companyEmail = \App\Models\Setting::get('company_email', '');
                $companyPhone = \App\Models\Setting::get('company_phone', '');
                $companyAddress = \App\Models\Setting::get('company_address', '');
            @endphp
            <img src="{{ $logoUrl }}" alt="Company Logo" class="logo-img">
        </div>
        <div class="company-name">{{ $companyName }}</div>
        <div class="company-info">
            @if($companyEmail)
                <div>Email: {{ $companyEmail }}</div>
            @endif
            @if($companyPhone)
                <div>Phone: {{ $companyPhone }}</div>
            @endif
            @if($companyAddress)
                <div>Address: {{ $companyAddress }}</div>
            @endif
        </div>
    </div>

    @if($selectedEmployee)
        <div class="employee-header">
            <div class="employee-name">Employee: {{ $selectedEmployee->name }}</div>
            @if($selectedEmployee->email)
                <div style="font-size: 12px; color: #666; margin-top: 5px;">{{ $selectedEmployee->email }}</div>
            @endif
        </div>
    @endif

    <div class="report-info">
        <div class="info-row">
            <span class="info-label">Report Date:</span>
            <span class="info-value">{{ now()->format('d M Y h:i A') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Total Entries:</span>
            <span class="info-value">{{ $ledgers->count() }}</span>
        </div>
        @if($selectedEmployee)
            <div class="info-row">
                <span class="info-label">Employee Total:</span>
                <span class="info-value">Rs. {{ number_format($employeeTotalAmount, 2) }}</span>
            </div>
        @endif
    </div>

    @if($ledgers->count() > 0)
        <table class="ledger-table">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">S.No</th>
                    <th>Date</th>
                    <th>Employee</th>
                    <th>Description</th>
                    <th style="text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ledgers as $index => $ledger)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $ledger->entry_date->format('d M Y') }}</td>
                        <td>
                            @if($ledger->employee)
                                {{ $ledger->employee->name }}
                            @else
                                <span style="color: #999;">N/A</span>
                            @endif
                        </td>
                        <td><strong>{{ $ledger->description }}</strong></td>
                        <td style="text-align: right;" class="amount-positive">
                            Rs. {{ number_format($ledger->amount, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-row">
                <span class="total-label">Filtered Total Amount:</span>
                <span class="total-value">Rs. {{ number_format($filteredTotalAmount, 2) }}</span>
            </div>
            @if($selectedEmployee)
                <div class="total-row" style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #ddd;">
                    <span class="total-label" style="color: #1e40af;">{{ $selectedEmployee->name }} - Total:</span>
                    <span class="total-value" style="color: #1e40af;">Rs. {{ number_format($employeeTotalAmount, 2) }}</span>
                </div>
            @endif
        </div>
    @else
        <div style="text-align: center; padding: 40px; color: #666;">
            <p>No ledger entries found for the selected filters.</p>
        </div>
    @endif

    <div class="footer">
        <div style="font-weight: bold; margin-bottom: 5px;">This is a computer generated report</div>
        <div>Generated on {{ now()->format('d M Y h:i A') }}</div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>

