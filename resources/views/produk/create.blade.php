@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Tambah Produk</h1>
            <p class="text-muted mb-0">Isi detail produk dan unggah foto produk.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @include('partials.form-errors')

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="umkm_id" class="form-label">UMKM</label>
                                <select class="form-select" id="umkm_id" name="umkm_id" required>
                                    <option value="">Pilih UMKM</option>
                                    @foreach ($umkmList as $item)
                                        <option value="{{ $item->id }}" @selected(old('umkm_id') == $item->id)>{{ $item->nama_umkm }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="kategori_rasa_id" class="form-label">Kategori Rasa</label>
                                <select class="form-select" id="kategori_rasa_id" name="kategori_rasa_id" required>
                                    <option value="">Pilih kategori</option>
                                    @foreach ($kategoriRasa as $item)
                                        <option value="{{ $item->id }}" @selected(old('kategori_rasa_id') == $item->id)>{{ $item->nama_rasa }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="nama_produk" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" step="0.01" value="{{ old('harga') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control" id="stok" name="stok" min="0" value="{{ old('stok', 0) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="berat_gram" class="form-label">Berat (gram)</label>
                                <input type="number" class="form-control" id="berat_gram" name="berat_gram" min="0" value="{{ old('berat_gram', 250) }}" required>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>
                            </div>
                            <div class="col-12">
                                <label for="foto" class="form-label">Foto Produk</label>
                                <input type="file" class="form-control" id="foto" name="foto[]" accept="image/*" multiple>
                                <div class="form-text">Foto pertama akan dijadikan foto utama.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Publikasi</h2>
                        <p class="text-muted">Status produk akan otomatis mengikuti jumlah stok yang dimasukkan.</p>
                        <button type="submit" class="btn btn-primary w-100">Simpan Produk</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection