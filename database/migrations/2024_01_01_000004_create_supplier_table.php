<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->string('id_supplier', 50)->primary();
            $table->string('nama_supplier', 255);
            $table->text('alamat_supplier')->nullable();
            $table->string('no_telp_supplier', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};
