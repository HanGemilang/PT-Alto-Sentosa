@extends('layouts.app')
@section('title', 'Home')
@section('content')

<style>
    .hover-elevate { 
        transition: 0.3s; 
    }
    .hover-elevate:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.1)!important; 
    }
    .bg-navy { 
        background-color: #122a46; } 
        .text-navy { 
            color: #122a46; 
        } 
        .text-blue { 
            color: #3bb2eb; 
        }
    .title-line { 
        position: relative; 
        padding-bottom: 15px; 
        color: #122a46; 
        font-weight: bold; 
    }
    .title-line::after { 
        content:''; 
        position:absolute; 
        bottom:0; 
        left:50%; 
        transform:translateX(-50%); 
        width:50px; 
        height:4px; 
        background:#3bb2eb; 
        border-radius:2px; 
        }
</style>

<!-- HERO SECTION -->
<div class="container py-5 my-3">
    <div class="row align-items-center flex-column-reverse flex-lg-row">
        <div class="col-lg-6 text-center text-lg-start mt-4 mt-lg-0">
            <h1 class="display-4 fw-bold text-navy">Industrial Automation <span class="text-blue">Power & Repair</span></h1>
            <p class="lead mt-3 text-secondary">PT Alto Sentosa melayani servis alat industri (inverter, PCB, HMI).<br><strong>Pelayanan profesional dengan harga terbaik.</strong></p>
            <div class="mt-4">
                <a href="/services" class="btn btn-lg text-white bg-navy shadow-sm px-4 me-2">Lihat Layanan</a>
                <a href="/contact" class="btn btn-lg btn-outline-dark px-4">Hubungi Kami</a>
            </div>
        </div>
        <div class="col-lg-6"><img src="{{ asset('images/BL.png') }}" class="img-fluid w-100 shadow rounded-3" style="object-fit:cover;max-height:400px;"></div>
    </div>
</div>

  <!-- WHY CHOOSE US -->
<div id="layanan" class="container my-1 pt-3 text-center">
    <h3 class="title-line mb-5 mt-4">KENAPA MEMILIH KAMI ?</h3>
    <div class="row justify-content-center">
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm border-0 bg-white hover-elevate" style="border-top:4px solid #3bb2eb!important;"><div class="card-body p-4"><div class="mb-2 fs-1">🏭</div><h5 class="fw-bold text-navy">Workshop Terintegrasi</h5><p class="text-muted small mb-0">Unit dikerjakan di workshop kami, quality control terjamin.</p></div></div></div>
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm border-0 bg-white hover-elevate" style="border-top:4px solid #3bb2eb!important;"><div class="card-body p-4"><div class="mb-2 fs-1">🎧</div><h5 class="fw-bold text-navy">Gratis Konsultasi</h5><p class="text-muted small mb-0">Sesi konsultasi gratis unit rusak sebelum perbaikan.</p></div></div></div>
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm border-0 bg-white hover-elevate" style="border-top:4px solid #3bb2eb!important;"><div class="card-body p-4"><div class="mb-2 fs-1">⚙️</div><h5 class="fw-bold text-navy">Service Berkualitas</h5><p class="text-muted small mb-0">Downtime mesin terminimalisir dengan pengerjaan terbaik.</p></div></div></div>
    </div>
</div>

<!-- STATS -->
<div class="container-fluid py-4 my-4" style="background:#0b1a30;">
    <div class="row text-center text-white">
        <div class="col-md-4"><h2 class="display-5 fw-bold text-blue mb-0">15 Tahun</h2><small>PENGALAMAN</small></div>
        <div class="col-md-4"><h2 class="display-5 fw-bold text-blue mb-0">6000+</h2><small>REPAIR SELESAI</small></div>
        <div class="col-md-4"><h2 class="display-5 fw-bold text-blue mb-0">300+</h2><small>KLIEN PUAS</small></div>
    </div>
</div>

<!-- CTA -->
<div class="container-fluid py-5 text-center mt-3" style="background:#3bb2eb;">
    <h3 class="fw-bold text-white mb-3">Siap Mengoptimalkan Operasional Pabrik Anda?</h3>
    <a href="/contact" class="btn btn-lg fw-bold px-5 py-3 shadow bg-navy text-white rounded-pill">HUBUNGI KAMI SEKARANG</a>
</div>

@endsection