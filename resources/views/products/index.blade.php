@extends('layouts.app')
@section('title', 'Produk - Proud Gold')
@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold"><i class="fas fa-boxes-stacked me-2"></i>Produk Emas Kami</h1>
        <p class="lead text-muted">Temukan berbagai pilihan emas batangan berkualitas tinggi.</p>
    </div>

    <div class="row">
        @forelse($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card card-hover h-100 text-center">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted">{{ $product->weight }} gram</p>
                    <h4 class="text-gold fw-bold mb-3">Rp{{ number_format($product->price, 0, ',', '.') }}</h4>
                    <div class="mt-auto">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-gold mb-2 w-100">
                            <i class="fas fa-info-circle me-2"></i>Lihat Detail
                        </a>
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="d-grid">
                            @csrf
                            <button type="submit" class="btn bg-gold text-dark">
                                <i class="fas fa-shopping-cart me-2"></i>Tambah
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <p class="text-muted">Saat ini belum ada produk yang tersedia.</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Paginasi -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
