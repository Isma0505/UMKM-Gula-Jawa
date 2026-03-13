<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Umkm;
use App\Models\User;
use App\Models\KategoriRasa;
use App\Models\FotoProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('umkm', 'kategoriRasa', 'fotoProduk');

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_rasa_id', $request->kategori);
        }

        // Sorting
        if ($request->filled('sort')) {
            if ($request->sort == 'populer') {
                $query->orderBy('terjual', 'desc');
            } elseif ($request->sort == 'harga_rendah') {
                $query->orderBy('harga', 'asc');
            } elseif ($request->sort == 'harga_tinggi') {
                $query->orderBy('harga', 'desc');
            }
        } else {
            $query->latest();
        }

        $produk = $query->paginate(12);
        $kategoriRasa = KategoriRasa::all();

        return view('produk.index', compact('produk', 'kategoriRasa'));
    }

    public function create()
    {
        $umkmList = Umkm::where('status', 'aktif')->get();

        $kategoriRasa = KategoriRasa::all();

        return view('produk.create', compact('umkmList', 'kategoriRasa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'umkm_id' => 'required|exists:umkm,id',
            'kategori_rasa_id' => 'required|exists:kategori_rasa,id',
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'berat_gram' => 'required|integer|min:0',
            'foto.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['status'] = $request->stok > 0 ? 'tersedia' : 'habis';

        $produk = Produk::create($data);

        // Upload multiple foto
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $index => $foto) {
                $path = $foto->store('produk-photos', 'public');

                FotoProduk::create([
                    'produk_id' => $produk->id,
                    'foto' => $path,
                    'is_primary' => $index === 0, // Foto pertama sebagai primary
                ]);
            }
        }

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        $produk->load('umkm', 'kategoriRasa', 'fotoProduk');
        return view('produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $this->authorizeManage($produk);

        $umkmList = Umkm::where('status', 'aktif')->get();

        $kategoriRasa = KategoriRasa::all();

        return view('produk.edit', compact('produk', 'umkmList', 'kategoriRasa'));
    }

    public function update(Request $request, Produk $produk)
    {
        $this->authorizeManage($produk);

        $request->validate([
            'umkm_id' => 'required|exists:umkm,id',
            'kategori_rasa_id' => 'required|exists:kategori_rasa,id',
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'berat_gram' => 'required|integer|min:0',
            'foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();
        $data['status'] = $request->stok > 0 ? 'tersedia' : 'habis';

        $produk->update($data);

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $foto) {
                $path = $foto->store('produk-photos', 'public');

                FotoProduk::create([
                    'produk_id' => $produk->id,
                    'foto' => $path,
                    'is_primary' => !$produk->fotoProduk()->exists(), // Jadi primary jika belum ada foto
                ]);
            }
        }

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $this->authorizeManage($produk);

        // Hapus semua foto
        foreach ($produk->fotoProduk as $foto) {
            Storage::disk('public')->delete($foto->foto);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function deleteFoto($id)
    {
        $foto = FotoProduk::findOrFail($id);
        $produk = $foto->produk;

        $this->authorizeManage($produk);

        Storage::disk('public')->delete($foto->foto);
        $foto->delete();

        // Jika foto yang dihapus adalah primary, set foto lain sebagai primary
        if ($foto->is_primary) {
            $fotoLain = $produk->fotoProduk()->first();
            if ($fotoLain) {
                $fotoLain->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    private function authorizeManage(Produk $produk)
    {
        if (!$this->currentUser()->hasFullAccess()) {
            abort(403, 'Unauthorized action.');
        }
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
