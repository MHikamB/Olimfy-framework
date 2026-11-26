<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perluas kolom jenjang pada peserta_profiles agar mendukung seluruh jenjang M2.
     */
    public function up(): void
    {
        $this->dropJenjangCheckConstraint();

        Schema::table('peserta_profiles', function (Blueprint $table) {
            $table->string('jenjang')->default('Mahasiswa')->change();
        });
    }

    /**
     * Kembalikan kolom jenjang ke enum semula saat rollback.
     */
    public function down(): void
    {
        $this->dropJenjangCheckConstraint();

        DB::table('peserta_profiles')
            ->whereNotIn('jenjang', ['SMA/SMK', 'Mahasiswa', 'Umum'])
            ->update(['jenjang' => 'SMA/SMK']);

        Schema::table('peserta_profiles', function (Blueprint $table) {
            $table->enum('jenjang', ['SMA/SMK', 'Mahasiswa', 'Umum'])
                ->default('Mahasiswa')
                ->change();
        });
    }

    /**
     * Lepas check constraint enum bawaan PostgreSQL sebelum tipe kolom diubah.
     */
    private function dropJenjangCheckConstraint(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement(
                'ALTER TABLE peserta_profiles DROP CONSTRAINT IF EXISTS peserta_profiles_jenjang_check'
            );
        }
    }
};
