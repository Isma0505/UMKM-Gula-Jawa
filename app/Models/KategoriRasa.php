<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriRasa extends Model
{
    use HasFactory;

    protected $table = 'kategori_rasa';

    protected $fillable = ['nama_rasa', 'deskripsi', 'icon'];

    public function produk()
    {
        return $this->hasMany(Produk::class);
    }
}
