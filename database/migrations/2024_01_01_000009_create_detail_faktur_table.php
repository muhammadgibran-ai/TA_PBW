<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_faktur', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_faktur');
            $table->string('id_barang', 50);
            $table->decimal('jumlah', 14, 2)->default(0);
            $table->integer('quantity')->default(0);

            $table->foreign('id_faktur')->references('id_faktur')->on('faktur')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_faktur');
    }
};
