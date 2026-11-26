<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporanaki', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->enum('laporan', [
                'Pertama',
                'Kedua',
                'Ketiga',
            ]);

            $table->date('tanggal')->nullable();

            $table->string('namapetugas', 150)->nullable();
            $table->string('nippetugas', 50)->nullable();

            $table->string('tandatangan', 500)->nullable();

            $table->timestamps();

            $table->unique([
                'pencarikerjaid',
                'laporan'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporanaki');
    }
};