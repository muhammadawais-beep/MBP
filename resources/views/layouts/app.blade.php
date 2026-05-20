<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MBP Cleaning - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; width: 250px; background: #1e293b; position: fixed; top: 0; left: 0; z-index: 100; overflow-y: auto; transition: all .3s; }
        .sidebar .brand { padding: 1rem; background: #0f172a; border-bottom: 1px solid #334155; }
        .sidebar .brand h6 { color: #38bdf8; font-weight: 700; margin: 0; font-size: .85rem; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar .brand small { color: #64748b; font-size: .72rem; }
        .nav-section { padding: .6rem 1rem .2rem; color: #475569; font-size: .68rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; }
        .sidebar .nav-link { color: #94a3b8; padding: .42rem 1rem; border-radius: 6px; margin: 1px 8px; font-size: .84rem; display: flex; align-items: center; gap: .55rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #334155; }
        .sidebar .nav-link i { font-size: .95rem; width: 1.1rem; }
        .main-content { margin-left: 250px; min-height: 100vh; }
        .topbar { background: #fff; border-bottom: 1px solid #e2e8f0; padding: .7rem 1.5rem; }
        .page-content { padding: 1.5rem; }
        .card { border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,.05); border-radius: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid #e2e8f0; font-weight: 600; border-radius: 10px 10px 0 0 !important; }
        .table th { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #64748b; background: #f8fafc; }
        .stat-card { border-left: 4px solid; }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.green { border-left-color: #10b981; }
        .stat-card.orange { border-left-color: #f59e0b; }
        .stat-card.red { border-left-color: #ef4444; }
        .stat-card.purple { border-left-color: #8b5cf6; }
        .badge { font-size: .73rem; }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="brand">
        <h6><i class="bi bi-bag-fill me-1"></i> MyBagPack</h6>
        <small>Cleaning Inventory System</small>
    </div>
    <nav class="py-2">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section mt-1">Procurement</div>
        <a href="{{ route('purchase-orders.index') }}" class="nav-link {{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Purchase Orders
        </a>
        <a href="{{ route('grns.index') }}" class="nav-link {{ request()->routeIs('grns.*') ? 'active' : '' }}">
            <i class="bi bi-box-arrow-in-down"></i> Goods Received (GRN)
        </a>

        <div class="nav-section mt-1">Sales & Delivery</div>
        <a href="{{ route('delivery-orders.index') }}" class="nav-link {{ request()->routeIs('delivery-orders.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Delivery Orders
        </a>

        <div class="nav-section mt-1">Finance</div>
        <a href="{{ route('purchase-invoices.index') }}" class="nav-link {{ request()->routeIs('purchase-invoices.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Purchase Invoices
        </a>
        <a href="{{ route('sales-invoices.index') }}" class="nav-link {{ request()->routeIs('sales-invoices.*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i> Sales Invoices
        </a>

        <div class="nav-section mt-1">Inventory</div>
        <a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i> Stock Levels
        </a>

        <div class="nav-section mt-1">Master Data</div>
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-basket"></i> Products
        </a>
        <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Categories
        </a>
        <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Suppliers
        </a>
        <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Customers
        </a>

        <div class="nav-section mt-1">Reports</div>
        <a href="{{ route('reports.stock') }}" class="nav-link {{ request()->routeIs('reports.stock') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Stock Report
        </a>
        <a href="{{ route('reports.purchases') }}" class="nav-link {{ request()->routeIs('reports.purchases') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> Purchase Report
        </a>
        <a href="{{ route('reports.sales') }}" class="nav-link {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i> Sales Report
        </a>

        @if(auth()->user() && auth()->user()->role === 'admin')
        <div class="nav-section mt-1">Admin</div>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Users
        </a>
        @endif

        <div class="pb-3"></div>
    </nav>
</div>

<div class="main-content">
    <div class="topbar d-flex align-items-center justify-content-between">
        <h6 class="mb-0 fw-semibold">@yield('title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-3">
            @auth
            <span class="badge bg-{{ auth()->user()->role === 'admin' ? 'danger' : (auth()->user()->role === 'accountant' ? 'primary' : 'success') }} text-uppercase">
                {{ auth()->user()->role }}
            </span>
            <span class="text-muted small fw-medium">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
            @endauth
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
