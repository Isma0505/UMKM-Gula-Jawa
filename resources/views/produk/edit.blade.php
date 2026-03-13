@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit Produk</h1>
            <p class="text-muted mb-0">Perbarui data untuk {{ $produk->nama_produk }}.</p>
        </div>
        <a href="{{ route('produk.show', $produk) }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @include('partials.form-errors')

    <form action="{{ route('produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="umkm_id" class="form-label">UMKM</label>
                                <select class="form-select" id="umkm_id" name="umkm_id" required>
                                    @foreach ($umkmList as $item)
                                        <option value="{{ $item->id }}" @selected(old('umkm_id', $produk->umkm_id) == $item->id)>{{ $item->nama_umkm }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="kategori_rasa_id" class="form-label">Kategori Rasa</label>
                                <select class="form-select" id="kategori_rasa_id" name="kategori_rasa_id" required>
                                    @foreach ($kategoriRasa as $item)
                                        <option value="{{ $item->id }}" @selected(old('kategori_rasa_id', $produk->kategori_rasa_id) == $item->id)>{{ $item->nama_rasa }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="nama_produk" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" step="0.01" value="{{ old('harga', $produk->harga) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" id="stok" name="stok" min="0" value="{{ old('stok', $produk->stok) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="berat_gram" class="form-label">Berat (gram)</label>
                                <input type="number" class="form-control" id="berat_gram" name="berat_gram" min="0" value="{{ old('berat_gram', $produk->berat_gram) }}" required>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="foto" class="form-label">Tambah Foto Baru</label>
                                <input type="file" class="form-control" id="foto" name="foto[]" accept="image/*" multiple>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h5 mb-0">Foto Saat Ini</h2>
                            <span class="text-muted small">{{ $produk->fotoProduk->count() }} foto</span>
                        </div>
                        <div class="row g-3">
                            @forelse ($produk->fotoProduk as $foto)
                                <div class="col-md-6 col-xl-4">
                                    <div class="border rounded p-2 h-100">
                                        <img src="{{ asset('storage/' . $foto->foto) }}" alt="{{ $produk->nama_produk }}" class="img-fluid rounded mb-2">
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <span class="badge {{ $foto->is_primary ? 'bg-success' : 'bg-secondary' }}">{{ $foto->is_primary ? 'Utama' : 'Tambahan' }}</span>
                                            <form action="{{ route('produk.delete-foto', $foto->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted mb-0">Belum ada foto untuk produk ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Status Produk</h2>
                        <p class="mb-2"><strong>Status saat ini:</strong> {{ ucfirst($produk->status) }}</p>
                        <p class="text-muted">Status akan otomatis dihitung ulang berdasarkan stok saat disimpan.</p>
                        <button type="submit" class="btn btn-primary w-100">Perbarui Produk</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection