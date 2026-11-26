
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE pencarikerja
            MODIFY status ENUM(
                'MENUNGGU VERIFIKASI',
                'PERLU PERBAIKAN',
                'DITOLAK',
                'MENUNGGU PENERBITAN',
                'AK/I TERBIT'
            ) NOT NULL DEFAULT 'MENUNGGU VERIFIKASI'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE pencarikerja
            MODIFY status ENUM(
                'MENUNGGU VERIFIKASI',
                'PERLU PERBAIKAN',
                'DITOLAK',
                'AK/I TERBIT'
            ) NOT NULL DEFAULT 'MENUNGGU VERIFIKASI'
        ");
    }
};
