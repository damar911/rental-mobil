<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('sewa', function (Blueprint $table) {
            // Cek apakah kolom id_karyawan sudah ada
            if (!Schema::hasColumn('sewa', 'id_karyawan')) {
                $table->foreignId('id_karyawan')->nullable()->after('id_mobil')->constrained('karyawan');
            }
        });

        Schema::table('mobil', function (Blueprint $table) {
            // Cek apakah kolom transmisi sudah ada
            if (!Schema::hasColumn('mobil', 'transmisi')) {
                $table->enum('transmisi', ['Manual', 'Matic'])->after('model');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mobil', function (Blueprint $table) {
            //
        });
    }
};
