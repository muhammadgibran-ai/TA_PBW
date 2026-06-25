<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faktur', function (Blueprint $table) {
            $table->unsignedInteger('id_faktur')->primary();
            $table->string('no_faktur', 100)->nullable();
            $table->date('tanggal_faktur');
            $table->decimal('total', 14, 2)->default(0);
            $table->string('id_supplier', 50);
            $table->string('id_petugas', 50);

            $table->foreign('id_supplier')->references('id_supplier')->on('supplier');
            $table->foreign('id_petugas')->references('id_petugas')->on('petugas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faktur');
    }
};
