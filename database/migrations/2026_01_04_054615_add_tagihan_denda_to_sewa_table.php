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
            // Tambahkan total_tagihan jika belum ada
            if (!Schema::hasColumn('sewa', 'total_tagihan')) {
                $table->integer('total_tagihan')->after('tanggal_aktual_kembali');
            }

            // Tambahkan denda jika belum ada (sesuai nama file migrasinya)
            if (!Schema::hasColumn('sewa', 'denda')) {
                $table->integer('denda')->default(0)->after('total_tagihan');
            }
        });
    }
    
    public function down()
    {
        Schema::table('sewa', function (Blueprint $table) {
            $table->dropColumn(['total_tagihan','denda']);
        });
    }
};