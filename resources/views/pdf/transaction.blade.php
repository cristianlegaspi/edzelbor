@php
    $transactions = $transactions ?? collect([$transaction]);
    $customer = $customer ?? $transaction->customer;

    $totalPayables = $transactions->sum('selling_total');
    $totalPayments = $transactions->sum('total_paid');
    $totalBalance = $transactions->sum('balance');
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Statement of Account</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #111827;
            margin: 24px;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-collapse: collapse;
        }

        .logo {
            width: 65px;
            height: 65px;
            object-fit: contain;
        }

        .company {
            font-size: 22px;
            font-weight: bold;
            color: #1e3a8a;
            text-transform: uppercase;
        }

        .document-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: right;
        }

        .muted {
            color: #6b7280;
            font-size: 9px;
        }

        .info-table,
        .summary-table,
        .soa-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td,
        .summary-table td {
            border: 1px solid #d1d5db;
            padding: 9px;
        }

        .label,
        .summary-label {
            font-size: 8px;
            color: #6b7280;
            text-transform: uppercase;
        }

        .value {
            font-size: 10px;
            font-weight: bold;
            margin-top: 3px;
        }

        .summary-table {
            margin-top: 14px;
            margin-bottom: 16px;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
            margin-top: 5px;
            text-align: right;
        }

        .paid {
            color: #166534;
        }

        .balance {
            color: #991b1b;
        }

        .soa-table th {
            background: #1e3a8a;
            color: white;
            border: 1px solid #1e3a8a;
            padding: 6px 4px;
            text-align: center;
            font-size: 8px;
            text-transform: uppercase;
        }

        .soa-table td {
            border: 1px solid #d1d5db;
            padding: 5px 4px;
            text-align: center;
        }

        .soa-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
        }

        .payment-table td {
            border: none;
            border-bottom: 1px solid #e5e7eb;
            padding: 4px 3px;
            font-size: 8px;
        }

        .payment-table tr:last-child td {
            border-bottom: none;
        }

        .text-left {
            text-align: left !important;
        }

        .text-right {
            text-align: right !important;
        }

        .total-row td {
            background: #eef2ff;
            font-weight: bold;
        }

        .balance-row td {
            background: #fef2f2;
            font-weight: bold;
            color: #991b1b;
        }

        .footer {
            margin-top: 26px;
            border-top: 1px solid #d1d5db;
            padding-top: 10px;
            font-size: 9px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>

<body>

<table class="header">
    <tr>
        <td style="width: 70%;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 75px;">
                        <img src="{{ public_path('images/edzelbor-logo.jpg') }}" class="logo">
                    </td>
                    <td>
                        <div class="company">Edzelbor Fuel Trading</div>
                        <div class="muted">Official Statement of Account</div>
                    </td>
                </tr>
            </table>
        </td>

        <td style="width: 30%;">
            <div class="document-title">Statement of Account</div>
            <div class="muted" style="text-align: right;">
                {{ now()->format('F Y') }}<br>
                Printed: {{ now()->format('F d, Y h:i A') }}
            </div>
        </td>
    </tr>
</table>

<table class="info-table">
    <tr>
        <td style="width: 50%;">
            <div class="label">Customer</div>
            <div class="value">{{ strtoupper($customer->customer_name ?? '-') }}</div>
        </td>

        <td style="width: 25%;">
            <div class="label">Total No. of P.O.</div>
            <div class="value">{{ $transactions->count() }}</div>
        </td>

        <td style="width: 25%;">
            <div class="label">SOA Date</div>
            <div class="value">{{ now()->format('F d, Y') }}</div>
        </td>
    </tr>
</table>

<table class="summary-table">
    <tr>
        <td style="width: 33.33%;">
            <div class="summary-label">Total Payables</div>
            <div class="summary-value">₱{{ number_format($totalPayables, 2) }}</div>
        </td>

        <td style="width: 33.33%;">
            <div class="summary-label">Total Payments</div>
            <div class="summary-value paid">₱{{ number_format($totalPayments, 2) }}</div>
        </td>

        <td style="width: 33.33%;">
            <div class="summary-label">Remaining Balance</div>
            <div class="summary-value balance">₱{{ number_format($totalBalance, 2) }}</div>
        </td>
    </tr>
</table>

<table class="soa-table">
    <thead>
        <tr>
            <th>ATL Date</th>
            <th>PO #</th>
            <th>ATL No.</th>
            <th>Driver</th>
            <th>Order</th>
            <th>Liters</th>
            <th>Price</th>
            <th>Payables</th>
            <th>Payment History</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($transactions as $index => $transaction)
            <tr>
                <td>
                    {{ $transaction->date_ordered ? \Carbon\Carbon::parse($transaction->date_ordered)->format('j-M') : '-' }}
                </td>

                <td>{{ $index + 1 }}</td>

                <td>{{ $transaction->atl_no ?? $transaction->transaction_number ?? '-' }}</td>

                <td class="text-left">{{ $transaction->driver ?? '-' }}</td>

                <td>{{ $transaction->order_no ?? '-' }}</td>

                <td class="text-right">{{ number_format($transaction->liters ?? 0, 0) }}</td>

                <td class="text-right">{{ number_format($transaction->selling_per_liter ?? 0, 2) }}</td>

                <td class="text-right">₱{{ number_format($transaction->selling_total ?? 0, 2) }}</td>

                <td style="padding: 0;">
                    <table class="payment-table">
                        <tr>
                            <td><strong>Date</strong></td>
                            <td><strong>Amount</strong></td>
                            <td><strong>Cheque #</strong></td>
                            <td><strong>Ref #</strong></td>
                            <td><strong>Remarks</strong></td>
                        </tr>

                        @forelse ($transaction->payments as $payment)
                            <tr>
                                <td>
                                    {{ $payment->payment_date
                                        ? \Carbon\Carbon::parse($payment->payment_date)->format('j-M')
                                        : '-' }}
                                </td>

                                <td class="text-right">
                                    ₱{{ number_format($payment->amount ?? 0, 2) }}
                                </td>

                                <td>{{ $payment->check_number ?? '-' }}</td>

                                <td>{{ $payment->reference_no ?? '-' }}</td>

                                <td>{{ $payment->remarks ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td>-</td>
                                <td class="text-right">₱0.00</td>
                                <td>-</td>
                                <td>-</td>
                                <td>No payment</td>
                            </tr>
                        @endforelse
                    </table>
                </td>
            </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="5" class="text-right">TOTAL</td>
            <td class="text-right">{{ number_format($transactions->sum('liters'), 0) }}</td>
            <td></td>
            <td class="text-right">₱{{ number_format($totalPayables, 2) }}</td>
            <td class="text-right">₱{{ number_format($totalPayments, 2) }}</td>
        </tr>

        <tr class="balance-row">
            <td colspan="8" class="text-right">REMAINING BALANCE</td>
            <td class="text-right">₱{{ number_format($totalBalance, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="footer">
    This Statement of Account is system-generated by Edzelbor Fuel Trading.
</div>

</body>
</html>