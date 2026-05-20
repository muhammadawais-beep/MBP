@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="row g-3">
<div class="col-md-4">
    <div class="card">
        <div class="card-header">Add Category</div>
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-medium">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium">Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Save Category</button>
            </form>
        </div>
    </div>
</div>
<div class="col-md-8">
    <div class="card">
        <div class="card-header">All Categories</div>
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead><tr><th>#</th><th>Name</th><th>Description</th><th>Products</th><th></th></tr></thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-medium">{{ $category->name }}</td>
                        <td class="text-muted small">{{ $category->description ?? '-' }}</td>
                        <td><span class="badge bg-secondary">{{ $category->products_count }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2">Del</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection
