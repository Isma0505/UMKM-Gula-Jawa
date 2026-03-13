@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">{{ auth()->user()->hasFullAccess() ? 'Pesanan Masuk' : 'Pesanan Saya' }}</h1>
            <p class="text-muted mb-0">
                {{ auth()->user()->hasFullAccess() ? 'Pantau status pesanan dari seluruh produk.' : 'Pantau status pembayaran dan pengiriman pesanan Anda.' }}
            </p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Produk</th>
                        @if (auth()->user()->hasFullAccess())
                            <th>Pembeli</th>
                        @endif
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Alamat</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanan as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $item->produk->nama_produk ?? '-' }}</div>
                                <div class="small text-muted">{{ optional($item->produk->umkm)->nama_umkm }}</div>
                            </td>
                            @if (auth()->user()->hasFullAccess())
                                <td>
                                    <div class="fw-semibold">{{ $item->user->name ?? '-' }}</div>
                                    <div class="small text-muted">{{ $item->user->email ?? '-' }}</div>
                                </td>
                            @endif
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>{{ strtoupper($item->metode_pembayaran) }}</td>
                            <td>
                                @if (auth()->user()->hasFullAccess())
                                    <form method="POST" action="{{ route('pesanan.update-status', $item) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="menunggu_pembayaran" @selected($item->status === 'menunggu_pembayaran')>Menunggu Pembayaran</option>
                                            <option value="diproses" @selected($item->status === 'diproses')>Diproses</option>
                                            <option value="selesai" @selected($item->status === 'selesai')>Selesai</option>
                                            <option value="dibatalkan" @selected($item->status === 'dibatalkan')>Dibatalkan</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary">{{ str_replace('_', ' ', ucfirst($item->status)) }}</span>
                                @endif
                            </td>
                            <td style="min-width: 220px;">{{ $item->alamat_pengiriman }}</td>
                            <td>
                                <a href="{{ route('pesanan.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                        @if ($item->catatan)
                            <tr>
                                <td colspan="{{ auth()->user()->hasFullAccess() ? 8 : 7 }}" class="small text-muted bg-light">
                                    Catatan: {{ $item->catatan }}
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasFullAccess() ? 8 : 7 }}" class="text-center py-4 text-muted">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $pesanan->links() }}
    </div>
</div>
@endsection