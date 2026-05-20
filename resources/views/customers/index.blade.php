@extends('layouts.app')
@section('title', 'Customers')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Customer</a>
</div>
<div class="card">
    <div class="card-header">All Customers</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead><tr><th>Name</th><th>Contact Person</th><th>Phone</th><th>Email</th><th>Address</th><th></th></tr></thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td class="fw-medium">{{ $customer->name }}</td>
                    <td>{{ $customer->contact_person }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->email }}</td>
                    <td class="small text-muted">{{ \Str::limit($customer->address, 40) }}</td>
                    <td class="text-end">
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete customer?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger py-0 px-2">Del</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="card-footer">{{ $customers->links() }}</div>
    @endif
</div>
@endsection
