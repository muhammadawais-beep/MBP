<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Purchase Report</title>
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
    <h1>MBP Cleaning - Purchase Report</h1>
    <div class="subtitle">Period: {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} to {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</div>
    <div class="subtitle">Generated on: {{ now()->format('d M Y H:i') }}</div>
    <table>
        <thead>
            <tr><th>PO Number</th><th>Supplier</th><th>Date</th><th>Status</th><th>Value (RM)</th></tr>
        </thead>
        <tbody>
            @foreach($purchaseOrders as $po)
            <tr>
                <td>{{ $po->po_number }}</td>
                <td>{{ $po->supplier->name }}</td>
                <td>{{ $po->order_date->format('d M Y') }}</td>
                <td>{{ ucfirst($po->status) }}</td>
                <td>RM {{ number_format($po->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4">TOTAL</td>
                <td>RM {{ number_format($totalValue, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
