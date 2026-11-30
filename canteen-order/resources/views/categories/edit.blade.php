@extends('layouts.app')
@section('title', 'Edit Category')

@section('content')
<h4 class="mb-3">Edit Category</h4>
<form method="POST" action="{{ route('categories.update', $category) }}"
      novalidate>
    @method('PUT')
    @include('categories._form')
</form>
@endsection
