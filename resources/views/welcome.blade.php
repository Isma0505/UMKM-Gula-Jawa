@extends('layouts.app')

@section('title', 'Beranda - Gula Jawa UMKM Jongolosari')

@section('content')

{{-- Hero Section --}}
<div style="background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%); color: white; padding: 80px 0;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="fas fa-store me-3"></i>Gula Jawa UMKM Jongolosari
        </h1>
        <p class="lead mb-4">
            Platform digital untuk UMKM Gula Jawa pilihan dari Desa Jongolosari.<br>
            Temukan produk berkualitas langsung dari pengrajin lokal.
        </p>
        <form class="d-flex justify-content-center mb-4" action="{{ route('search') }}" method="GET">
            <div class="input-group" style="max-width: 500px;">
                <input class="form-control form-control-lg" type="search" name="q" placeholder="Cari produk gula jawa...">
                <button class="btn btn-warning fw-bold" type="submit">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>
        </form>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('produk.index') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-box me-2"></i>Semua Produk
            </a>
            <a href="{{ route('search.popular') }}" class="btn btn-warning btn-lg">
                <i class="fas fa-fire me-2"></i>Produk Populer
            </a>
        </div>
    </div>
</div>

{{-- Kategori Section --}}
@if($kategoriList->count())
<div class="container my-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-tags me-2 text-warning"></i>Kategori Rasa</h2>
    <div class="row g-3">
        @foreach($kategoriList as $kat)
        <div class="col-6 col-md-3">
            <a href="{{ route('search') }}?kategori={{ $kat->id }}" class="text-decoration-none">
                <div class="card text-center h-100 border-0 shadow-sm">
                    <div class="card-body py-4">
                        @if($kat->icon)
                            <img src="{{ Storage::url($kat->icon) }}" alt="{{ $kat->nama_rasa }}"
                                 style="width:50px;height:50px;object-fit:cover;border-radius:50%;" class="mb-3">
                        @else
                            <div class="mb-3" style="font-size:2.5rem"></div>
                        @endif
                        <h6 class="fw-bold text-dark">{{ $kat->nama_rasa }}</h6>
                        <small class="text-muted">{{ $kat->produk_count ?? 0 }} produk</small>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Produk Terbaru --}}
@if($produkTerbaru->count())
<div class="bg-light py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0"><i class="fas fa-clock me-2 text-primary"></i>Produk Terbaru</h2>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>
        <div class="row g-4">
            @foreach($produkTerbaru as $produk)
            <div class="col-sm-6 col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    @php $foto = $produk->fotoProduk->first(); @endphp
                    @if($foto)
                        <img src="{{ Storage::url($foto->foto) }}" class="card-img-top"
                             alt="{{ $produk->nama_produk }}" style="height:200px;object-fit:cover;">
                    @else
                        <div class="bg-secondary d-flex align-items-center justify-content-center" style="height:200px;">
                            <i class="fas fa-image fa-3x text-white"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <span class="badge bg-warning text-dark mb-2">{{ optional($produk->kategoriRasa)->nama_rasa }}</span>
                        <h6 class="card-title fw-bold">{{ $produk->nama_produk }}</h6>
                        <p class="text-muted small mb-1"><i class="fas fa-store me-1"></i>{{ optional($produk->umkm)->nama_umkm }}</p>
                        <p class="fw-bold text-primary mb-0">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="{{ route('produk.show', $produk) }}" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Produk Populer --}}
@if($produkPopuler->count())
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0"><i class="fas fa-fire me-2 text-danger"></i>Produk Terlaris</h2>
        <a href="{{ route('search.popular') }}" class="btn btn-outline-danger btn-sm">Lihat Semua</a>
    </div>
    <div class="row g-4">
        @foreach($produkPopuler as $produk)
        <div class="col-sm-6 col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                @php $foto = $produk->fotoProduk->first(); @endphp
                @if($foto)
                    <img src="{{ Storage::url($foto->foto) }}" class="card-img-top"
                         alt="{{ $produk->nama_produk }}" style="height:200px;object-fit:cover;">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height:200px;">
                        <i class="fas fa-image fa-3x text-white"></i>
                    </div>
                @endif
                <div class="card-body">
                    <span class="badge bg-danger mb-2">{{ $produk->terjual ?? 0 }}x terjual</span>
                    <h6 class="card-title fw-bold">{{ $produk->nama_produk }}</h6>
                    <p class="text-muted small mb-1"><i class="fas fa-store me-1"></i>{{ optional($produk->umkm)->nama_umkm }}</p>
                    <p class="fw-bold text-primary mb-0">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="{{ route('produk.show', $produk) }}" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-eye me-1"></i>Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- UMKM Section --}}
@if($umkmList->count())
<div class="bg-light py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0"><i class="fas fa-store me-2 text-success"></i>UMKM Kami</h2>
            <a href="{{ route('umkm.index') }}" class="btn btn-outline-success btn-sm">Lihat Semua</a>
        </div>
        <div class="row g-4">
            @foreach($umkmList as $umkm)
            <div class="col-sm-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm text-center">
                    <div class="card-body">
                        @if($umkm->foto_umkm)
                            <img src="{{ Storage::url($umkm->foto_umkm) }}" alt="{{ $umkm->nama_umkm }}"
                                 class="rounded-circle mb-3" style="width:80px;height:80px;object-fit:cover;">
                        @else
                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                 style="width:80px;height:80px;">
                                <i class="fas fa-store fa-2x text-white"></i>
                            </div>
                        @endif
                        <h6 class="fw-bold">{{ $umkm->nama_umkm }}</h6>
                        <p class="text-muted small">{{ $umkm->pemilik }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="{{ route('umkm.show', $umkm) }}" class="btn btn-outline-success btn-sm">Lihat Profil</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
