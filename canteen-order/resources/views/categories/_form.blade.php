@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Category name *</label>
        <input type="text" name="name" maxlength="100"
               value="{{ old('name', $category->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Description</label>
        <input type="text" name="description" maxlength="500"
               value="{{ old('description', $category->description ?? '') }}"
               class="form-control @error('description') is-invalid @enderror">
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-12">
        <input type="hidden" name="is_active" value="0">
        <div class="form-check">
            <input type="checkbox" name="is_active" value="1" id="is_active"
                   class="form-check-input"
                   @checked(old('is_active', $category->is_active ?? true))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-success">Save</button>
    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">Cancel</a>
</div>
