@extends('admin.layouts.app')
@section('title', 'Tambah Reseller Baru')

@section('content')
    <h1>Tambah Reseller Baru</h1>
    <form action="{{ route('admin.resellers.store') }}" method="POST">
        @csrf
        @include('admin.resellers._form')
    </form>
@endsection
