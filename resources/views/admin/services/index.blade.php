@extends('layouts.admin')
@section('title', 'Kelola Produk & Layanan')
@section('page_title', 'Produk & Layanan')

@section('content')
<div class="card card-custom border-0 shadow-sm bg-white">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <h5 class="card-title fw-bold text-navy mb-0">Daftar Produk / Layanan</h5>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold" style="background-color: #122a46; border: none; border-radius: 5px;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 80px;">Gambar</th>
                        <th>Nama Layanan / Produk</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Dibuat</th>
                        <th class="text-end pe-4" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $service)
                        <tr>
                            <td class="ps-4">
                                <img src="{{ $service->image && file_exists(public_path('storage/images/' . $service->image)) ? asset('storage/images/' . $service->image) : asset('images/' . ($service->image ?? 'inverter.png')) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;" onerror="this.src='https://placehold.co/100x100/122a46/ffffff?text=Servis';">
                            </td>
                            <td>
                                <span class="fw-semibold text-navy">{{ $service->title }}</span>
                            </td>
                            <td>
                                <small class="text-muted text-truncate d-block" style="max-width: 400px;">{{ $service->description }}</small>
                            </td>
                            <td>
                                 <small>{{ $service->created_at ? $service->created_at->format('d M Y') : '-' }}</small>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-outline-primary border-0" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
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
                            <td colspan="5" class="text-center py-4 text-muted small">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($services->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $services->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
