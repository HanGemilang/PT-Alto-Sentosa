@extends('layouts.app')
@section('title', 'Detail Service')
@section('content')
<style>
    .detail-img { width: 100%; max-height: 350px; object-fit: contain; padding: 20px; border-bottom: 4px solid #3bb2eb; }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <a href="/services" class="text-decoration-none fw-bold mb-3 d-inline-block" style="color: #122a46;">&larr; Kembali</a>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <img class="detail-img bg-light" src="{{ $service->image && file_exists(public_path('storage/images/' . $service->image)) ? asset('storage/images/' . $service->image) : asset('images/' . ($service->image ?? 'inverter.png')) }}" alt="{{ $service->title }}" onerror="this.src='https://placehold.co/350x250/122a46/ffffff?text=Layanan';">
                
                <div class="card-body p-4 p-md-5">
                    <h3 class="fw-bold mb-4 text-uppercase" style="color: #122a46;">{{ $service->title }}</h3>
                    
                    <h6 class="fw-bold text-secondary text-uppercase mb-2">Deskripsi</h6>
                    <p class="text-muted mb-4" style="line-height: 1.8;">{{ $service->description }}</p>

                    <div class="row bg-light p-3 rounded-3 border-start border-4 mb-4" style="border-color: #3bb2eb !important;">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6 class="fw-bold" style="color: #122a46;">Kategori</h6>
                            <p class="text-muted small mb-0">Industrial Electronic Repair</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold" style="color: #122a46;">Dukungan</h6>
                            <span class="badge text-dark px-3 py-1" style="background-color: #3bb2eb;">Gratis Konsultasi</span>
                        </div>
                    </div>

                    <a href="/contact" class="btn text-white fw-bold w-100 py-2" style="background-color: #122a46;">Hubungi Kami untuk Perbaikan</a>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection