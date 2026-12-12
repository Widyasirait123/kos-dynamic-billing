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
        Schema::create('verifikasi_pembayaran', function (Blueprint $table) {
        $table->id('id_verifikasi');

        $table->unsignedBigInteger('id_pembayaran');
        $table->unsignedBigInteger('id_user');

        $table->dateTime('tanggal_verifikasi');

        $table->enum('status_verifikasi', [
            'Diterima',
            'Ditolak'
        ]);

        $table->text('catatan')->nullable();

        $table->timestamps();

        $table->foreign('id_pembayaran')
            ->references('id_pembayaran')
            ->on('pembayaran')
            ->onUpdate('cascade')
            ->onDelete('restrict');

        $table->foreign('id_user')
            ->references('id_user')
            ->on('users')
            ->onUpdate('cascade')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifikasi_pembayaran');
    }
};
