<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petugas', function (Blueprint $table) {
            $table->string('id_petugas', 50)->primary();
            $table->string('nama_petugas', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petugas');
    }
};
