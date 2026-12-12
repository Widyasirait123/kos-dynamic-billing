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
        Schema::create('tagihan', function (Blueprint $table) {
        $table->id('id_tagihan');

        $table->unsignedBigInteger('id_penghuni');

        $table->date('periode');
        $table->date('tanggal_tagihan');
        $table->date('tanggal_jatuh_tempo');

        $table->decimal('total_tagihan', 12, 2)->default(0);

        $table->enum('status_tagihan', [
            'Belum Lunas',
            'Terlambat',
            'Lunas'
        ])->default('Belum Lunas');

        $table->timestamps();

        $table->foreign('id_penghuni')
            ->references('id_penghuni')
            ->on('penghuni')
            ->onUpdate('cascade')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
