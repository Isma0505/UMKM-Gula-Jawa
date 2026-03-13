@extends('layouts.app')

@section('title', 'Tambah UMKM')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Tambah UMKM</h1>
            <p class="text-muted mb-0">Buat akun owner baru dan daftarkan UMKM-nya.</p>
        </div>
        <a href="{{ route('umkm.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @include('partials.form-errors')

    <form action="{{ route('umkm.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Data UMKM</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama_umkm" class="form-label">Nama UMKM</label>
                                <input type="text" class="form-control" id="nama_umkm" name="nama_umkm" value="{{ old('nama_umkm') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="pemilik" class="form-label">Nama Pemilik</label>
                                <input type="text" class="form-control" id="pemilik" name="pemilik" value="{{ old('pemilik') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="kontak" class="form-label">Kontak</label>
                                <input type="text" class="form-control" id="kontak" name="kontak" value="{{ old('kontak') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="foto_umkm" class="form-label">Foto UMKM</label>
                                <input type="file" class="form-control" id="foto_umkm" name="foto_umkm" accept="image/*">
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Akun Owner</h2>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Login</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan UMKM</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection