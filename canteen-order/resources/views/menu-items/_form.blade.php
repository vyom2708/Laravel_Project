@csrf
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Category *</label>
        <select name="category_id"
                class="form-select @error('category_id') is-invalid @enderror">
            <option value="">-- Select --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id',
                        $menuItem->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Item name *</label>
        <input type="text" name="name" maxlength="150"
               value="{{ old('name', $menuItem->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Price (Rs.) *</label>
        <input type="number" step="0.01" min="1" name="price"
               value="{{ old('price', $menuItem->price ?? '') }}"
               class="form-control @error('price') is-invalid @enderror">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Stock quantity *</label>
        <input type="number" min="0" name="stock_qty"
               value="{{ old('stock_qty', $menuItem->stock_qty ?? 0) }}"
               class="form-control @error('stock_qty') is-invalid @enderror">
        @error('stock_qty')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <input type="hidden" name="is_available" value="0">
        <div class="form-check">
            <input type="checkbox" name="is_available" value="1"
                   id="is_available" class="form-check-input"
                   @checked(old('is_available',
                       $menuItem->is_available ?? true))>
            <label class="form-check-label" for="is_available">
                Available for sale
            </label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" maxlength="500"
            class="form-control @error('description') is-invalid @enderror"
            >{{ old('description', $menuItem->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mt-4">
    <button class="btn btn-success">Save</button>
    <a href="{{ route('menu-items.index') }}"
       class="btn btn-secondary">Cancel</a>
</div>
