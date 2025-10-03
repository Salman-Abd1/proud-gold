@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1 class="mb-4">Dashboard Admin</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Pesanan Baru</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $stats['pending_orders'] }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Pendapatan</div>
                <div class="card-body">
                    <h5 class="card-title">Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Jumlah Produk</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $stats['total_products'] }}</h5>
                </div>
            </div>
        </div>
    </div>
@endsection
