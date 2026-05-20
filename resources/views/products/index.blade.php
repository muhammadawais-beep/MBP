@extends('layouts.app')
@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div></div>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Product</a>
</div>
<div class="card">
    <div class="card-header">All Products</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead><tr><th>SKU</th><th>Name</th><th>Category</th><th>Unit</th><th>Unit Price</th><th>Reorder Lvl</th><th>Stock</th><th></th></tr></thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td><span class="badge bg-secondary">{{ $product->sku }}</span></td>
                    <td class="fw-medium">{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '-' }}</td>
                    <td>{{ $product->unit->abbreviation ?? '-' }}</td>
                    <td>RM {{ number_format($product->unit_price, 2) }}</td>
                    <td>{{ $product->reorder_level }}</td>
                    <td>
                        @php $qty = $product->inventory->quantity_on_hand ?? 0; @endphp
                        <span class="badge bg-{{ $qty <= $product->reorder_level ? 'danger' : 'success' }}">{{ $qty }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-xs btn-outline-primary btn-sm py-0 px-2">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-outline-danger btn-sm py-0 px-2">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No products yet. <a href="{{ route('products.create') }}">Add one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="card-footer">{{ $products->links() }}</div>
    @endif
</div>
@endsection
