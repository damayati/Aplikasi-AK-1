<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencarikerja', function (Blueprint $table) {
            $table->id();

            // Nomor dan akses
            $table->string('nomorpendaftaran', 50)->unique();
            $table->string('kodeakses', 20);

            // Identitas
            $table->string('nik', 16)->unique();
            $table->string('namalengkap', 150);
            $table->string('tempatlahir', 100);
            $table->date('tanggallahir');
            $table->enum('jeniskelamin', [
                'Laki-laki',
                'Perempuan'
            ]);
            $table->string('statusperkawinan', 50);
            $table->string('agama', 50);

            // Alamat
            $table->text('alamat');
            $table->string('desa', 100);
            $table->string('kecamatan', 100);
            $table->string('kabupaten', 100);
            $table->string('provinsi', 100);

            // Kontak
            $table->string('nohp', 20)->nullable();
            $table->string('email', 150)->nullable();

            // Penempatan
            $table->string('diterimadipenempatan', 200)->nullable();
            $table->date('tanggalpenempatan')->nullable();

            // Status pendaftaran
            $table->enum('status', [
                'MENUNGGU VERIFIKASI',
                'PERLU PERBAIKAN',
                'DITOLAK',
                'AK/I TERBIT',
            ])->default('MENUNGGU VERIFIKASI');

            // Catatan admin
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencarikerja');
    }
};