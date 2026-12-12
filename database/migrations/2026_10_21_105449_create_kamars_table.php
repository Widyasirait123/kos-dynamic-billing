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
        Schema::create('kamar', function (Blueprint $table) {
        $table->id('id_kamar');
        $table->string('nomor_kamar')->unique();
        $table->string('tipe_kamar')->nullable();
        $table->decimal('harga_sewa', 12, 2);
        $table->enum('status_kamar', ['Tersedia', 'Terisi'])->default('Tersedia');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
