<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriRasa;

class KategoriRasaSeeder extends Seeder
{
    public function run(): void
    {
        $rasa = [
            ['nama_rasa' => 'Jahe', 'deskripsi' => 'Gula Jawa dengan campuran jahe yang menghangatkan', 'icon' => 'ginger.png'],
            ['nama_rasa' => 'Lemon', 'deskripsi' => 'Perpaduan manis gula jawa dengan segarnya lemon', 'icon' => 'lemon.png'],
            ['nama_rasa' => 'Kayu Manis', 'deskripsi' => 'Aroma khas kayu manis yang memikat', 'icon' => 'cinnamon.png'],
            ['nama_rasa' => 'Original', 'deskripsi' => 'Gula Jawa murni tanpa campuran', 'icon' => 'original.png'],
            ['nama_rasa' => 'Pandan', 'deskripsi' => 'Wanginya pandan yang alami', 'icon' => 'pandan.png'],
        ];

        foreach ($rasa as $r) {
            KategoriRasa::updateOrCreate(
                ['nama_rasa' => $r['nama_rasa']],
                $r,
            );
        }
    }
}
