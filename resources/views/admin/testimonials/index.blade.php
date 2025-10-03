@extends('admin.layouts.app')
@section('title', 'Manajemen Testimonial')

@section('content')
    <h1>Manajemen Testimonial</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Menunggu Persetujuan</h4>
                </div>
                <div class="card-body">
                    @forelse ($pendingTestimonials as $testimonial)
                        <div class="mb-3 border-bottom pb-2">
                            <p><strong>{{ $testimonial->name }}</strong>: "{{ $testimonial->content }}"</p>
                            <form action="{{ route('admin.testimonials.approve', $testimonial) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                            </form>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menolak/hapus testimonial ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        </div>
                    @empty
                        <p>Tidak ada testimonial yang menunggu persetujuan.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Testimonial Disetujui</h4>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        @forelse ($approvedTestimonials as $testimonial)
                            <tr>
                                <td><strong>{{ $testimonial->name }}</strong>: "{{ $testimonial->content }}"</td>
                                <td>
                                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus testimonial ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                           <tr><td>Belum ada testimonial yang disetujui.</td></tr>
                        @endforelse
                    </table>
                     {{ $approvedTestimonials->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
