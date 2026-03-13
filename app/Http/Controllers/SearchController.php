<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Umkm;
use App\Models\KategoriRasa;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        $kategori = $request->get('kategori');
        $sort = $request->get('sort', 'terbaru');

        $produkQuery = Produk::with('umkm', 'kategoriRasa', 'fotoProduk')
            ->where('status', 'tersedia');

        if ($query) {
            $produkQuery->where(function($q) use ($query) {
                $q->where('nama_produk', 'like', "%{$query}%")
                  ->orWhere('deskripsi', 'like', "%{$query}%")
                  ->orWhereHas('umkm', function($q) use ($query) {
                      $q->where('nama_umkm', 'like', "%{$query}%");
                  });
            });
        }

        if ($kategori) {
            $produkQuery->where('kategori_rasa_id', $kategori);
        }

        // Sorting
        switch ($sort) {
            case 'populer':
                $produkQuery->orderBy('terjual', 'desc');
                break;
            case 'harga_rendah':
                $produkQuery->orderBy('harga', 'asc');
                break;
            case 'harga_tinggi':
                $produkQuery->orderBy('harga', 'desc');
                break;
            default:
                $produkQuery->latest();
                break;
        }

        $produk = $produkQuery->paginate(12);
        $kategoriList = KategoriRasa::withCount('produk')->get();
        $umkmPopuler = Umkm::withCount('produk')
            ->orderBy('produk_count', 'desc')
            ->take(5)
            ->get();

        return view('search.results', compact('produk', 'query', 'kategoriList', 'umkmPopuler', 'kategori', 'sort'));
    }

    public function popular()
    {
        $produkPopuler = Produk::with('umkm', 'kategoriRasa', 'fotoProduk')
            ->where('status', 'tersedia')
            ->orderBy('terjual', 'desc')
            ->take(20)
            ->get();

        return view('search.popular', compact('produkPopuler'));
    }
}
