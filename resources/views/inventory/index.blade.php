@extends('layouts.app')
@section('title', 'Stock Overview')
@section('content')
@if($lowStockCount > 0)
<div class="alert alert-danger border-0">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>{{ $lowStockCount }} product(s)</strong> are at or below reorder level!
</div>
@endif
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Stock Levels</span>
        <a href="{{ route('reports.stock') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-text me-1"></i>Stock Report</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th class="text-center">On Hand</th>
                    <th class="text-center">Reserved</th>
                    <th class="text-center">Available</th>
                    <th class="text-center">Reorder Level</th>
                    <th>Last Updated</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventories as $inv)
                @php $isLow = $inv->quantity_on_hand <= $inv->product->reorder_level; @endphp
                <tr class="{{ $isLow ? 'table-danger' : '' }}">
                    <td class="fw-medium">
                        {{ $inv->product->name }}
                        @if($isLow)<span class="badge bg-danger ms-1">Low</span>@endif
                    </td>
                    <td class="small">{{ $inv->product->category->name }}</td>
                    <td class="small">{{ $inv->product->unit->abbreviation }}</td>
                    <td class="text-center fw-semibold">{{ number_format($inv->quantity_on_hand, 0) }}</td>
                    <td class="text-center text-muted">{{ number_format($inv->quantity_reserved, 0) }}</td>
                    <td class="text-center {{ ($inv->quantity_on_hand - $inv->quantity_reserved) <= 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($inv->quantity_on_hand - $inv->quantity_reserved, 0) }}
                    </td>
                    <td class="text-center">{{ $inv->product->reorder_level }}</td>
                    <td class="small text-muted">{{ $inv->last_updated ? \Carbon\Carbon::parse($inv->last_updated)->format('d M Y') : '-' }}</td>
                    <td>
                        <a href="{{ route('inventory.transactions', $inv->product) }}" class="btn btn-xs btn-outline-info btn-sm py-0">History</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No inventory records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($inventories->hasPages())
    <div class="card-footer">{{ $inventories->links() }}</div>
    @endif
</div>
@endsection
