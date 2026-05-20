@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card blue h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Total Products</div>
                        <h3 class="fw-bold mt-1 mb-0">{{ $totalProducts }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-basket fs-4 text-primary"></i>
                    </div>
                </div>
                <a href="{{ route('products.index') }}" class="text-primary small text-decoration-none mt-2 d-block">View all &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card orange h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Pending POs</div>
                        <h3 class="fw-bold mt-1 mb-0">{{ $pendingPurchaseOrders }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-file-earmark-text fs-4 text-warning"></i>
                    </div>
                </div>
                <a href="{{ route('purchase-orders.index') }}" class="text-warning small text-decoration-none mt-2 d-block">View all &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card green h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Pending GRNs</div>
                        <h3 class="fw-bold mt-1 mb-0">{{ $pendingGrns }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-box-arrow-in-down fs-4 text-success"></i>
                    </div>
                </div>
                <a href="{{ route('grns.index') }}" class="text-success small text-decoration-none mt-2 d-block">View all &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card red h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Low Stock Items</div>
                        <h3 class="fw-bold mt-1 mb-0">{{ $lowStockCount }}</h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                    </div>
                </div>
                <a href="{{ route('inventory.index') }}" class="text-danger small text-decoration-none mt-2 d-block">View inventory &rarr;</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card purple">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Suppliers</div>
                    <h4 class="fw-bold mb-0">{{ $totalSuppliers }}</h4>
                </div>
                <i class="bi bi-building fs-2 text-purple opacity-50" style="color:#8b5cf6"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card blue">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Customers</div>
                    <h4 class="fw-bold mb-0">{{ $totalCustomers }}</h4>
                </div>
                <i class="bi bi-people fs-2 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card orange">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Unpaid Purchase Inv.</div>
                    <h4 class="fw-bold mb-0">RM {{ number_format($unpaidPurchaseInvoices, 2) }}</h4>
                </div>
                <i class="bi bi-receipt fs-2 text-warning opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card green">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold text-uppercase">Unpaid Sales Inv.</div>
                    <h4 class="fw-bold mb-0">RM {{ number_format($unpaidSalesInvoices, 2) }}</h4>
                </div>
                <i class="bi bi-receipt-cutoff fs-2 text-success opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    @if($lowStockProducts->count())
    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Low Stock Alerts</span>
                <span class="badge bg-danger">{{ $lowStockProducts->count() }}</span>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($lowStockProducts as $inv)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <div>
                            <div class="fw-medium small">{{ $inv->product->name }}</div>
                            <div class="text-muted" style="font-size:.75rem">Reorder: {{ $inv->product->reorder_level }} {{ $inv->product->unit->abbreviation }}</div>
                        </div>
                        <span class="badge bg-danger rounded-pill">{{ $inv->quantity_on_hand }} {{ $inv->product->unit->abbreviation }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <div class="col">
        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Recent Inventory Movements</div>
            <div class="card-body p-0">
                @if($recentTransactions->count())
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Qty</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $txn)
                            <tr>
                                <td class="small">{{ $txn->product->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $txn->transaction_type === 'purchase' ? 'success' : ($txn->transaction_type === 'sale' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($txn->transaction_type) }}
                                    </span>
                                </td>
                                <td class="small fw-medium {{ $txn->transaction_type === 'sale' ? 'text-danger' : 'text-success' }}">
                                    {{ $txn->transaction_type === 'sale' ? '-' : '+' }}{{ $txn->quantity }}
                                </td>
                                <td class="small text-muted">{{ \Carbon\Carbon::parse($txn->transaction_date)->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>No transactions yet
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
