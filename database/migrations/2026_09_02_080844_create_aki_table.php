<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aki', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->unique()
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->date('tanggalterbit');

            $table->string('filepdf', 500)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aki');
    }
};