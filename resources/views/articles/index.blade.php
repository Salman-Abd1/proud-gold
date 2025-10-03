@extends('layouts.app')
@section('title', 'Artikel - Proud Gold')

@section('content')
<div class="container">
    <h1 class="text-center mb-5">Artikel Terbaru</h1>

    <div class="row">
        @forelse($articles as $article)
        <div class="col-md-6 mb-4">
            <div class="card card-hover h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $article->title }}</h5>
                    <p class="text-muted small">{{ $article->created_at->format('d M Y') }} oleh {{ $article->admin->name ?? 'Admin' }}</p>
                    <p>{{ Str::limit(strip_tags($article->description), 150) }}</p>
                    <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-sm bg-gold text-dark">
                        Baca Selengkapnya
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">Belum ada artikel yang dipublikasikan.</p>
        </div>
        @endforelse
    </div>
    <div class="d-flex justify-content-center">
        {{ $articles->links() }}
    </div>
</div>
@endsection
