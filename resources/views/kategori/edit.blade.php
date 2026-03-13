@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit Kategori Rasa</h1>
            <p class="text-muted mb-0">Perbarui kategori {{ $kategori->nama_rasa }}.</p>
        </div>
        <a href="{{ route('kategori.show', $kategori) }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @include('partials.form-errors')

            <form action="{{ route('kategori.update', $kategori) }}" method="POST" enctype="multipart/form-data" class="card">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="mb-3">
                        <label for="nama_rasa" class="form-label">Nama Rasa</label>
                        <input type="text" class="form-control" id="nama_rasa" name="nama_rasa" value="{{ old('nama_rasa', $kategori->nama_rasa) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="icon" class="form-label">Ganti Icon</label>
                        <input type="file" class="form-control" id="icon" name="icon" accept="image/*">
                    </div>
                    @if ($kategori->icon)
                        <div class="mb-4">
                            <p class="form-label mb-2">Icon Saat Ini</p>
                            <img src="{{ asset('storage/' . $kategori->icon) }}" alt="{{ $kategori->nama_rasa }}" class="img-fluid rounded" style="max-height: 180px;">
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Perbarui Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection