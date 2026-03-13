<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    if (Schema::hasTable('produk')) {
        return;
    }

    Schema::create('produk', function (Blueprint $table) {
        $table->id();
            $table->foreignId('umkm_id')->constrained('umkm')->onDelete('cascade');
        $table->foreignId('kategori_rasa_id')->constrained('kategori_rasa')->onDelete('restrict');
        $table->string('nama_produk');
        $table->text('deskripsi')->nullable();
        $table->decimal('harga', 12, 2);
        $table->integer('stok')->default(0);
        $table->integer('berat_gram')->default(250);
        $table->integer('terjual')->default(0);
        $table->enum('status', ['tersedia', 'habis'])->default('tersedia');
        $table->timestamps();
    });
}

};
