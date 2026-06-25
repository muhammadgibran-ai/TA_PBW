<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->string('id_barang', 50)->primary();
            $table->string('nama_barang', 255);
            $table->integer('stok_barang')->default(0);
            $table->string('satuan', 50)->nullable();
            $table->decimal('harga_satuan', 14, 2)->default(0);
            $table->string('gambar_barang', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
