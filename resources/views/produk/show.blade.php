@extends('layouts.app')

@section('title', $produk->nama_produk)

@section('content')
<div class="container py-4">
    <a href="{{ route('produk.index') }}" class="btn btn-link px-0 mb-3">&larr; Kembali ke produk</a>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h1 class="h3 mb-1">{{ $produk->nama_produk }}</h1>
                    <p class="text-muted mb-0">{{ $produk->umkm->nama_umkm ?? 'UMKM tidak tersedia' }}</p>
                </div>
                <div class="text-end">
                    <span class="badge {{ $produk->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($produk->status) }}</span>
                    @auth
                        @if (auth()->user()->isAdmin() || (auth()->user()->isOwner() && optional($produk->umkm)->user_id === auth()->id()))
                            <div class="mt-2">
                                <a href="{{ route('produk.edit', $produk) }}" class="btn btn-sm btn-outline-secondary">Edit Produk</a>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

            {{-- Photo Gallery --}}
            @if ($produk->fotoProduk->isNotEmpty())
                <div class="mb-4">
                    @if ($produk->fotoProduk->count() === 1)
                        <img src="{{ Storage::url($produk->fotoProduk->first()->foto) }}"
                             alt="{{ $produk->nama_produk }}"
                             class="img-fluid rounded"
                             style="max-height:360px;object-fit:cover;width:100%">
                    @else
                        <div id="fotoCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                @foreach ($produk->fotoProduk as $i => $foto)
                                    <button type="button" data-bs-target="#fotoCarousel"
                                            data-bs-slide-to="{{ $i }}"
                                            class="{{ $i === 0 ? 'active' : '' }}"
                                            aria-current="{{ $i === 0 ? 'true' : 'false' }}"></button>
                                @endforeach
                            </div>
                            <div class="carousel-inner rounded">
                                @foreach ($produk->fotoProduk as $i => $foto)
                                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                        <img src="{{ Storage::url($foto->foto) }}"
                                             class="d-block w-100"
                                             alt="Foto {{ $i + 1 }}"
                                             style="max-height:360px;object-fit:cover">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#fotoCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#fotoCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>

                        {{-- Thumbnail strip --}}
                        <div class="d-flex gap-2 mt-2 overflow-auto">
                            @foreach ($produk->fotoProduk as $i => $foto)
                                <img src="{{ Storage::url($foto->foto) }}"
                                     onclick="bootstrap.Carousel.getInstance(document.getElementById('fotoCarousel')).to({{ $i }})"
                                     class="rounded border {{ $foto->is_primary ? 'border-primary border-2' : '' }}"
                                     style="height:72px;width:72px;object-fit:cover;cursor:pointer">
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    <p>{{ $produk->deskripsi ?: 'Belum ada deskripsi produk.' }}</p>

                    @auth
                        @if (auth()->user()->isCustomer() && $produk->status === 'tersedia' && $produk->stok > 0)
                            <div class="card mt-4 border-0 bg-light">
                                <div class="card-body">
                                    <h2 class="h5 mb-3">Pesan Produk</h2>
                                    <form method="POST" action="{{ route('pesanan.store', $produk) }}">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="jumlah" class="form-label">Jumlah</label>
                                                <input type="number" min="1" max="{{ $produk->stok }}" value="{{ old('jumlah', 1) }}" class="form-control" id="jumlah" name="jumlah" required>
                                            </div>
                                            <div class="col-md-8">
                                                <label for="metode_pembayaran" class="form-label">Metode Pembayaran</label>
                                                <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                                                    <option value="">Pilih metode pembayaran</option>
                                                    <option value="dana" @selected(old('metode_pembayaran') === 'dana')>Dana</option>
                                                    <option value="ovo" @selected(old('metode_pembayaran') === 'ovo')>Ovo</option>
                                                    <option value="bank" @selected(old('metode_pembayaran') === 'bank')>Bank</option>
                                                    <option value="qris" @selected(old('metode_pembayaran') === 'qris')>Qris</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label for="alamat_pengiriman" class="form-label">Alamat Pengiriman</label>
                                                <textarea class="form-control" id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required>{{ old('alamat_pengiriman') }}</textarea>
                                            </div>
                                            <div class="col-12">
                                                <label for="catatan" class="form-label">Catatan</label>
                                                <textarea class="form-control" id="catatan" name="catatan" rows="2">{{ old('catatan') }}</textarea>
                                            </div>
                                            <div class="col-12 d-flex justify-content-between align-items-center">
                                                <small class="text-muted">Pesanan akan disimpan dengan status menunggu pembayaran.</small>
                                                <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info mt-4 mb-0">
                            Silakan <a href="{{ route('login') }}">login</a> untuk memesan produk ini.
                        </div>
                    @endauth
                </div>
                <div class="col-lg-4">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between"><span>Kategori</span><strong>{{ $produk->kategoriRasa->nama_rasa ?? '-' }}</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Harga</span><strong>Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Stok</span><strong>{{ $produk->stok }}</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Terjual</span><strong>{{ $produk->terjual }}</strong></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection