@extends('layouts.admin')
@section('title', 'Edit Artikel')
@section('page_title', 'Edit Artikel')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom border-0 shadow-sm bg-white">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold text-navy mb-0">Ubah Data Artikel</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label text-secondary small fw-bold">Judul Artikel</label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label text-secondary small fw-bold">Kategori</label>
                            <input type="text" name="kategori" id="kategori" class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori', $article->kategori) }}" required>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tags" class="form-label text-secondary small fw-bold">Tags</label>
                            <input type="text" name="tags" id="tags" class="form-control @error('tags') is-invalid @enderror" value="{{ old('tags', $article->tags) }}">
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label text-secondary small fw-bold">Ringkasan Singkat (Description)</label>
                        <textarea name="description" id="description" rows="2" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $article->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label text-secondary small fw-bold">Konten Lengkap</label>
                        <textarea name="content" id="content" rows="8" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label text-secondary small fw-bold">Gambar Cover</label>
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" onchange="previewImage(this)">
                        <div class="form-text small text-muted">Format: jpeg, png, jpg, gif. Max 2MB. Kosongkan jika tidak ingin mengubah gambar.</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-light px-4 py-2 fw-semibold">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="background-color: #122a46; border: none;">Simpan Perubahan</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    
    <!-- Image Preview Column -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card card-custom border-0 shadow-sm bg-white text-center p-4">
            <h6 class="fw-bold text-navy mb-3">Preview Gambar Cover</h6>
            <div class="d-flex justify-content-center align-items-center bg-light border rounded p-3 mb-3" style="min-height: 200px;">
                <img id="image-preview" src="{{ $article->image && file_exists(public_path('storage/images/' . $article->image)) ? asset('storage/images/' . $article->image) : asset('images/' . ($article->image ?? 'pm3.png')) }}" alt="Cover Preview" class="img-fluid rounded" style="max-height: 180px; object-fit: cover;" onerror="this.src='https://placehold.co/350x200/122a46/ffffff?text=Cover';">
            </div>
            <small class="text-muted d-block">Preview gambar saat ini atau gambar baru yang akan Anda unggah.</small>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
