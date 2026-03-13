@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $pesanan->id)

@section('content')
<div class="container py-4">
    <a href="{{ route('pesanan.index') }}" class="btn btn-link px-0 mb-3">&larr; Kembali ke daftar pesanan</a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Order Details --}}
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Detail Pesanan #{{ $pesanan->id }}</h5>
                    @php
                        $statusColor = match($pesanan->status) {
                            'selesai' => 'bg-success',
                            'diproses' => 'bg-primary',
                            'menunggu_pembayaran' => 'bg-warning text-dark',
                            'dibatalkan' => 'bg-danger',
                            default => 'bg-secondary',
                        };
                    @endphp
                    <span class="badge {{ $statusColor }}">{{ str_replace('_', ' ', ucfirst($pesanan->status)) }}</span>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Produk</span>
                            <strong>
                                <a href="{{ route('produk.show', $pesanan->produk) }}">{{ $pesanan->produk->nama_produk ?? '-' }}</a>
                            </strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>UMKM</span>
                            <strong>{{ optional($pesanan->produk->umkm)->nama_umkm ?? '-' }}</strong>
                        </li>
                        @if (auth()->user()->hasFullAccess())
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Pembeli</span>
                                <strong>{{ $pesanan->user->name ?? '-' }} ({{ $pesanan->user->email ?? '-' }})</strong>
                            </li>
                        @endif
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Jumlah</span>
                            <strong>{{ $pesanan->jumlah }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Harga Satuan</span>
                            <strong>Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total Harga</span>
                            <strong class="text-primary">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Metode Pembayaran</span>
                            <strong>{{ strtoupper($pesanan->metode_pembayaran) }}</strong>
                        </li>
                        <li class="list-group-item">
                            <div class="fw-semibold mb-1">Alamat Pengiriman</div>
                            <div>{{ $pesanan->alamat_pengiriman }}</div>
                        </li>
                        @if ($pesanan->catatan)
                            <li class="list-group-item">
                                <div class="fw-semibold mb-1">Catatan</div>
                                <div class="text-muted">{{ $pesanan->catatan }}</div>
                            </li>
                        @endif
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Tanggal Pesanan</span>
                            <strong>{{ $pesanan->created_at->format('d M Y, H:i') }}</strong>
                        </li>
                        @if ($pesanan->paid_at)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tanggal Pembayaran</span>
                                <strong>{{ $pesanan->paid_at->format('d M Y, H:i') }}</strong>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            {{-- Owner: Update Status --}}
            @if (auth()->user()->hasFullAccess())
                <div class="card">
                    <div class="card-header"><h5 class="mb-0">Ubah Status Pesanan</h5></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('pesanan.update-status', $pesanan) }}" class="d-flex gap-3 align-items-end">
                            @csrf
                            @method('PATCH')
                            <div class="flex-grow-1">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="menunggu_pembayaran" @selected($pesanan->status === 'menunggu_pembayaran')>Menunggu Pembayaran</option>
                                    <option value="diproses" @selected($pesanan->status === 'diproses')>Diproses</option>
                                    <option value="selesai" @selected($pesanan->status === 'selesai')>Selesai</option>
                                    <option value="dibatalkan" @selected($pesanan->status === 'dibatalkan')>Dibatalkan</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        {{-- Bukti Pembayaran --}}
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h5 class="mb-0">Bukti Pembayaran</h5></div>
                <div class="card-body">
                    @if ($pesanan->bukti_pembayaran)
                        <p class="text-success mb-3"><i class="fas fa-check-circle"></i> Bukti sudah diunggah.</p>

                        @php
                            $ext = pathinfo($pesanan->bukti_pembayaran, PATHINFO_EXTENSION);
                            $isPdf = strtolower($ext) === 'pdf';
                        @endphp

                        @if ($isPdf)
                            <div class="mb-3">
                                <a href="{{ Storage::url($pesanan->bukti_pembayaran) }}" target="_blank" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-file-pdf me-1"></i> Lihat PDF Bukti
                                </a>
                            </div>
                        @else
                            <a href="{{ Storage::url($pesanan->bukti_pembayaran) }}" target="_blank">
                                <img src="{{ Storage::url($pesanan->bukti_pembayaran) }}"
                                     alt="Bukti Pembayaran"
                                     class="img-fluid rounded mb-3 border w-100"
                                     style="max-height:340px;object-fit:contain">
                            </a>
                        @endif

                        @if (auth()->user()->isCustomer() && $pesanan->user_id === auth()->id() && $pesanan->status !== 'dibatalkan')
                            <p class="small text-muted mb-2">Ingin ganti bukti?</p>
                        @endif
                    @else
                        <p class="text-muted mb-3">Belum ada bukti pembayaran yang diunggah.</p>
                    @endif

                    {{-- Upload form: customer only, not cancelled --}}
                    @if (auth()->user()->isCustomer() && $pesanan->user_id === auth()->id() && $pesanan->status !== 'dibatalkan' && $pesanan->status !== 'selesai')
                        <form method="POST" action="{{ route('pesanan.upload-bukti', $pesanan) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="bukti_pembayaran" class="form-label">Upload Bukti Transfer</label>
                                <input type="file" class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                                       id="bukti_pembayaran" name="bukti_pembayaran"
                                       accept=".jpg,.jpeg,.png,.pdf">
                                @error('bukti_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Format: JPG, PNG, atau PDF. Maks 2 MB.</div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Unggah Bukti</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Payment instructions --}}
            @if (auth()->user()->isCustomer() && $pesanan->status === 'menunggu_pembayaran')
                <div class="card mt-3 border-warning">
                    <div class="card-body">
                        <h6 class="card-title text-warning"><i class="fas fa-info-circle"></i> Cara Bayar</h6>
                        @switch($pesanan->metode_pembayaran)
                            @case('dana')
                                <p class="mb-1"><strong>DANA</strong>: Transfer ke nomor <strong>081234567890</strong></p>
                                <p class="text-muted small">a.n. Pemilik Gula Jawa Jongolosari</p>
                                @break
                            @case('ovo')
                                <p class="mb-1"><strong>OVO</strong>: Transfer ke nomor <strong>081234567890</strong></p>
                                <p class="text-muted small">a.n. Pemilik Gula Jawa Jongolosari</p>
                                @break
                            @case('bank')
                                <p class="mb-1"><strong>Bank BRI</strong>: Rekening <strong>1234-5678-9012</strong></p>
                                <p class="text-muted small">a.n. Pemilik Gula Jawa Jongolosari</p>
                                @break
                            @case('qris')
                                <p class="mb-1"><strong>QRIS</strong>: Scan kode QR dari pemilik toko.</p>
                                <p class="text-muted small">Nominal: <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong></p>
                                @break
                        @endswitch
                        <p class="mt-2 mb-0 small text-muted">Setelah membayar, unggah bukti transfer di atas agar pesanan dapat diproses.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
