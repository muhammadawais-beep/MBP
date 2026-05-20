@extends('layouts.app')
@section('title', 'User - ' . $user->name)
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card">
    <div class="card-header d-flex justify-content-between">
        User Details
        <div>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="mb-3"><div class="small text-muted">Name</div><div class="fw-semibold">{{ $user->name }}</div></div>
        <div class="mb-3"><div class="small text-muted">Email</div><div>{{ $user->email }}</div></div>
        <div class="mb-3"><div class="small text-muted">Role</div>
            <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'accountant' ? 'primary' : 'success') }}">{{ ucfirst($user->role) }}</span>
        </div>
        <div class="mb-3"><div class="small text-muted">Member Since</div><div>{{ $user->created_at->format('d M Y') }}</div></div>
    </div>
</div>
</div></div>
@endsection
