@extends('layouts.app')
@section('title', $article->title . ' - Proud Gold')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h1>{{ $article->title }}</h1>
                    <p class="text-muted mb-4">
                        <i class="far fa-clock me-2"></i>Dipublikasikan pada {{ $article->created_at->format('d M Y') }}
                        @if($article->admin)
                            <span class="ms-3"><i class="fas fa-user me-2"></i>oleh {{ $article->admin->name }}</span>
                        @endif
                    </p>
                    <div class="article-content">
                        {!! $article->description !!}
                    </div>
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary mt-4">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Artikel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
