@extends('layouts.app')

@section('title', 'Kelola UMKM')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Kelola UMKM</h1>
            <p class="text-muted mb-0">Daftar UMKM yang terdaftar di sistem.</p>
        </div>
        <a href="{{ route('umkm.create') }}" class="btn btn-primary">Tambah UMKM</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Pemilik</th>
                        <th>Status</th>
                        <th>Produk</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($umkm as $item)
                        <tr>
                            <td>{{ $item->nama_umkm }}</td>
                            <td>{{ $item->pemilik }}</td>
                            <td><span class="badge {{ $item->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($item->status) }}</span></td>
                            <td>{{ $item->produk->count() }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('umkm.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    <a href="{{ route('umkm.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form method="POST" action="{{ route('umkm.destroy', $item) }}" onsubmit="return confirm('Hapus UMKM ini beserta semua produknya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada UMKM yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $umkm->links() }}</div>
</div>
@endsection