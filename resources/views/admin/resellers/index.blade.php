@extends('admin.layouts.app')
@section('title', 'Manajemen Reseller')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Reseller</h1>
        <a href="{{ route('admin.resellers.create') }}" class="btn btn-primary">Tambah Reseller</a>
    </div>

     @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Lokasi</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resellers as $reseller)
                        <tr>
                            <td>{{ $reseller->name }}</td>
                            <td>{{ $reseller->location }}</td>
                            <td>{{ $reseller->phoneNumber }}</td>
                            <td>
                                <a href="{{ route('admin.resellers.edit', $reseller) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.resellers.destroy', $reseller) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus reseller ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada reseller.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
