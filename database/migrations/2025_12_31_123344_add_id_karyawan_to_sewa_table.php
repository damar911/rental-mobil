<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cek dulu apakah kolom sudah ada sebelum menambahkannya
        if (!Schema::hasColumn('sewa', 'id_karyawan')) {
            Schema::table('sewa', function (Blueprint $table) {
                $table->unsignedBigInteger('id_karyawan')->nullable()->after('id_mobil');
                
                // Jika Anda ingin menambahkan foreign key sekalian:
                $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawan')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::table('sewa', function (Blueprint $table) {
            $table->dropForeign(['id_karyawan']);
            $table->dropColumn('id_karyawan');
        });
    }
};
