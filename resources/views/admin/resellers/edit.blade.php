@extends('admin.layouts.app')
@section('title', 'Edit Reseller')

@section('content')
    <h1>Edit Reseller: {{ $reseller->name }}</h1>
    <form action="{{ route('admin.resellers.update', $reseller) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.resellers._form', ['reseller' => $reseller])
    </form>
@endsection
