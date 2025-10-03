@extends('layouts.app')
@section('title', 'Pesanan Berhasil - Proud Gold')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center py-5">
            <div class="mb-4">
                <i class="fas fa-check-circle fa-4x text-success"></i>
            </div>
            <h2 class="mb-3">Terima Kasih! Pesanan Anda Telah Diterima.</h2>
            <p class="lead text-muted mb-4">
                Nomor pesanan Anda adalah #{{ session('order_id') }}. Kami telah mengirimkan email konfirmasi pesanan ke alamat Anda.
            </p>
            <a href="{{ route('home') }}" class="btn btn-outline-gold me-2">Kembali ke Beranda</a>
            <a href="{{ route('products.index') }}" class="btn bg-gold text-dark">Belanja Lagi</a>
        </div>
    </div>
</div>
@endsection
