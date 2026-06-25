<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_user');
            $table->string('id_customer', 50)->nullable();
            $table->unsignedInteger('id_nota')->nullable();
            $table->dateTime('tanggal_pesanan')->useCurrent();
            $table->enum('status', [
                'Menunggu Konfirmasi',
                'Diproses',
                'Siap Diambil',
                'Selesai',
                'Dibatalkan',
            ])->default('Menunggu Konfirmasi');
            $table->text('catatan')->nullable();
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->tinyInteger('admin_hidden')->default(0);
            $table->decimal('total', 14, 2)->default(0);

            $table->foreign('id_user')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
