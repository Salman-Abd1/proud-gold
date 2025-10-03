@extends('layouts.app')
@section('title', 'Reseller Resmi - Proud Gold')

@section('content')
<div class="container">
    <h1 class="text-center mb-5">Daftar Reseller Resmi</h1>

    <div class="row">
        @forelse($resellers as $reseller)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card card-hover h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-store me-2 text-gold"></i>{{ $reseller->name }}</h5>
                    <p class="mb-1"><i class="fas fa-map-marker-alt me-2"></i>{{ $reseller->location }}</p>
                    <p class="mb-0"><i class="fas fa-phone me-2"></i>{{ $reseller->phoneNumber }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">Daftar reseller akan segera diperbarui.</p>
        </div>
        @endforelse
    </div>
     <div class="d-flex justify-content-center">
        {{ $resellers->links() }}
    </div>
</div>
@endsection
