<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Umkm;
use App\Models\Produk;
use App\Models\KategoriRasa;
use App\Models\User;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $pesananQuery = Pesanan::query();
        $pesananQuery->whereHas('produk.umkm', fn($q) => $q->where('user_id', $user->id));

        $data = [
            'total_umkm' => Umkm::count(),
            'total_produk' => Produk::count(),
            'total_kategori' => KategoriRasa::count(),
            'total_owner' => User::whereIn('role', ['owner', 'admin'])->count(),
            'total_pesanan' => (clone $pesananQuery)->count(),
            'pesanan_menunggu' => (clone $pesananQuery)->where('status', 'menunggu_pembayaran')->count(),
            'total_pendapatan' => (clone $pesananQuery)->where('status', 'selesai')->sum('total_harga'),
            'produk_terbaru' => Produk::with('umkm', 'kategoriRasa')
                                    ->latest()
                                    ->take(5)
                                    ->get(),
            'umkm_teraktif' => Umkm::withCount('produk')
                                    ->having('produk_count', '>', 0)
                                    ->orderBy('produk_count', 'desc')
                                    ->take(5)
                                    ->get(),
            'pesanan_terbaru' => (clone $pesananQuery)->with(['user', 'produk'])
                                    ->latest()
                                    ->take(5)
                                    ->get(),
        ];

        // Data untuk chart (produk per kategori)
        $chartData = KategoriRasa::withCount('produk')->get();

        return view('dashboard', compact('data', 'chartData'));
    }
}
