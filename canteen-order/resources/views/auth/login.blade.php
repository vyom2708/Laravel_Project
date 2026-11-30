@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h4 class="text-center">Canteen Order System</h4>
            <p class="text-center text-muted">Admin Login</p>

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <label class="form-label">E-mail address</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <label class="form-label mt-3">Password</label>
                <input type="password" name="password" class="form-control">

                <div class="form-check mt-3">
                    <input type="checkbox" name="remember" id="remember"
                           class="form-check-input">
                    <label for="remember" class="form-check-label">
                        Remember me
                    </label>
                </div>
                <button class="btn btn-primary w-100 mt-3">Login</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
