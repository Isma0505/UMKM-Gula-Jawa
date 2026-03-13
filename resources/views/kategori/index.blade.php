@extends('layouts.app')

@section('title', 'Kategori Rasa')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Kategori Rasa</h1>
            <p class="text-muted mb-0">Kelola kategori rasa produk gula jawa.</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary">Tambah Kategori</a>
    </div>

    <div class="row g-4">
        @forelse ($kategori as $item)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5">{{ $item->nama_rasa }}</h2>
                        <p>{{ $item->deskripsi ?: 'Belum ada deskripsi kategori.' }}</p>
                        <div class="small text-muted mb-3">Jumlah produk: {{ $item->produk_count }}</div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('kategori.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            @auth
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('kategori.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form method="POST" action="{{ route('kategori.destroy', $item) }}" onsubmit="return confirm('Hapus kategori ini?')">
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
                <div class="alert alert-info mb-0">Belum ada kategori rasa.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection