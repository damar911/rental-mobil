<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('pelanggan', function (Blueprint $table) {
        // Hanya tambahkan password jika belum ada
        if (!Schema::hasColumn('pelanggan', 'password')) {
            $table->string('password')->after('email'); // Sesuaikan posisi kolomnya
        }
    });
}

public function down()
{
    Schema::table('pelanggan', function (Blueprint $table) {
        if (Schema::hasColumn('pelanggan', 'password')) {
            $table->dropColumn('password');
        }
    });
}
};