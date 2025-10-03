@extends('layouts.app')
@section('title', 'Checkout - Proud Gold')
@section('content')
<div class="container">
    <h1 class="text-center mb-5"><i class="fas fa-credit-card me-2"></i>Proses Checkout</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5>Detail Pengiriman</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                        @csrf
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', Auth::user()->name ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="customer_email" name="customer_email" value="{{ old('customer_email', Auth::user()->email ?? '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_phone" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="customer_address" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="customer_address" name="customer_address" rows="3" required>{{ old('customer_address') }}</textarea>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5>Ringkasan Pesanan</h5>
                </div>
                <div class="card-body">
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between">
                        <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                        <span>Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span class="text-gold">Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" form="checkout-form" class="btn bg-gold text-dark w-100 btn-lg">
                        <i class="fas fa-check-circle me-2"></i>Buat Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
