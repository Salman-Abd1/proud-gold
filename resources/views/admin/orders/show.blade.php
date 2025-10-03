@extends('admin.layouts.app')
@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detail Pesanan #{{ $order->id }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali ke Daftar Pesanan</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h5>Item Pesanan</h5></div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Produk Dihapus' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header"><h5>Detail Pelanggan & Status</h5></div>
                <div class="card-body">
                    <p><strong>Nama:</strong><br>{{ $order->customer_name }}</p>
                    <p><strong>Alamat:</strong><br>{{ $order->customer_address }}</p>
                    <hr>
                    <p><strong>Total Pesanan:</strong><br>
                        <span class="fs-4 fw-bold">Rp{{ number_format($order->total, 0, ',', '.') }}</span>
                    </p>
                    <p><strong>Status Saat Ini:</strong><br>
                        <span class="badge bg-info fs-6">{{ ucfirst($order->status) }}</span>
                    </p>

                    {{-- FORM UPDATE STATUS --}}
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="status"><strong>Ubah Status:</strong></label>
                            <select name="status" id="status" class="form-control">
                                <option value="pending" @if($order->status == 'pending') selected @endif>Pending</option>
                                <option value="processing" @if($order->status == 'processing') selected @endif>Processing</option>
                                <option value="completed" @if($order->status == 'completed') selected @endif>Completed</option>
                                <option value="cancelled" @if($order->status == 'cancelled') selected @endif>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary mt-2 w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
