@extends('layouts.app')

@section('title', $umkm->nama_umkm)

@section('content')
<div class="container py-4">
    <a href="{{ route('umkm.index') }}" class="btn btn-link px-0 mb-3">&larr; Kembali ke UMKM</a>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h1 class="h3 mb-0">{{ $umkm->nama_umkm }}</h1>
                <a href="{{ route('umkm.edit', $umkm) }}" class="btn btn-sm btn-outline-secondary">Edit UMKM</a>
            </div>
            <div class="row g-4">
                <div class="col-lg-8">
                    <p>{{ $umkm->deskripsi ?: 'Belum ada deskripsi UMKM.' }}</p>
                </div>
                <div class="col-lg-4">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between"><span>Pemilik</span><strong>{{ $umkm->pemilik }}</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Kontak</span><strong>{{ $umkm->kontak }}</strong></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Status</span><strong>{{ ucfirst($umkm->status) }}</strong></li>
                        <li class="list-group-item"><span>Alamat</span><div class="mt-1">{{ $umkm->alamat }}</div></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection