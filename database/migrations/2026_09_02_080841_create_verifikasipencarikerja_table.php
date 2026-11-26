<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasipencarikerja', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->foreignId('adminid')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('aksi', [
                'PERLU PERBAIKAN',
                'DISETUJUI',
                'DITOLAK',
            ]);

            $table->text('catatan')->nullable();
            $table->timestamp('tanggalverifikasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasipencarikerja');
    }
};