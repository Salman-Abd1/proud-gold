@extends('layouts.app')
@section('title', $product->name . ' - Proud Gold')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-body p-5">
                    <div class="row">
                        <div class="col-md-6 text-center mb-4 mb-md-0">
                             <i class="fas fa-cube fa-10x text-gold"></i>
                        </div>
                        <div class="col-md-6 d-flex flex-column justify-content-center">
                            <h1 class="display-5 fw-bold">{{ $product->name }}</h1>
                            <p class="text-muted fs-5">{{ $product->weight }} gram</p>
                            <h2 class="text-gold fw-bold my-4">Rp{{ number_format($product->price, 0, ',', '.') }}</h2>

                            <div class="d-grid gap-2">
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn bg-gold text-dark btn-lg w-100">
                                        <i class="fas fa-shopping-cart me-2"></i>Tambah ke Keranjang
                                    </button>
                                </form>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mt-2">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Produk
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
