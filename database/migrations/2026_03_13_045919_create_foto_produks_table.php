<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    if (Schema::hasTable('foto_produk')) {
        return;
    }

    Schema::create('foto_produk', function (Blueprint $table) {
        $table->id();
            $table->foreignId('produk_id')->constrained('produk')->onDelete('cascade');
        $table->string('foto');
        $table->boolean('is_primary')->default(false);
        $table->timestamps();
    });
}
};
