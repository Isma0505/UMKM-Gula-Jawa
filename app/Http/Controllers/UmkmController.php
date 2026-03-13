<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    public function index()
    {
        if ($this->currentUser()->hasFullAccess()) {
            $umkm = Umkm::with('user', 'produk')->latest()->paginate(10);
        } else {
            $umkm = Umkm::where('user_id', Auth::id())->with('produk')->paginate(10);
        }

        return view('umkm.index', compact('umkm'));
    }

    public function create()
    {
        return view('umkm.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_umkm' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'foto_umkm' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // Buat user baru untuk pemilik UMKM
        $user = User::create([
            'name' => $request->pemilik,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_OWNER,
        ]);

        $data = $request->except(['email', 'password', 'foto_umkm']);
        $data['user_id'] = $user->id;

        if ($request->hasFile('foto_umkm')) {
            $path = $request->file('foto_umkm')->store('umkm-photos', 'public');
            $data['foto_umkm'] = $path;
        }

        Umkm::create($data);

        return redirect()->route('umkm.index')
            ->with('success', 'UMKM berhasil ditambahkan.');
    }

    public function show(Umkm $umkm)
    {
        $this->authorizeView($umkm);
        $umkm->load('produk.kategoriRasa', 'produk.fotoProduk');
        return view('umkm.show', compact('umkm'));
    }

    public function edit(Umkm $umkm)
    {
        $this->authorizeView($umkm);
        return view('umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $this->authorizeView($umkm);

        $request->validate([
            'nama_umkm' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'foto_umkm' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = $request->except('foto_umkm');

        if ($request->hasFile('foto_umkm')) {
            if ($umkm->foto_umkm) {
                Storage::disk('public')->delete($umkm->foto_umkm);
            }
            $path = $request->file('foto_umkm')->store('umkm-photos', 'public');
            $data['foto_umkm'] = $path;
        }

        $umkm->update($data);
        $umkm->user()->update([
            'name' => $request->pemilik,
        ]);

        return redirect()->route('umkm.index')
            ->with('success', 'UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        $this->authorizeView($umkm);

        // Hapus foto jika ada
        if ($umkm->foto_umkm) {
            Storage::disk('public')->delete($umkm->foto_umkm);
        }

        // Hapus user terkait (jika bukan admin yang menghapus)
        if ($this->currentUser()->hasFullAccess()) {
            $umkm->user()->delete();
        }

        $umkm->delete();

        return redirect()->route('umkm.index')
            ->with('success', 'UMKM berhasil dihapus.');
    }

    private function authorizeView(Umkm $umkm)
    {
        if (!$this->currentUser()->hasFullAccess()) {
            abort(403, 'Unauthorized action.');
        }

        if (!$this->currentUser()->isAdmin() && $umkm->user_id !== Auth::id()) {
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
