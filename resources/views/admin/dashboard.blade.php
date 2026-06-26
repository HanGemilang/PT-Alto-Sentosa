@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Overview')

@section('content')
<!-- WELCOME CARD -->
<div class="p-4 mb-4 bg-navy text-white rounded-3 shadow-sm position-relative overflow-hidden">
    <div class="row align-items-center position-relative" style="z-index: 2;">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2">Selamat Datang, {{ session('admin_name') }}!</h2>
            <p class="mb-0 text-white-50">Ini adalah panel admin PT Alto Sentosa. Di sini Anda dapat memantau dan mengelola konten company profile seperti layanan jasa otomasi industri dan artikel edukatif.</p>
        </div>
        <div class="col-md-4 text-end d-none d-md-block">
            <i class="bi bi-shield-check display-1 text-blue" style="opacity: 0.6;"></i>
        </div>
    </div>
    <!-- Decorative background blob -->
    <div class="position-absolute" style="right: -50px; bottom: -50px; width: 200px; height: 200px; border-radius: 50%; background: radial-gradient(circle, rgba(59,178,235,0.15) 0%, rgba(255,255,255,0) 70%);"></div>
</div>

<!-- STAT CARDS -->
<div class="row g-4 mb-4">
    
    <!-- SERVICES STAT -->
    <div class="col-md-6">
        <div class="card stat-card h-100 bg-white shadow-sm border-0">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Layanan (Services)</span>
                    <h2 class="fw-bold text-navy mt-1 mb-0">{{ \App\Models\Service::count() }}</h2>
                </div>
                <div class="stat-icon bg-blue text-white" style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <i class="bi bi-wrench-adjustable"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ARTICLES STAT -->
    <div class="col-md-6">
        <div class="card stat-card h-100 bg-white shadow-sm border-0">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Total Artikel</span>
                    <h2 class="fw-bold text-navy mt-1 mb-0">{{ \App\Models\Article::count() }}</h2>
                </div>
                <div class="stat-icon bg-success text-white bg-opacity-75" style="width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
        </div>
    </div>
    
</div>

<!-- RECENT DATA SECTION -->
<div class="row g-4">
    
    <!-- Recent Services -->
    <div class="col-lg-6">
        <div class="card card-custom h-100 border-0">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-navy"><i class="bi bi-wrench-adjustable-circle me-1"></i> Layanan Terbaru</h6>
                <a href="/services" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 0.75rem;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Layanan</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Service::latest()->take(5)->get() as $service)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            @if($service->image)
                                                <img src="{{ Str::startsWith($service->image, 'http') ? $service->image : (file_exists(public_path('storage/images/' . $service->image)) ? asset('storage/images/' . $service->image) : asset('images/' . $service->image)) }}" class="rounded me-2" style="width: 32px; height: 32px; object-fit: cover;" onerror="this.src='https://placehold.co/100x100/122a46/ffffff?text=Servis';">
                                            @else
                                                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;"><i class="bi bi-image text-muted"></i></div>
                                            @endif
                                            <span class="fw-semibold text-navy text-truncate" style="max-width: 150px;">{{ $service->title }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted py-3">
                                        <small class="text-truncate d-block" style="max-width: 250px;">{{ $service->description }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted small">Belum ada data layanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Articles -->
    <div class="col-lg-6">
        <div class="card card-custom h-100 border-0">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-navy"><i class="bi bi-journal-text me-1"></i> Artikel Terbaru</h6>
                <a href="/articles" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 0.75rem;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Judul</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Article::latest()->take(5)->get() as $article)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <span class="fw-semibold text-navy text-truncate d-block" style="max-width: 180px;">{{ $article->title }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-light text-dark rounded-pill">{{ $article->kategori }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted small">Belum ada data artikel.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
</div>
@endsection
