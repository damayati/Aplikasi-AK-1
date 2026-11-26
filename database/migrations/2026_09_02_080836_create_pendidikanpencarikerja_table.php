<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendidikanpencarikerja', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->foreignId('pendidikanid')
                ->constrained('pendidikan')
                ->restrictOnDelete();

            $table->foreignId('jurusanid')
                ->nullable()
                ->constrained('jurusan')
                ->nullOnDelete();

            $table->string('namasekolah', 200);
            $table->string('programstudi', 150)->nullable();
            $table->year('tahunmasuk')->nullable();
            $table->year('tahunlulus')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendidikanpencarikerja');
    }
};