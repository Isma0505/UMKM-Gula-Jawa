@extends('layouts.app')

@section('title', 'Edit UMKM')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit UMKM</h1>
            <p class="text-muted mb-0">Perbarui data untuk {{ $umkm->nama_umkm }}.</p>
        </div>
        <a href="{{ route('umkm.show', $umkm) }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @include('partials.form-errors')

    <form action="{{ route('umkm.update', $umkm) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Data UMKM</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_umkm" class="form-label">Nama UMKM</label>
                                <input type="text" class="form-control" id="nama_umkm" name="nama_umkm" value="{{ old('nama_umkm', $umkm->nama_umkm) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pemilik" class="form-label">Nama Pemilik</label>
                                <input type="text" class="form-control" id="pemilik" name="pemilik" value="{{ old('pemilik', $umkm->pemilik) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="kontak" class="form-label">Kontak</label>
                                <input type="text" class="form-control" id="kontak" name="kontak" value="{{ old('kontak', $umkm->kontak) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="aktif" @selected(old('status', $umkm->status) === 'aktif')>Aktif</option>
                                    <option value="nonaktif" @selected(old('status', $umkm->status) === 'nonaktif')>Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $umkm->alamat) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="foto_umkm" class="form-label">Ganti Foto UMKM</label>
                                <input type="file" class="form-control" id="foto_umkm" name="foto_umkm" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Ringkasan</h2>
                        <p class="mb-2"><strong>Email owner:</strong></p>
                        <p class="text-muted">{{ $umkm->user->email ?? '-' }}</p>
                        @if ($umkm->foto_umkm)
                            <img src="{{ asset('storage/' . $umkm->foto_umkm) }}" alt="Foto {{ $umkm->nama_umkm }}" class="img-fluid rounded mb-3">
                        @endif
                        <button type="submit" class="btn btn-primary w-100">Perbarui UMKM</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection