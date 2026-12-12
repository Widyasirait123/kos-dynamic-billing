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
        Schema::create('penghuni', function (Blueprint $table) {
        $table->id('id_penghuni');

        $table->unsignedBigInteger('id_user')->unique();

        $table->text('alamat')->nullable();

        $table->enum('status_tinggal', [
            'Aktif',
            'Tidak Aktif'
        ])->default('Aktif');

        $table->timestamps();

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
        Schema::dropIfExists('penghuni');
    }
};
