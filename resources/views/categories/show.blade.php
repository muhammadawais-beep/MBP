@extends('layouts.app')
@section('title', 'Category - ' . $category->name)
@section('content')
<div class="row justify-content-center"><div class="col-md-8">
<div class="card">
    <div class="card-header d-flex justify-content-between">
        {{ $category->name }}
        <div>
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <p>{{ $category->description ?? 'No description.' }}</p>
        <h6 class="fw-semibold">Products in this Category</h6>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>Name</th><th>SKU</th><th>Unit Price</th></tr></thead>
                <tbody>
                    @forelse($category->products as $product)
                    <tr>
                        <td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                        <td>{{ $product->sku ?? '-' }}</td>
                        <td>RM {{ number_format($product->unit_price, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-muted text-center">No products in this category.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div></div>
@endsection
