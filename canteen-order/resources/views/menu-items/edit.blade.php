@extends('layouts.app')
@section('title', 'Edit Menu Item')

@section('content')
<h4 class="mb-3">Edit Menu Item</h4>
<form method="POST" action="{{ route('menu-items.update', $menuItem) }}"
      novalidate>
    @method('PUT')
    @include('menu-items._form')
</form>
@endsection
