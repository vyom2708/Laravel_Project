@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Customers</h4>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        + Add Customer
    </a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}"
               class="form-control"
               placeholder="Search by name, phone or ID">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Search</button>
        <a href="{{ route('customers.index') }}"
           class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered table-striped align-middle bg-white">
    <thead class="table-light">
        <tr>
            <th>Name</th><th>Type</th><th>ID / Enrollment</th>
            <th>Phone</th><th>E-mail</th><th width="170">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($customers as $customer)
        <tr>
            <td>{{ $customer->name }}</td>
            <td><span class="badge bg-primary">{{ $customer->customer_type }}</span></td>
            <td>{{ $customer->identifier ?: '-' }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->email ?: '-' }}</td>
            <td>
                <a href="{{ route('customers.edit', $customer) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('customers.destroy', $customer) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this customer?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No customers found.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $customers->links() }}
@endsection
