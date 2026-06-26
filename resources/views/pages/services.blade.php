@extends('layouts.app')
@section('title', 'Services')
@section('content')
<style>
    .card { 
        border: 1px solid #ebebeb; 
        border-radius: 10px; 
        transition: 0.3s; 
    }
    .card:hover { 
        box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
    }
    .card-img-top { 
        height: 180px; 
        object-fit: contain; 
        padding: 20px; 
    }
    .btn-blue { 
        background-color: #0d6efd; 
        color: white; 
        border-radius: 5px; 
        padding: 8px 25px; 
        font-weight: bold; 
        border: none; 
    }
    .btn-blue:hover { 
        background-color: #0b5ed7; 
        color: white; 
        }
</style>

<div class="container py-5">
    <div class="row g-4 justify-content-center text-center">
        @forelse($services as $service)
        <div class="col-md-4">
            <div class="card h-100 p-3">
                <img src="{{ $service->image && file_exists(public_path('storage/images/' . $service->image)) ? asset('storage/images/' . $service->image) : asset('images/' . ($service->image ?? 'inverter.png')) }}" class="card-img-top" alt="{{ $service->title }}" onerror="this.src='https://placehold.co/350x250/122a46/ffffff?text=Layanan';">
                <div class="card-body">
                    <h5 class="fw-normal mb-3">{{ $service->title }}</h5>
                    <a href="{{ route('services.show', $service->id) }}" class="btn btn-blue">Lihat Detail</a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center">Data belum tersedia.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $services->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection