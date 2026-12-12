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
        Schema::create('detail_tagihan', function (Blueprint $table) {
        $table->id('id_detail');

        $table->unsignedBigInteger('id_tagihan');
        $table->unsignedBigInteger('id_komponen');

        $table->decimal('nominal', 12, 2);

        $table->timestamps();

        $table->foreign('id_tagihan')
            ->references('id_tagihan')
            ->on('tagihan')
            ->onUpdate('cascade')
            ->onDelete('cascade');

        $table->foreign('id_komponen')
            ->references('id_komponen')
            ->on('komponen_biaya')
            ->onUpdate('cascade')
            ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_tagihan');
    }
};
