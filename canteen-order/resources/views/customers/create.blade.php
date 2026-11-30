@extends('layouts.app')
@section('title', 'Add Customer')

@section('content')
<h4 class="mb-3">Add Customer</h4>
<form method="POST" action="{{ route('customers.store') }}" novalidate>
    @include('customers._form')
</form>
@endsection
