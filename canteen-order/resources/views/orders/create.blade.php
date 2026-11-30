@extends('layouts.app')
@section('title', 'New Order')

@section('content')
<h4 class="mb-3">New Order</h4>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('orders.store') }}" novalidate>
    @csrf
    <div class="row g-3">
        <div class="col-md-5">
            <label class="form-label">Customer *</label>
            <select name="customer_id"
                class="form-select @error('customer_id') is-invalid @enderror">
                <option value="">-- Select customer --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}"
                        @selected(old('customer_id') == $customer->id)>
                        {{ $customer->name }} ({{ $customer->customer_type }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Payment method *</label>
            <select name="payment_method" class="form-select">
                @foreach (\App\Models\Order::METHODS as $method)
                    <option @selected(old('payment_method') == $method)>
                        {{ $method }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Remarks</label>
            <input type="text" name="remarks" maxlength="255"
                   value="{{ old('remarks') }}" class="form-control">
        </div>
    </div>

    <h6 class="mt-4">Order Items</h6>
    <table class="table table-bordered align-middle bg-white" id="itemsTable">
        <thead class="table-light">
            <tr><th>Menu item</th><th width="110">Price</th>
                <th width="110">Qty</th><th width="130">Subtotal</th>
                <th width="50"></th></tr>
        </thead>
        <tbody></tbody>
        <tfoot>
            <tr><th colspan="3" class="text-end">Grand Total (Rs.)</th>
                <th id="grandTotal">0.00</th><th></th></tr>
        </tfoot>
    </table>
    <button type="button" id="addRow"
            class="btn btn-outline-primary btn-sm">+ Add Item</button>

    <div class="mt-4">
        <button class="btn btn-success">Place Order</button>
        <a href="{{ route('orders.index') }}"
           class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
const menu = @json($menuItems->map(fn ($m) => [
    'id' => $m->id, 'name' => $m->name,
    'price' => $m->price, 'stock' => $m->stock_qty,
]));
const oldItems = @json(old('items', []));
const tbody = document.querySelector('#itemsTable tbody');
let index = 0;

function addRow(selectedId = '', qty = 1) {
    const i = index++;
    const options = menu.map(m =>
        `<option value="${m.id}" data-price="${m.price}"
            ${m.id == selectedId ? 'selected' : ''}>
            ${m.name} (Stock: ${m.stock})</option>`).join('');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><select name="items[${i}][menu_item_id]"
            class="form-select item-select">
            <option value="">-- Select item --</option>${options}</select></td>
        <td class="price">0.00</td>
        <td><input type="number" min="1" max="50" value="${qty}"
            name="items[${i}][quantity]" class="form-control qty"></td>
        <td class="subtotal">0.00</td>
        <td><button type="button"
            class="btn btn-sm btn-danger remove">&times;</button></td>`;
    tbody.appendChild(tr);
    recalc();
}

function recalc() {
    let total = 0;
    tbody.querySelectorAll('tr').forEach(tr => {
        const opt = tr.querySelector('.item-select').selectedOptions[0];
        const price = (opt && opt.dataset.price)
            ? parseFloat(opt.dataset.price) : 0;
        const qty = parseInt(tr.querySelector('.qty').value) || 0;
        tr.querySelector('.price').textContent = price.toFixed(2);
        tr.querySelector('.subtotal').textContent = (price * qty).toFixed(2);
        total += price * qty;
    });
    document.getElementById('grandTotal').textContent = total.toFixed(2);
}

document.getElementById('addRow').addEventListener('click', () => addRow());
tbody.addEventListener('input', recalc);
tbody.addEventListener('click', e => {
    if (e.target.classList.contains('remove')) {
        e.target.closest('tr').remove();
        recalc();
    }
});

if (Object.keys(oldItems).length) {
    Object.values(oldItems).forEach(l => addRow(l.menu_item_id, l.quantity));
} else {
    addRow();
}
</script>
@endpush
