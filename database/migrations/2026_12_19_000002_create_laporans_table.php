<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 30)->unique();
            $table->string('kategori');
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->dateTime('waktu_laporan');
            $table->string('foto')->nullable();
            $table->enum('status', ['menunggu_verifikasi', 'diproses', 'selesai', 'ditolak'])
                ->default('menunggu_verifikasi');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->index(['status', 'kategori']);
            $table->index('waktu_laporan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
