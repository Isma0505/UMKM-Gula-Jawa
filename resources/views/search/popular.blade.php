@extends('layouts.app')

@section('title', 'Produk Populer')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Produk Populer</h1>
            <p class="text-muted mb-0">Produk dengan penjualan tertinggi.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="btn btn-outline-primary">Semua Produk</a>
    </div>

    <div class="row g-4">
        @forelse ($produkPopuler as $loop_item)
            @php $foto = $loop_item->fotoProduk->firstWhere('is_primary', true) ?? $loop_item->fotoProduk->first(); @endphp
            <div class="col-md-6 col-xl-3">
                <div class="card h-100">
                    @if ($foto)
                        <img src="{{ Storage::url($foto->foto) }}"
                             class="card-img-top"
                             alt="{{ $loop_item->nama_produk }}"
                             style="height:180px;object-fit:cover">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:120px">
                            <span class="text-muted small">Tidak ada foto</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h2 class="h6 mb-1">{{ $loop_item->nama_produk }}</h2>
                        <p class="text-muted small mb-2">{{ $loop_item->umkm->nama_umkm ?? '-' }}</p>
                        <div class="small text-muted mb-3 flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span>Terjual</span>
                                <strong>{{ $loop_item->terjual }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Stok</span>
                                <strong>{{ $loop_item->stok }}</strong>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="text-primary">Rp {{ number_format($loop_item->harga, 0, ',', '.') }}</strong>
                            <a href="{{ route('produk.show', $loop_item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Belum ada produk populer untuk ditampilkan.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection