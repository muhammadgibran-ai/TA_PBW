<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nota', function (Blueprint $table) {
            $table->unsignedInteger('id_nota')->primary();
            $table->date('tanggal_nota');
            $table->decimal('total', 14, 2)->default(0);
            $table->string('id_petugas', 50);
            $table->string('id_customer', 50);

            $table->foreign('id_petugas')->references('id_petugas')->on('petugas');
            $table->foreign('id_customer')->references('id_customer')->on('customer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nota');
    }
};
