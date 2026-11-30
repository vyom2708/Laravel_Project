@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name *</label>
        <input type="text" name="name" maxlength="100"
               value="{{ old('name', $customer->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Customer type *</label>
        <select name="customer_type"
            class="form-select @error('customer_type') is-invalid @enderror">
            @foreach (\App\Models\Customer::TYPES as $type)
                <option value="{{ $type }}"
                    @selected(old('customer_type',
                        $customer->customer_type ?? 'Student') == $type)>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        @error('customer_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">ID / Enrollment number</label>
        <input type="text" name="identifier" maxlength="30"
               value="{{ old('identifier', $customer->identifier ?? '') }}"
               class="form-control @error('identifier') is-invalid @enderror">
        @error('identifier')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone (10 digits) *</label>
        <input type="text" name="phone" maxlength="10"
               value="{{ old('phone', $customer->phone ?? '') }}"
               class="form-control @error('phone') is-invalid @enderror">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" maxlength="255"
               value="{{ old('email', $customer->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<div class="mt-4">
    <button class="btn btn-success">Save</button>
    <a href="{{ route('customers.index') }}"
       class="btn btn-secondary">Cancel</a>
</div>
