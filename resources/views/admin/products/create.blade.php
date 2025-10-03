@extends('admin.layouts.app')
@section('title', 'Tambah Produk Baru')

@section('content')
    <h1>Tambah Produk Baru</h1>

    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        @include('admin.products._form')
    </form>
@endsection


