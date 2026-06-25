<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_nota', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_nota');
            $table->string('id_barang', 50);
            $table->decimal('jumlah', 14, 2)->default(0);
            $table->integer('banyaknya')->default(0);

            $table->foreign('id_nota')->references('id_nota')->on('nota')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_nota');
    }
};
