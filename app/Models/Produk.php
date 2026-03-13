<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'umkm_id', 'kategori_rasa_id', 'nama_produk',
        'deskripsi', 'harga', 'stok', 'berat_gram',
        'terjual', 'status'
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'terjual' => 'integer'
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }

    public function kategoriRasa()
    {
        return $this->belongsTo(KategoriRasa::class);
    }

    public function fotoProduk()
    {
        return $this->hasMany(FotoProduk::class);
    }

    public function fotoUtama()
    {
        return $this->hasOne(FotoProduk::class)->where('is_primary', true);
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
}
