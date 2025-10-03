@extends('layouts.app')
@section('title', 'Keranjang Belanja - Proud Gold')
@section('content')
<div class="container">
    <h1 class="text-center mb-5"><i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja Anda</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(empty($cartItems))
        <div class="text-center py-5">
            <p class="lead">Keranjang Anda masih kosong.</p>
            <a href="{{ route('products.index') }}" class="btn bg-gold text-dark mt-3">Mulai Belanja</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center" style="width: 150px;">Jumlah</th>
                        <th class="text-end">Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $id => $item)
                    <tr>
                        <td>{{ $item['name'] }} ({{ $item['weight'] }} gram)</td>
                        <td class="text-center">Rp{{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td class="text-center">
                            <form action="{{ route('cart.update') }}" method="POST" class="d-flex">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control form-control-sm">
                                <button type="submit" class="btn btn-sm btn-outline-secondary ms-2"><i class="fas fa-sync"></i></button>
                            </form>
                        </td>
                        <td class="text-end">Rp{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                        <td class="text-center">
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Lanjut Belanja</a>
            </div>
            <div class="col-md-6 text-end">
                <h3>Total: <span class="text-gold">Rp{{ number_format($total, 0, ',', '.') }}</span></h3>
                <a href="{{ route('checkout.index') }}" class="btn bg-gold text-dark btn-lg mt-3">
                    Lanjut ke Checkout <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
