<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumenpencarikerja', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->enum('jenisdokumen', [
                'foto',
                'ktp',
                'ijazah',
                'dokumenlainnya',
            ]);

            $table->string('namafile', 255);
            $table->string('path', 500);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumenpencarikerja');
    }
};