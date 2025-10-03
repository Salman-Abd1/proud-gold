@extends('layouts.app')
@section('title', 'Beranda - Proud Gold')
@section('content')
<div class="container">
    <!-- Hero Section -->
    <section class="py-5 text-center bg-light rounded mb-5">
        <div class="container">
            <h1 class="display-4 fw-bold text-gold">Investasi Emas Terpercaya</h1>
            <p class="lead text-muted">Harga transparan, kualitas terjamin, pelayanan profesional</p>
            <a href="{{ route('products.index') }}" class="btn btn-lg bg-gold text-dark fw-bold mt-3">
                <i class="fas fa-shopping-cart me-2"></i>Lihat Semua Produk
            </a>
        </div>
    </section>
    <!-- Produk Unggulan -->
    <section class="mb-5">
        <h2 class="text-center mb-4"><i class="fas fa-crown me-2"></i>Produk Unggulan</h2>
        <div class="row">
            @forelse($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card card-hover h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="text-muted">{{ $product->weight }} gram</p>
                        <h4 class="text-gold fw-bold">Rp{{ number_format($product->price, 0, ',', '.') }}</h4>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-gold mt-3">
                            Detail Produk
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-center text-muted">Produk unggulan akan segera hadir.</p>
            </div>
            @endforelse
        </div>
    </section>
    <!-- Grafik Harga -->
    <section class="mb-5">
        @php
            $chartLabels = $priceHistories->pluck('date')->map(fn($date) => \Carbon\Carbon::parse($date)->format('d M'));
            $chartData = $priceHistories->pluck('price');
        @endphp
        @include('components.price-chart', ['chartLabels' => $chartLabels, 'chartData' => $chartData])
    </section>
    <!-- Testimonial -->
    <section>
        <h2 class="text-center mb-4"><i class="fas fa-comments me-2"></i>Testimonial Pelanggan</h2>
        <div class="row">
            @forelse($testimonials as $testimonial)
                @include('components.testimonial-card', ['testimonial' => $testimonial])
            @empty
            <div class="col-12">
                <p class="text-center text-muted">Jadilah yang pertama memberikan testimoni!</p>
            </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
@push('styles')
<style>
.text-gold { color: #d4af37; }
.btn-outline-gold {
    color: #d4af37;
    border-color: #d4af37;
}
.btn-outline-gold:hover {
    background-color: #d4af37;
    color: white;
}
</style>
@endpush

