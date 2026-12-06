<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. BUAT TABEL USERS TERLEBIH DAHULU (Karena direferensikan oleh tabel lain)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin'])->default('admin');
            $table->string('foto')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // MASTER PENDIDIKAN
        Schema::create('pendidikan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // MASTER JURUSAN
        Schema::create('jurusan', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // MASTER KEAHLIAN
        Schema::create('keahlian', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // MASTER AGAMA
        Schema::create('agama', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // DATA PENCARI KERJA
        Schema::create('pencarikerja', function (Blueprint $table) {
            $table->id();

            $table->string('nomorpendaftaran', 50)->unique();
            $table->string('kodeakses', 20);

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

            $table->text('alamat');
            $table->string('desa', 100);
            $table->string('kecamatan', 100);
            $table->string('kabupaten', 100);
            $table->string('provinsi', 100);

            $table->string('nohp', 20)->nullable();
            $table->string('statuspekerjaan', 50)->nullable();

            $table->string('diterimadipenempatan', 200)->nullable();
            $table->date('tanggalpenempatan')->nullable();

            $table->enum('status', [
                'MENUNGGU VERIFIKASI',
                'PERLU PERBAIKAN',
                'DITOLAK',
                'MENUNGGU PENERBITAN',
                'AK/I TERBIT'
            ])->default('MENUNGGU VERIFIKASI');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });

        // PENDIDIKAN PENCARI KERJA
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

        // KEAHLIAN PENCARI KERJA
        Schema::create('keahlianpencarikerja', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->foreignId('keahlianid')
                ->nullable()
                ->constrained('keahlian')
                ->nullOnDelete();

            $table->string('namakeahlian', 150);
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });

        // DOKUMEN PENCARI KERJA
        Schema::create('dokumenpencarikerja', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->enum('jenisdokumen', [
                'foto',
                'ktp',
                'ijazah',
                'dokumenlainnya'
            ]);

            $table->string('namafile', 255);
            $table->string('path', 500);

            $table->timestamps();
        });

        // VERIFIKASI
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
                'DITOLAK'
            ]);

            $table->text('catatan')->nullable();
            $table->timestamp('tanggalverifikasi')->nullable();

            $table->timestamps();
        });

        // PERBAIKAN
        Schema::create('perbaikanpencarikerja', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->text('catatan');

            $table->enum('status', [
                'BELUM DIPERBAIKI',
                'SUDAH DIPERBAIKI'
            ])->default('BELUM DIPERBAIKI');

            $table->timestamp('tanggalperbaikan')->nullable();

            $table->timestamps();
        });

        // KARTU AK/I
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

        // LAPORAN AK/I
        Schema::create('laporanaki', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pencarikerjaid')
                ->constrained('pencarikerja')
                ->cascadeOnDelete();

            $table->enum('laporan', [
                'Pertama',
                'Kedua',
                'Ketiga'
            ]);

            $table->date('tanggal')->nullable();
            $table->string('namapetugas', 150)->nullable();
            $table->string('snippetugas', 50)->nullable();
            $table->string('tandatangan', 500)->nullable();

            $table->timestamps();

            $table->unique([
                'pencarikerjaid',
                'laporan'
            ]);
        });

        // PENGATURAN
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();

            $table->string('namainstansi', 200)->nullable();
            $table->string('namadinas', 200)->nullable();
            $table->text('alamatinstansi')->nullable();

            $table->string('logo', 500)->nullable();

            // Diperbaiki dari $file menjadi $table
            $table->string('namapetugas', 150)->nullable();
            $table->string('snippetugas', 50)->nullable();

            $table->string('tandatangan', 500)->nullable();
            $table->string('stempel', 500)->nullable();

            $table->timestamps();
        });

        // LOG AKTIVITAS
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
        Schema::dropIfExists('laporanaki');
        Schema::dropIfExists('aki');
        Schema::dropIfExists('perbaikanpencarikerja');
        Schema::dropIfExists('verifikasipencarikerja');
        Schema::dropIfExists('dokumenpencarikerja');
        Schema::dropIfExists('keahlianpencarikerja');
        Schema::dropIfExists('pendidikanpencarikerja');
        Schema::dropIfExists('pencarikerja');

        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('agama');
        Schema::dropIfExists('keahlian');
        Schema::dropIfExists('jurusan');
        Schema::dropIfExists('pendidikan');
        Schema::dropIfExists('users');
    }
};