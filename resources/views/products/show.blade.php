@extends('layouts.app')
@section('title', 'Product - ' . $product->name)
@section('content')
<div class="row g-3">
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        {{ $product->name }}
        <div>
            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><div class="small text-muted">SKU</div><div class="fw-semibold">{{ $product->sku ?? 'N/A' }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Category</div><div class="fw-semibold">{{ $product->category->name }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Unit</div><div class="fw-semibold">{{ $product->unit->name }} ({{ $product->unit->abbreviation }})</div></div>
            <div class="col-md-4"><div class="small text-muted">Unit Price</div><div class="fw-semibold">RM {{ number_format($product->unit_price, 2) }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Reorder Level</div><div class="fw-semibold">{{ $product->reorder_level }} {{ $product->unit->abbreviation }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Current Stock</div>
                <div class="fw-semibold {{ ($product->inventory->quantity_on_hand ?? 0) <= $product->reorder_level ? 'text-danger' : 'text-success' }}">
                    {{ number_format($product->inventory->quantity_on_hand ?? 0, 2) }} {{ $product->unit->abbreviation }}
                </div>
            </div>
            @if($product->description)
            <div class="col-md-12"><div class="small text-muted">Description</div><div>{{ $product->description }}</div></div>
            @endif
        </div>
    </div>
</div>

@if($recentTransactions->count())
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Recent Transactions
        <a href="{{ route('inventory.transactions', $product) }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Date</th><th>Type</th><th class="text-end">Qty</th><th class="text-end">Balance</th></tr></thead>
            <tbody>
                @foreach($recentTransactions as $txn)
                <tr>
                    <td>{{ $txn->transaction_date->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $txn->transaction_type === 'purchase' ? 'success' : 'primary' }}">{{ ucfirst($txn->transaction_type) }}</span></td>
                    <td class="text-end {{ $txn->quantity >= 0 ? 'text-success' : 'text-danger' }}">{{ $txn->quantity >= 0 ? '+' : '' }}{{ $txn->quantity }}</td>
                    <td class="text-end">{{ $txn->balance_quantity }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
</div>
</div>
@endsection
