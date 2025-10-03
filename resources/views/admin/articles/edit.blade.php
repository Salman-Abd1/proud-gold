@extends('admin.layouts.app')
@section('title', 'Edit Artikel')

@section('content')
    <h1>Edit Artikel: {{ $article->title }}</h1>
    <form action="{{ route('admin.articles.update', $article) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.articles._form', ['article' => $article])
    </form>
@endsection
