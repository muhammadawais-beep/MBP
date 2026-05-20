<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Stock Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin-bottom: 5px; }
        .subtitle { color: #666; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e293b; color: white; padding: 6px 8px; text-align: left; }
        td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) { background: #f9fafb; }
        .low { color: #dc2626; font-weight: bold; }
        .ok { color: #16a34a; }
        .summary { margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>MBP Cleaning Inventory - Stock Report</h1>
    <div class="subtitle">Generated on: {{ now()->format('d M Y H:i') }}</div>
    <div class="summary">
        Total Products: {{ $inventories->count() }} | Low Stock Items: {{ $lowStockCount }}
    </div>
    <table>
        <thead>
            <tr><th>SKU</th><th>Product</th><th>Category</th><th>Unit</th><th>On Hand</th><th>Reorder Level</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($inventories as $inv)
            @php $isLow = $inv->quantity_on_hand <= $inv->product->reorder_level; @endphp
            <tr>
                <td>{{ $inv->product->sku ?? '-' }}</td>
                <td>{{ $inv->product->name }}</td>
                <td>{{ $inv->product->category->name }}</td>
                <td>{{ $inv->product->unit->abbreviation }}</td>
                <td>{{ number_format($inv->quantity_on_hand, 0) }}</td>
                <td>{{ $inv->product->reorder_level }}</td>
                <td class="{{ $isLow ? 'low' : 'ok' }}">{{ $isLow ? 'LOW STOCK' : 'OK' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
