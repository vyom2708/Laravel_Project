@extends('layouts.app')
@section('title', 'Menu Items')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Menu Items</h4>
    <a href="{{ route('menu-items.create') }}" class="btn btn-primary">
        + Add Item
    </a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}"
               class="form-control" placeholder="Search by item name">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Search</button>
        <a href="{{ route('menu-items.index') }}"
           class="btn btn-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered table-striped align-middle bg-white">
    <thead class="table-light">
        <tr>
            <th>Item name</th><th>Category</th><th>Price (Rs.)</th>
            <th>Stock</th><th>Availability</th><th width="170">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->category->name }}</td>
            <td>{{ number_format($item->price, 2) }}</td>
            <td>{{ $item->stock_qty }}</td>
            <td>
                @if ($item->is_available)
                    <span class="badge bg-success">Available</span>
                @else
                    <span class="badge bg-danger">Unavailable</span>
                @endif
            </td>
            <td>
                <a href="{{ route('menu-items.edit', $item) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('menu-items.destroy', $item) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this item?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">No menu items found.</td>
        </tr>
    @endforelse
    </tbody>
</table>

{{ $items->links() }}
@endsection
