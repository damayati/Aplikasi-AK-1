<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perbaikanpencarikerja', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->text('catatan');

            $table->enum('status', [
                'BELUM DIPERBAIKI',
                'SUDAH DIPERBAIKI',
            ])->default('BELUM DIPERBAIKI');

            $table->timestamp('tanggalperbaikan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perbaikanpencarikerja');
    }
};