@extends('layouts.app')
@section('title', 'Inventory Transactions - ' . $product->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h6 class="mb-0">{{ $product->name }}</h6>
        <small class="text-muted">{{ $product->category->name }} | {{ $product->unit->name }}</small>
    </div>
    <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary">Back to Inventory</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card stat-card blue">
            <div class="card-body py-3">
                <div class="small text-muted">Current Stock</div>
                <div class="fs-4 fw-bold">{{ number_format($product->inventory->quantity_on_hand ?? 0, 2) }}</div>
                <div class="small text-muted">{{ $product->unit->abbreviation }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card {{ ($product->inventory->quantity_on_hand ?? 0) <= $product->reorder_level ? 'red' : 'green' }}">
            <div class="card-body py-3">
                <div class="small text-muted">Reorder Level</div>
                <div class="fs-4 fw-bold">{{ $product->reorder_level }}</div>
                <div class="small {{ ($product->inventory->quantity_on_hand ?? 0) <= $product->reorder_level ? 'text-danger' : 'text-success' }}">
                    {{ ($product->inventory->quantity_on_hand ?? 0) <= $product->reorder_level ? 'REORDER NEEDED' : 'Stock OK' }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Transaction History</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead>
                <tr><th>Date</th><th>Type</th><th class="text-end">Quantity</th><th class="text-end">Balance</th><th class="text-end">Unit Cost</th><th>Reference</th><th>Notes</th></tr>
            </thead>
            <tbody>
                @forelse($transactions as $txn)
                <tr>
                    <td class="small">{{ $txn->transaction_date->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $txn->transaction_type === 'purchase' ? 'success' : ($txn->transaction_type === 'sale' ? 'primary' : 'secondary') }}">{{ ucfirst($txn->transaction_type) }}</span></td>
                    <td class="text-end {{ $txn->quantity >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $txn->quantity >= 0 ? '+' : '' }}{{ number_format($txn->quantity, 2) }}
                    </td>
                    <td class="text-end fw-semibold">{{ number_format($txn->balance_quantity, 2) }}</td>
                    <td class="text-end small">RM {{ number_format($txn->unit_cost, 2) }}</td>
                    <td class="small">{{ $txn->reference_type }} #{{ $txn->reference_id }}</td>
                    <td class="small text-muted">{{ $txn->notes }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No transactions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
