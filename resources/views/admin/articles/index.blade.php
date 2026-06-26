@extends('layouts.admin')
@section('title', 'Kelola Artikel')
@section('page_title', 'Artikel & Berita')

@section('content')
<div class="card card-custom border-0 shadow-sm bg-white">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title fw-bold text-navy mb-0">Daftar Artikel</h5>
        <div>
            <a href="{{ route('admin.articles.pdf') }}" class="btn btn-outline-danger btn-sm px-3 py-2 fw-semibold me-2">
                <i class="bi bi-file-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold" style="background-color: #122a46; border: none; border-radius: 5px;">
                <i class="bi bi-plus-lg me-1"></i> Tambah Artikel
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tags</th>
                        <th>Tanggal Dibuat</th>
                        <th class="text-end pe-4" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td class="ps-4">
                                <img src="{{ $article->image && file_exists(public_path('storage/images/' . $article->image)) ? asset('storage/images/' . $article->image) : asset('images/' . ($article->image ?? 'pm3.png')) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://placehold.co/100x100/122a46/ffffff?text=Artikel';">
                            </td>
                            <td>
                                <span class="fw-semibold text-navy">{{ $article->title }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark rounded-pill">{{ $article->kategori }}</span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $article->tags ?? '-' }}</small>
                            </td>
                            <td>
                                 <small>{{ $article->created_at ? $article->created_at->format('d M Y H:i') : '-' }}</small>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-outline-primary border-0" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">Belum ada data artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($articles->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
