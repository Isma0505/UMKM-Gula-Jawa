@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Tambah Kategori Rasa</h1>
            <p class="text-muted mb-0">Tambahkan kategori rasa baru untuk produk.</p>
        </div>
        <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @include('partials.form-errors')

            <form action="{{ route('kategori.store') }}" method="POST" enctype="multipart/form-data" class="card">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nama_rasa" class="form-label">Nama Rasa</label>
                        <input type="text" class="form-control" id="nama_rasa" name="nama_rasa" value="{{ old('nama_rasa') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label for="icon" class="form-label">Icon Kategori</label>
                        <input type="file" class="form-control" id="icon" name="icon" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection