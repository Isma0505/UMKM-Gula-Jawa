@extends('layouts.app')

@section('title', 'Hasil Pencarian')

@section('content')
<div class="container py-4">
    {{-- Search bar --}}
    <form method="GET" action="{{ route('search') }}" class="mb-4">
        <div class="input-group input-group-lg">
            <input type="text" name="q" value="{{ $query }}" class="form-control" placeholder="Cari produk gula jawa...">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <button type="submit" class="btn btn-primary">Cari</button>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="h4 mb-1">Hasil Pencarian</h1>
            <p class="text-muted mb-0">
                {{ $produk->total() }} produk ditemukan
                @if ($query) untuk "<strong>{{ $query }}</strong>"@endif
            </p>
        </div>
        <a href="{{ route('produk.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua Produk</a>
    </div>

    <div class="row g-4">
        {{-- Product grid --}}
        <div class="col-lg-8">
            @if ($produk->isEmpty())
                <div class="alert alert-info">Produk yang kamu cari belum ditemukan. Coba kata kunci lain.</div>
            @else
                <div class="row g-3">
                    @foreach ($produk as $item)
                        <div class="col-md-6">
                            <div class="card h-100">
                                @php $foto = $item->fotoProduk->firstWhere('is_primary', true) ?? $item->fotoProduk->first(); @endphp
                                @if ($foto)
                                    <img src="{{ Storage::url($foto->foto) }}"
                                         class="card-img-top"
                                         alt="{{ $item->nama_produk }}"
                                         style="height:180px;object-fit:cover">
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h2 class="h6 mb-0">{{ $item->nama_produk }}</h2>
                                        <span class="badge {{ $item->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }} ms-2">{{ ucfirst($item->status) }}</span>
                                    </div>
                                    <p class="text-muted small mb-1">{{ $item->umkm->nama_umkm ?? '-' }}</p>
                                    <p class="text-muted small mb-2">{{ $item->kategoriRasa->nama_rasa ?? '-' }}</p>
                                    <p class="mb-2 small flex-grow-1">{{ Str::limit($item->deskripsi, 80) ?: 'Belum ada deskripsi.' }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <strong class="text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                                        <a href="{{ route('produk.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $produk->appends(request()->query())->links() }}</div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Filter Kategori Rasa</h6></div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('search', array_merge(request()->except('kategori'), ['q' => $query])) }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between {{ !request('kategori') ? 'active' : '' }}">
                        <span>Semua Kategori</span>
                    </a>
                    @foreach ($kategoriList as $kat)
                        <a href="{{ route('search', array_merge(request()->except('kategori'), ['q' => $query, 'kategori' => $kat->id])) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between {{ request('kategori') == $kat->id ? 'active' : '' }}">
                            <span>{{ $kat->nama_rasa }}</span>
                            <span class="badge bg-secondary">{{ $kat->produk_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h6 class="mb-0">UMKM Populer</h6></div>
                <ul class="list-group list-group-flush">
                    @forelse ($umkmPopuler as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $item->nama_umkm }}</span>
                            <span class="badge bg-secondary">{{ $item->produk_count }} produk</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada data UMKM.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection