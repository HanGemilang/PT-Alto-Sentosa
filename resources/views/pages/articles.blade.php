@extends('layouts.app')
@section('title', 'Articles')
@section('content')
<style>
    .card { 
        border: 1px solid #ebebeb; 
        border-radius: 10px; 
    }
    .article-img { 
        max-width: 100%; 
        max-height: 200px; 
        object-fit: cover; 
        border-radius: 10px 10px 0 0; 
    }
    .btn-blue { 
        background-color: #0d6efd; 
        color: white; 
        border-radius: 5px; 
        padding: 8px 25px; 
        font-weight: bold; 
        border: none; 
        }
</style>

<div class="container py-5">
    <h2 class="text-center fw-bold mb-5" style="color: #122a46;">LATEST ARTICLES</h2>
    <div class="row g-4 text-center justify-content-center">
        @forelse($articles as $article)
        <div class="col-md-4">
            <div class="card h-100 p-2">
                <img src="{{ $article->image && file_exists(public_path('storage/images/' . $article->image)) ? asset('storage/images/' . $article->image) : asset('images/' . ($article->image ?? 'pm3.png')) }}" class="article-img w-100" alt="{{ $article->title }}" onerror="this.src='https://placehold.co/350x200/122a46/ffffff?text=Artikel';">
                <div class="card-body">
                    <h5 class="fw-bold mb-2" style="color: #122a46;">{{ $article->title }}</h5>
                    <p class="text-primary small fw-bold mb-3">{{ $article->kategori ?? 'Maintenance' }}</p>
                    <p class="text-muted small mb-4">{{ Str::limit($article->description, 80) }}</p>
                    <a href="{{ route('articles.show', $article->id) }}" class="btn btn-blue">Read More</a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center">Belum ada artikel.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $articles->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection