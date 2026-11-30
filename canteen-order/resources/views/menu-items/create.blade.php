@extends('layouts.app')
@section('title', 'Add Menu Item')

@section('content')
<h4 class="mb-3">Add Menu Item</h4>
<form method="POST" action="{{ route('menu-items.store') }}" novalidate>
    @include('menu-items._form')
</form>
@endsection
