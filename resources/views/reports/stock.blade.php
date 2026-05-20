@extends('layouts.app')
@section('title', 'Stock Report')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Stock Report</h5>
    <a href="{{ route('reports.stock.pdf') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-file-pdf me-1"></i>Export PDF
    </a>
</div>

@if($lowStockCount > 0)
<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>{{ $lowStockCount }} products are at or below reorder level.
</div>
@endif

<div class="card">
    <div class="card-header">Current Stock Levels — {{ now()->format('d M Y H:i') }}</div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered mb-0">
            <thead class="table-light">
                <tr><th>SKU</th><th>Product</th><th>Category</th><th class="text-center">On Hand</th><th class="text-center">Reorder Level</th><th>Unit</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($inventories as $inv)
                @php $isLow = $inv->quantity_on_hand <= $inv->product->reorder_level; @endphp
                <tr>
                    <td class="small">{{ $inv->product->sku ?? '-' }}</td>
                    <td class="fw-medium">{{ $inv->product->name }}</td>
                    <td>{{ $inv->product->category->name }}</td>
                    <td class="text-center fw-semibold">{{ number_format($inv->quantity_on_hand, 0) }}</td>
                    <td class="text-center">{{ $inv->product->reorder_level }}</td>
                    <td>{{ $inv->product->unit->abbreviation }}</td>
                    <td>
                        @if($isLow)
                        <span class="badge bg-danger">Low Stock</span>
                        @else
                        <span class="badge bg-success">OK</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
