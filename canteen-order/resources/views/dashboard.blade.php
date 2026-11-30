@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h4 class="mb-3">Dashboard</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-primary"><div class="card-body">
        <div class="text-muted">Today's Orders</div>
        <div class="fs-3 fw-bold">{{ $todayOrders }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-success"><div class="card-body">
        <div class="text-muted">Today's Sales</div>
        <div class="fs-3 fw-bold">Rs. {{ number_format($todaySales, 2) }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-warning"><div class="card-body">
        <div class="text-muted">Pending / Preparing</div>
        <div class="fs-3 fw-bold">{{ $pendingCount }}</div>
    </div></div></div>
    <div class="col-md-3"><div class="card border-info"><div class="card-body">
        <div class="text-muted">Menu Items / Customers</div>
        <div class="fs-3 fw-bold">{{ $menuCount }} / {{ $customerCount }}</div>
    </div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <h6>Recent Orders</h6>
        <table class="table table-bordered bg-white">
            <thead class="table-light">
                <tr><th>Order No</th><th>Customer</th><th>Amount</th>
                    <th>Status</th></tr>
            </thead>
            <tbody>
            @forelse ($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('orders.show', $order) }}">{{ $order->order_no }}</a></td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->status }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No orders yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="col-md-5">
        <h6>Low Stock Items (5 or fewer)</h6>
        <table class="table table-bordered bg-white">
            <thead class="table-light">
                <tr><th>Item</th><th>Category</th><th>Stock</th></tr>
            </thead>
            <tbody>
            @forelse ($lowStock as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>{{ $item->stock_qty }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center">All items are well stocked.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
