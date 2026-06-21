<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            // Cek apakah kolom password sudah ada
            if (!Schema::hasColumn('pelanggan', 'password')) {
                $table->string('password')->after('email');
            }

            // Tambahkan kolom auth lain jika ada (misal: remember_token)
            if (!Schema::hasColumn('pelanggan', 'remember_token')) {
                $table->rememberToken();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->dropColumn(['password', 'remember_token', 'email_verified_at']);
            
            // Kembalikan user_id jika perlu
            // $table->unsignedBigInteger('user_id')->unique()->nullable();
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};