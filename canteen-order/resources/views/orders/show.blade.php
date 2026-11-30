@extends('layouts.app')
@section('title', 'Order ' . $order->order_no)

@section('content')
<h4 class="mb-3">Order Details</h4>

<div class="card mb-3"><div class="card-body row">
    <div class="col-md-6">
        <p><strong>Order No:</strong> {{ $order->order_no }}</p>
        <p><strong>Customer:</strong> {{ $order->customer->name }}
           ({{ $order->customer->customer_type }})</p>
        <p><strong>Date:</strong>
           {{ $order->order_date->format('d-m-Y H:i') }}</p>
    </div>
    <div class="col-md-6">
        <p><strong>Status:</strong>
           <span class="badge bg-secondary">{{ $order->status }}</span></p>
        <p><strong>Payment:</strong> {{ $order->payment_method }} -
           {{ $order->payment_status }}</p>
        <p><strong>Remarks:</strong> {{ $order->remarks ?: '-' }}</p>
    </div>
</div></div>

<table class="table table-bordered bg-white">
    <thead class="table-light">
        <tr><th>#</th><th>Menu item</th><th>Unit price</th>
            <th>Qty</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
    @foreach ($order->items as $line)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $line->menuItem->name }}</td>
            <td>{{ number_format($line->unit_price, 2) }}</td>
            <td>{{ $line->quantity }}</td>
            <td>{{ number_format($line->subtotal, 2) }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="4" class="text-end">Total Amount (Rs.)</th>
            <th>{{ number_format($order->total_amount, 2) }}</th></tr>
    </tfoot>
</table>

<a href="{{ route('orders.edit', $order) }}"
   class="btn btn-warning">Update Status</a>
<a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>
@endsection
