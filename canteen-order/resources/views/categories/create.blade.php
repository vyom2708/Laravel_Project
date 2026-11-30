@extends('layouts.app')
@section('title', 'Add Category')

@section('content')
<h4 class="mb-3">Add Category</h4>
<form method="POST" action="{{ route('categories.store') }}" novalidate>
    @include('categories._form')
</form>
@endsection
