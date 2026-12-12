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
        Schema::create('riwayat_hunian', function (Blueprint $table) {
        $table->id('id_hunian');

        $table->unsignedBigInteger('id_penghuni');
        $table->unsignedBigInteger('id_kamar');

        $table->date('tanggal_masuk');
        $table->date('tanggal_keluar')->nullable();

        $table->enum('status_hunian', [
            'Aktif',
            'Tidak Aktif'
        ])->default('Aktif');

        $table->timestamps();

        $table->foreign('id_penghuni')
            ->references('id_penghuni')
            ->on('penghuni')
            ->onUpdate('cascade')
            ->onDelete('restrict');

        $table->foreign('id_kamar')
            ->references('id_kamar')
            ->on('kamar')
            ->onUpdate('cascade')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_hunian');
    }
};
