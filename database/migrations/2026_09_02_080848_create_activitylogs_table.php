<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activitylogs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('adminid')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('aktivitas', 255);
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activitylogs');
    }
};