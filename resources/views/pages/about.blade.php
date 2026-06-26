@extends('layouts.app')
@section('title', 'About Us')
@section('content')

<style>
    .title-line { position: relative; padding-bottom: 12px; color: #122a46; font-weight: 800; }
    .title-line::after { content: ''; position: absolute; bottom: 0; left: 0; width: 60px; height: 4px; background: #3bb2eb; border-radius: 2px; }
</style>

<div class="container py-5 my-4">
    <div class="row align-items-center">
        <div class="col-lg-7 pe-lg-5 mb-5 mb-lg-0">
            <h2 class="title-line mb-4 text-uppercase">Tentang Kami</h2>
            
            <p class="lead text-secondary mb-4" style="font-size: 1.1rem; line-height: 1.8;">
                {!! nl2br(e($companyProfile->about)) !!}
            </p>
        </div>

        <div class="col-lg-5">
            <img src="{{ asset('images/teknisi.png') }}" alt="Profile Picture" class="img-fluid w-100 rounded-4 shadow-lg" style="object-fit: cover; min-height: 400px;">
        </div>
    </div>

    <!-- VISI & MISI SECTION -->
    <div class="row mt-5 pt-4">
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm p-4 bg-white" style="border-top: 4px solid #122a46 !important; border-radius: 12px;">
                <h4 class="fw-bold text-navy mb-3"><i class="bi bi-eye-fill text-blue me-2"></i> VISI</h4>
                <p class="text-secondary" style="line-height: 1.8;">
                    {{ $companyProfile->visi }}
                </p>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm p-4 bg-white" style="border-top: 4px solid #3bb2eb !important; border-radius: 12px;">
                <h4 class="fw-bold text-navy mb-3"><i class="bi bi-bullseye text-blue me-2"></i> MISI</h4>
                <p class="text-secondary" style="line-height: 1.8; white-space: pre-line;">{{ $companyProfile->misi }}</p>
            </div>
        </div>
    </div>
</div>

@endsection