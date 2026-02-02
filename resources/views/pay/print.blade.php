<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt - Print</title>
    <style>
        @media print {
            @page {
                size: 80mm auto;
                margin: 0;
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
            font-family: 'Courier New', monospace;
            width: 80mm;
            max-width: 80mm;
            margin: 0 auto;
            padding: 10mm 5mm;
            background: white;
            font-size: 12px;
            line-height: 1.4;
        }

        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .logo-container {
            margin-bottom: 8px;
        }

        .logo-img {
            max-width: 60mm;
            height: auto;
            max-height: 30mm;
            object-fit: contain;
        }

        .company-name {
            font-size: 20px;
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

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            text-transform: uppercase;
        }

        .receipt-info {
            margin: 10px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            padding: 3px 0;
        }

        .info-label {
            font-weight: bold;
            text-transform: uppercase;
        }

        .info-value {
            text-align: right;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .amount-section {
            text-align: center;
            margin: 15px 0;
            padding: 10px;
            border: 2px solid #000;
        }

        .amount-label {
            font-size: 10px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .amount-value {
            font-size: 24px;
            font-weight: bold;
        }

        .payment-details {
            margin: 10px 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 4px 0;
            font-size: 11px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px dashed #000;
            font-size: 10px;
        }

        .thank-you {
            font-size: 12px;
            font-weight: bold;
            margin: 10px 0;
            text-transform: uppercase;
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
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print Receipt</button>

    <div class="receipt-header">
        <div class="logo-container">
            @php
                $logoPath = \App\Models\Setting::get('logo_path', 'images/WhatsApp Image 2026-01-05 at 2.18.52 PM.jpeg');
                $logoUrl = str_starts_with($logoPath, 'storage/') ? asset('storage/' . str_replace('storage/', '', $logoPath)) : (str_starts_with($logoPath, 'logos/') ? asset('storage/' . $logoPath) : asset($logoPath));
                $companyName = \App\Models\Setting::get('company_name', 'Payment Receipt');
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

    <div class="receipt-info">
        <div class="info-row">
            <span class="info-label">Receipt #:</span>
            <span class="info-value">{{ $payment->reference_number ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Date:</span>
            <span class="info-value">{{ $payment->payment_date->format('d M Y') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Time:</span>
            <span class="info-value">{{ $payment->payment_date->format('h:i A') }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <div class="payment-details">
        <div class="detail-row">
            <span><strong>Employee Name:</strong></span>
        </div>
        <div class="detail-row" style="margin-bottom: 8px;">
            <span>{{ $payment->employee->name }}</span>
        </div>
        @if($payment->employee->cnic)
        <div class="detail-row">
            <span><strong>CNIC:</strong> {{ $payment->employee->cnic }}</span>
        </div>
        @endif
        @if($payment->employee->position)
        <div class="detail-row">
            <span><strong>Position:</strong> {{ $payment->employee->position }}</span>
        </div>
        @endif
    </div>

    <div class="divider"></div>

    <!-- Products List -->
    <div class="payment-details">
        <div style="margin-bottom: 10px; font-weight: bold; text-transform: uppercase; font-size: 12px;">Products & Calculations</div>
        
        @if(!empty($productsData) && is_array($productsData) && count($productsData) > 0)
            @foreach($productsData as $index => $productItem)
                <div style="margin-bottom: 12px; padding: 8px; border: 1px dashed #ccc; border-radius: 4px;">
                    <div class="detail-row" style="font-weight: bold; margin-bottom: 4px;">
                        <span>{{ $index + 1 }}. {{ $productItem['product_name'] ?? 'Product' }}</span>
                    </div>
                    <div class="detail-row" style="font-size: 10px; margin-bottom: 2px;">
                        <span>Unit: {{ $productItem['product_unit'] ?? 'N/A' }}</span>
                        <span>Price: Rs. {{ number_format($productItem['product_price'] ?? 0, 2) }}</span>
                    </div>
                    <div class="detail-row" style="font-size: 10px; margin-bottom: 2px;">
                        <span>Quantity: {{ number_format($productItem['quantity'] ?? 0, 2) }}</span>
                    </div>
                    <div class="detail-row" style="font-weight: bold; margin-top: 4px; border-top: 1px dashed #999; padding-top: 4px;">
                        <span>Amount:</span>
                        <span>Rs. {{ number_format($productItem['amount'] ?? 0, 2) }}</span>
                    </div>
                </div>
            @endforeach
        @else
            <div style="padding: 8px; color: #666; font-size: 11px;">No products found</div>
        @endif
    </div>

    <div class="divider"></div>

    <div class="amount-section">
        <div class="amount-label">Total Amount Paid</div>
        <div class="amount-value">Rs. {{ number_format($totalAmount, 2) }}</div>
    </div>

    <div class="payment-details">
        @if($payment->payment_method)
        <div class="detail-row">
            <span><strong>Payment Method:</strong></span>
            <span>{{ $payment->payment_method }}</span>
        </div>
        @endif
        <div class="detail-row">
            <span><strong>Status:</strong></span>
            <span style="text-transform: uppercase;">{{ $payment->status }}</span>
        </div>
        @if($payment->description)
        <div class="detail-row" style="margin-top: 8px;">
            <span><strong>Description:</strong></span>
        </div>
        <div class="detail-row">
            <span style="font-size: 10px;">{{ $payment->description }}</span>
        </div>
        @endif
    </div>

    <div class="divider"></div>

    <div class="footer">
        <div class="thank-you">Thank You!</div>
        <div>This is a computer generated receipt</div>
        <div style="margin-top: 5px;">{{ now()->format('d M Y h:i A') }}</div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>

