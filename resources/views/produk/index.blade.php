@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Daftar Produk</h1>
            <p class="text-muted mb-0">Produk gula jawa yang tersedia.</p>
        </div>
        @auth
            @if (auth()->user()->hasFullAccess())
            <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah Produk</a>
            @endif
        @endauth
    </div>

    <div class="row g-4">
        @forelse ($produk as $item)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h2 class="h5 mb-0">{{ $item->nama_produk }}</h2>
                            <span class="badge {{ $item->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($item->status) }}</span>
                        </div>
                        <p class="text-muted mb-2">{{ $item->umkm->nama_umkm ?? 'UMKM tidak tersedia' }}</p>
                        <p class="mb-3">{{ $item->deskripsi ?: 'Belum ada deskripsi produk.' }}</p>
                        <div class="small text-muted mb-3">
                            <div>Kategori: {{ $item->kategoriRasa->nama_rasa ?? '-' }}</div>
                            <div>Harga: Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                            <div>Stok: {{ $item->stok }}</div>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('produk.show', $item) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                            @auth
                                @if (auth()->user()->hasFullAccess())
                                    <a href="{{ route('produk.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form method="POST" action="{{ route('produk.destroy', $item) }}" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info mb-0">Belum ada produk yang bisa ditampilkan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $produk->links() }}
    </div>
</div>
@endsection