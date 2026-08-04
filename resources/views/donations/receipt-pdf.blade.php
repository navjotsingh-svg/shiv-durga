<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Donation Receipt - {{ $donation->book_receipt_number }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #292524;
            line-height: 1.5;
        }
        .page {
            padding: 28px 32px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #7f1d1d;
            padding-bottom: 16px;
            margin-bottom: 22px;
        }
        .logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            margin-bottom: 8px;
        }
        .temple-name {
            font-size: 22px;
            font-weight: bold;
            color: #7f1d1d;
            margin-bottom: 4px;
        }
        .receipt-title {
            font-size: 14px;
            font-weight: bold;
            color: #44403c;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .receipt-no {
            margin-top: 10px;
            display: inline-block;
            background: #fef3c7;
            border: 1px solid #f59e0b;
            color: #92400e;
            padding: 4px 14px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
        }
        .amount-box {
            text-align: center;
            background: #ecfdf5;
            border: 2px solid #10b981;
            border-radius: 8px;
            padding: 16px;
            margin: 20px 0 24px;
        }
        .amount-label {
            font-size: 11px;
            color: #57534e;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .amount-value {
            font-size: 28px;
            font-weight: bold;
            color: #047857;
            margin-top: 4px;
        }
        table.details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.details td {
            padding: 8px 10px;
            border-bottom: 1px solid #f5f5f4;
            vertical-align: top;
        }
        table.details td.label {
            width: 38%;
            font-weight: bold;
            color: #78716c;
            background: #fafaf9;
        }
        table.details td.value {
            color: #1c1917;
        }
        .remarks {
            border: 1px solid #e7e5e4;
            border-radius: 6px;
            padding: 10px 12px;
            margin-bottom: 20px;
            background: #fafaf9;
        }
        .remarks-title {
            font-weight: bold;
            color: #78716c;
            margin-bottom: 4px;
            font-size: 11px;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 28px;
            padding-top: 14px;
            border-top: 1px dashed #d6d3d1;
            text-align: center;
            color: #78716c;
            font-size: 11px;
        }
        .thank-you {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            color: #7f1d1d;
            margin-top: 8px;
        }
        .meta {
            margin-top: 6px;
            font-size: 10px;
            color: #a8a29e;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            @if (file_exists(public_path('logo.jpeg')))
                <img src="{{ public_path('logo.jpeg') }}" alt="Logo" class="logo">
            @endif
            <div class="temple-name">{{ config('app.name') }}</div>
            <div class="receipt-title">Donation Receipt</div>
            <div class="receipt-no">Receipt No: {{ $donation->book_receipt_number }}</div>
        </div>

        <div class="amount-box">
            <div class="amount-label">Donation Amount</div>
            <div class="amount-value">{{ format_inr($donation->amount) }}</div>
        </div>

        <table class="details">
            <tr>
                <td class="label">Date</td>
                <td class="value">{{ $donation->donation_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Donor Name</td>
                <td class="value">{{ $donation->donor_name }}</td>
            </tr>
            @if ($donation->phone)
                <tr>
                    <td class="label">Phone Number</td>
                    <td class="value">{{ $donation->phone }}</td>
                </tr>
            @endif
            @if ($donation->flat_no)
                <tr>
                    <td class="label">Flat No.</td>
                    <td class="value">{{ $donation->flat_no }}</td>
                </tr>
            @endif
            <tr>
                <td class="label">Payment Mode</td>
                <td class="value">{{ $donation->payment_method }}</td>
            </tr>
            @if ($donation->reference_number)
                <tr>
                    <td class="label">Reference No.</td>
                    <td class="value">{{ $donation->reference_number }}</td>
                </tr>
            @endif
            @if ($donation->donation_amount_with)
                <tr>
                    <td class="label">Donation Amount With</td>
                    <td class="value">{{ $donation->donation_amount_with }}</td>
                </tr>
            @endif
            @if ($donation->amount_given_to_treasurer)
                <tr>
                    <td class="label">Given to Treasurer</td>
                    <td class="value">{{ $donation->amount_given_to_treasurer }}</td>
                </tr>
            @endif
            @if ($donation->collection_by)
                <tr>
                    <td class="label">Collection By</td>
                    <td class="value">{{ $donation->collection_by }}</td>
                </tr>
            @endif
            <tr>
                <td class="label">Recorded By</td>
                <td class="value">{{ $donation->user->name }}</td>
            </tr>
        </table>

        @if ($donation->remarks)
            <div class="remarks">
                <div class="remarks-title">Remarks</div>
                <div>{{ $donation->remarks }}</div>
            </div>
        @endif

        <div class="thank-you">Thank you for your generous donation!</div>

        <div class="footer">
            This is a computer-generated receipt from {{ config('app.name') }}.
            <div class="meta">Generated on {{ now()->format('d M Y, h:i A') }}</div>
        </div>
    </div>
</body>
</html>
