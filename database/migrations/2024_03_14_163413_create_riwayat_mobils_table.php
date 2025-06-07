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
        Schema::create('riwayat_mobils', function (Blueprint $table) {
            $table->id();
            $table->integer('id_mobil');
            $table->integer('id_user');
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->string('biaya_sewa');
            $table->enum('verifikasi', ['diterima', 'ditolak']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_mobils');
    }
};
