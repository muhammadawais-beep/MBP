<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin-bottom: 5px; }
        .subtitle { color: #666; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e293b; color: white; padding: 6px 8px; text-align: left; }
        td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) { background: #f9fafb; }
        .total-row td { font-weight: bold; background: #f1f5f9; }
    </style>
</head>
<body>
    <h1>MBP Cleaning - Sales Report</h1>
    <div class="subtitle">Period: {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} to {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</div>
    <div class="subtitle">Generated on: {{ now()->format('d M Y H:i') }}</div>
    <table>
        <thead>
            <tr><th>DO Number</th><th>Customer</th><th>Delivery Date</th><th>Value (RM)</th></tr>
        </thead>
        <tbody>
            @foreach($deliveryOrders as $do)
            <tr>
                <td>{{ $do->do_number }}</td>
                <td>{{ $do->customer->name }}</td>
                <td>{{ $do->delivery_date->format('d M Y') }}</td>
                <td>RM {{ number_format($do->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3">TOTAL</td>
                <td>RM {{ number_format($totalValue, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
