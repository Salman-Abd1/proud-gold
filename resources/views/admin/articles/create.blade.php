@extends('admin.layouts.app')
@section('title', 'Tulis Artikel Baru')

@section('content')
    <h1>Tulis Artikel Baru</h1>
    <form action="{{ route('admin.articles.store') }}" method="POST">
        @csrf
        @include('admin.articles._form')
    </form>
@endsection
