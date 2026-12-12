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
        Schema::create('komponen_biaya', function (Blueprint $table) {
        $table->id('id_komponen');
        $table->string('nama_komponen');

        $table->enum('jenis_biaya', [
            'Tetap',
            'Berubah',
            'Kondisional'
        ]);

        $table->decimal('nominal_default', 12, 2)->nullable();

        $table->enum('status_komponen', [
            'Aktif',
            'Tidak Aktif'
        ])->default('Aktif');

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komponen_biaya');
    }
};
