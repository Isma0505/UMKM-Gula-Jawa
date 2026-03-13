@extends('layouts.app')

@section('title', $kategori->nama_rasa)

@section('content')
<div class="container py-4">
    <a href="{{ route('kategori.index') }}" class="btn btn-link px-0 mb-3">&larr; Kembali ke kategori</a>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h1 class="h3 mb-1">{{ $kategori->nama_rasa }}</h1>
                    <div class="text-muted">Jumlah produk terkait: {{ $kategori->produk->count() }}</div>
                </div>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-sm btn-outline-secondary">Edit Kategori</a>
                    @endif
                @endauth
            </div>
            <p>{{ $kategori->deskripsi ?: 'Belum ada deskripsi kategori.' }}</p>
        </div>
    </div>
</div>
@endsection