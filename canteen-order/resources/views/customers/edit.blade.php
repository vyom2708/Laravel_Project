@extends('layouts.app')
@section('title', 'Edit Customer')

@section('content')
<h4 class="mb-3">Edit Customer</h4>
<form method="POST" action="{{ route('customers.update', $customer) }}"
      novalidate>
    @method('PUT')
    @include('customers._form')
</form>
@endsection
