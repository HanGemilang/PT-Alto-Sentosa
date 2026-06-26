@extends('layouts.app')
@section('title', 'Detail Article')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 p-4" style="border-radius: 15px;">
                <div class="text-center mb-4">
                    <img src="{{ $articles->image && file_exists(public_path('storage/images/' . $articles->image)) ? asset('storage/images/' . $articles->image) : asset('images/' . ($articles->image ?? 'pm3.png')) }}" class="img-fluid rounded" style="max-height: 350px; width: 100%; object-fit: cover;" alt="{{ $articles->title }}" onerror="this.src='https://placehold.co/350x200/122a46/ffffff?text=Artikel';">
                </div>
                
                <div class="card-body p-0">
                    <h4 class="fw-bold mb-3" style="color: #122a46;">{{ $articles->title }}</h4>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark">deskripsi Article</h6>
                        <p class="text-muted small" style="line-height: 1.6;">{{ $articles->content }}</p>
                    </div>

                    <div class="row mb-5">
                        <div class="col-6">
                            <h6 class="fw-bold text-dark">Kategori</h6>
                            <p class="text-muted small">{{ $articles->kategori }}</p>
                        </div>
                    </div>
                    
                    <a href="{{ route('articles') }}" class="btn btn-primary w-100 fw-bold py-2" style="background-color: #0d6efd; border: none; border-radius: 5px;">
                        kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection