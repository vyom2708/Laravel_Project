@extends('layouts.app')
@section('title', 'Update Order')

@section('content')
<h4 class="mb-3">Update Order {{ $order->order_no }}</h4>

<form method="POST" action="{{ route('orders.update', $order) }}" novalidate>
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Status *</label>
            <select name="status"
                class="form-select @error('status') is-invalid @enderror">
                @foreach (\App\Models\Order::STATUSES as $status)
                    <option @selected(old('status', $order->status) == $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-3">
            <label class="form-label">Payment method *</label>
            <select name="payment_method" class="form-select">
                @foreach (\App\Models\Order::METHODS as $method)
                    <option @selected(old('payment_method',
                        $order->payment_method) == $method)>
                        {{ $method }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Payment status *</label>
            <select name="payment_status" class="form-select">
                @foreach (\App\Models\Order::PAYMENT_STATUSES as $ps)
                    <option @selected(old('payment_status',
                        $order->payment_status) == $ps)>
                        {{ $ps }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Remarks</label>
            <input type="text" name="remarks" maxlength="255"
                   value="{{ old('remarks', $order->remarks) }}"
                   class="form-control">
        </div>
    </div>
    <div class="mt-4">
        <button class="btn btn-success">Update</button>
        <a href="{{ route('orders.show', $order) }}"
           class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
