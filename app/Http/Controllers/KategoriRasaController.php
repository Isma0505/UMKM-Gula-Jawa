<?php

namespace App\Http\Controllers;

use App\Models\KategoriRasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KategoriRasaController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin')->except(['index', 'show']);
    }

    public function index()
    {
        $kategori = KategoriRasa::withCount('produk')->get();
        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rasa' => 'required|string|max:100|unique:kategori_rasa',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:1024',
        ]);

        $data = $request->all();

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('kategori-icons', 'public');
        }

        KategoriRasa::create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori rasa berhasil ditambahkan.');
    }

    public function show(KategoriRasa $kategori)
    {
        $kategori->load('produk.umkm', 'produk.fotoProduk');
        return view('kategori.show', compact('kategori'));
    }

    public function edit(KategoriRasa $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriRasa $kategori)
    {
        $request->validate([
            'nama_rasa' => 'required|string|max:100|unique:kategori_rasa,nama_rasa,' . $kategori->id,
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:1024',
        ]);

        $data = $request->all();

        if ($request->hasFile('icon')) {
            // Hapus icon lama
            if ($kategori->icon) {
                Storage::disk('public')->delete($kategori->icon);
            }
            $data['icon'] = $request->file('icon')->store('kategori-icons', 'public');
        }

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori rasa berhasil diperbarui.');
    }

    public function destroy(KategoriRasa $kategori)
    {
        // Cek apakah kategori masih digunakan produk
        if ($kategori->produk()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }

        if ($kategori->icon) {
            Storage::disk('public')->delete($kategori->icon);
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori rasa berhasil dihapus.');
    }
}
