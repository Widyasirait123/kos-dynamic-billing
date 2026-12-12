<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
        $table->id('id_pembayaran');

        $table->unsignedBigInteger('id_tagihan');

        $table->dateTime('tanggal_pembayaran');
        $table->decimal('jumlah_bayar', 12, 2);
        $table->string('bukti_pembayaran');

        $table->enum('status_pembayaran', [
            'Menunggu Verifikasi',
            'Lunas',
            'Ditolak'
        ])->default('Menunggu Verifikasi');

        $table->timestamps();

        $table->foreign('id_tagihan')
            ->references('id_tagihan')
            ->on('tagihan')
            ->onUpdate('cascade')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
