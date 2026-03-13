<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(): View
    {
        $user = $this->currentUser();

        $query = Pesanan::with(['user', 'produk.umkm']);

        if ($user->isCustomer()) {
            $query->where('user_id', $user->id);
        } else {
            // Owner only sees orders for products belonging to their own UMKM(s)
            $query->whereHas('produk.umkm', fn($q) => $q->where('user_id', $user->id));
        }

        $pesanan = $query->latest()->paginate(10);

        return view('pesanan.index', compact('pesanan'));
    }

    public function store(Request $request, Produk $produk): RedirectResponse
    {
        $user = $this->currentUser();

        if (!$user->isCustomer()) {
            return back()->with('error', 'Hanya user pembeli yang dapat membuat pesanan.');
        }

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:dana,ovo,bank,qris',
            'alamat_pengiriman' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $produk, $user) {
            $produk = Produk::query()->lockForUpdate()->findOrFail($produk->id);

            if ($produk->status !== 'tersedia' || $produk->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok produk tidak mencukupi untuk pesanan ini.',
                ]);
            }

            $sisaStok = $produk->stok - $validated['jumlah'];

            Pesanan::create([
                'user_id' => $user->id,
                'produk_id' => $produk->id,
                'jumlah' => $validated['jumlah'],
                'harga_satuan' => $produk->harga,
                'total_harga' => $produk->harga * $validated['jumlah'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status' => 'menunggu_pembayaran',
                'alamat_pengiriman' => $validated['alamat_pengiriman'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $produk->decrement('stok', $validated['jumlah']);

            if ($sisaStok <= 0) {
                $produk->update(['status' => 'habis']);
            }
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat dan menunggu pembayaran.');
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $user = $this->currentUser();

        if (!$user->hasFullAccess()) {
            return back()->with('error', 'Hanya pemilik yang dapat mengubah status pesanan.');
        }

        $validated = $request->validate([
            'status' => 'required|in:menunggu_pembayaran,diproses,selesai,dibatalkan',
        ]);

        DB::transaction(function () use ($validated, $pesanan) {
            $statusLama = $pesanan->status;
            $produk = $pesanan->produk()->lockForUpdate()->first();

            if ($validated['status'] === 'dibatalkan' && $statusLama !== 'dibatalkan') {
                $produk->increment('stok', $pesanan->jumlah);
                if ($produk->status === 'habis' && $produk->stok > 0) {
                    $produk->update(['status' => 'tersedia']);
                }

                if ($statusLama === 'selesai' && $produk->terjual >= $pesanan->jumlah) {
                    $produk->decrement('terjual', $pesanan->jumlah);
                }
            }

            if ($validated['status'] === 'selesai' && $statusLama !== 'selesai') {
                $produk->increment('terjual', $pesanan->jumlah);
                if (!$pesanan->paid_at) {
                    $pesanan->paid_at = now();
                }
            }

            $pesanan->status = $validated['status'];
            $pesanan->save();
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function show(Pesanan $pesanan): View
    {
        $user = $this->currentUser();

        // Customer can only view own orders; owner can only view orders for their UMKM
        if ($user->isCustomer()) {
            abort_if($pesanan->user_id !== $user->id, 403);
        } else {
            $umkmOwner = optional($pesanan->produk)->umkm;
            abort_if(!$umkmOwner || $umkmOwner->user_id !== $user->id, 403);
        }

        $pesanan->load(['user', 'produk.umkm', 'produk.kategoriRasa']);

        return view('pesanan.show', compact('pesanan'));
    }

    public function uploadBukti(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $user = $this->currentUser();

        abort_if(!$user->isCustomer() || $pesanan->user_id !== $user->id, 403);
        abort_if($pesanan->status === 'dibatalkan', 422, 'Pesanan sudah dibatalkan.');

        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Remove old file if exists
        if ($pesanan->bukti_pembayaran) {
            Storage::disk('public')->delete($pesanan->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        $pesanan->update(['bukti_pembayaran' => $path]);

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    private function currentUser(): User
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(403, 'Unauthorized action.');
        }

        return $user;
    }
}