<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();

            $table->string('namainstansi', 200)->nullable();
            $table->string('namadinas', 200)->nullable();
            $table->text('alamatinstansi')->nullable();

            $table->string('logo', 500)->nullable();

            $table->string('namapetugas', 150)->nullable();
            $table->string('nippetugas', 50)->nullable();

            $table->string('tandatangan', 500)->nullable();
            $table->string('stempel', 500)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};