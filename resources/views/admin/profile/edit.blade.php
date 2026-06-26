@extends('layouts.admin')
@section('title', 'Edit Profil Perusahaan')
@section('page_title', 'Profil Perusahaan')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom border-0 shadow-sm bg-white">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold text-navy mb-0">Ubah Data Perusahaan</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label text-secondary small fw-bold">Nama Perusahaan</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $profile->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label text-secondary small fw-bold">Email Perusahaan</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profile->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label text-secondary small fw-bold">Telepon Perusahaan</label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $profile->phone) }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label text-secondary small fw-bold">Alamat Perusahaan</label>
                        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $profile->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="about" class="form-label text-secondary small fw-bold">Tentang Kami (About)</label>
                        <textarea name="about" id="about" rows="4" class="form-control @error('about') is-invalid @enderror" required>{{ old('about', $profile->about) }}</textarea>
                        @error('about')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="visi" class="form-label text-secondary small fw-bold">Visi Perusahaan</label>
                        <textarea name="visi" id="visi" rows="3" class="form-control @error('visi') is-invalid @enderror" required>{{ old('visi', $profile->visi) }}</textarea>
                        @error('visi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="misi" class="form-label text-secondary small fw-bold">Misi Perusahaan</label>
                        <textarea name="misi" id="misi" rows="4" class="form-control @error('misi') is-invalid @enderror" required>{{ old('misi', $profile->misi) }}</textarea>
                        @error('misi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="logo" class="form-label text-secondary small fw-bold">Logo Perusahaan</label>
                        <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" onchange="previewImage(this)">
                        <div class="form-text small text-muted">Format: jpeg, png, jpg, gif. Max 2MB.</div>
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="background-color: #122a46; border: none;">Simpan Perubahan</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    
    <!-- Image Preview Column -->
    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card card-custom border-0 shadow-sm bg-white text-center p-4">
            <h6 class="fw-bold text-navy mb-3">Preview Logo</h6>
            <div class="d-flex justify-content-center align-items-center bg-light border rounded p-3 mb-3" style="min-height: 200px;">
                <img id="logo-preview" src="{{ $profile->logo && file_exists(public_path('storage/images/' . $profile->logo)) ? asset('storage/images/' . $profile->logo) : asset('images/' . ($profile->logo ?? 'logo.png')) }}" alt="Logo Preview" class="img-fluid" style="max-height: 150px; object-fit: contain;" onerror="this.src='https://placehold.co/150x150/122a46/ffffff?text=Logo';">
            </div>
            <small class="text-muted d-block">Ini adalah logo yang akan tampil di header dan footer public area.</small>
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
                document.getElementById('logo-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
