@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Categories</h4>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        + Add Category
    </a>
</div>

<table class="table table-bordered table-striped align-middle bg-white">
    <thead class="table-light">
        <tr>
            <th width="60">#</th><th>Name</th><th>Description</th>
            <th>Items</th><th>Status</th><th width="170">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($categories as $category)
        <tr>
            <td>{{ $categories->firstItem() + $loop->index }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->description }}</td>
            <td>{{ $category->menu_items_count }}</td>
            <td>
                @if ($category->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </td>
            <td>
                <a href="{{ route('categories.edit', $category) }}"
                   class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('categories.destroy', $category) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this category?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">No categories found.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $categories->links() }}
@endsection
