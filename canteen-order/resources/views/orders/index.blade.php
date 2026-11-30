@extends('layouts.app')
@section('title', 'Orders')

@section('content')
@php
    $badge = ['Pending'=>'secondary','Preparing'=>'warning','Ready'=>'info','Completed'=>'success','Cancelled'=>'danger'];
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Orders</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">
        + New Order
    </a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}"
               class="form-control"
               placeholder="Order no. or customer name">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All statuses</option>
            @foreach (\App\Models\Order::STATUSES as $status)
                <option @selected(request('status') == $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Filter</button>
        <a href="{{ route('orders.index') }}"
           class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered table-striped align-middle bg-white">
    <thead class="table-light">
        <tr>
            <th>Order No</th><th>Customer</th><th>Date</th>
            <th>Amount (Rs.)</th><th>Payment</th><th>Status</th>
            <th width="190">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($orders as $order)
        <tr>
            <td>{{ $order->order_no }}</td>
            <td>{{ $order->customer->name }}</td>
            <td>{{ $order->order_date->format('d-m-Y H:i') }}</td>
            <td>{{ number_format($order->total_amount, 2) }}</td>
            <td>
                <span class="badge bg-{{ $order->payment_status == 'Paid' ? 'success' : 'danger' }}">
                    {{ $order->payment_status }}
                </span>
            </td>
            <td>
                <span class="badge bg-{{ $badge[$order->status] }}">
                    {{ $order->status }}
                </span>
            </td>
            <td>
                <a href="{{ route('orders.show', $order) }}"
                   class="btn btn-sm btn-info">View</a>
                <a href="{{ route('orders.edit', $order) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('orders.destroy', $order) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this order?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center">No orders found.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $orders->links() }}
@endsection
