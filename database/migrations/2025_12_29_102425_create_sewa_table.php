<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sewa', function (Blueprint $table) {
            $table->id('id_sewa');
        
            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_mobil');
            $table->unsignedBigInteger('id_karyawan')->nullable();
        
            $table->date('tanggal_sewa');
            $table->date('tanggal_rencana_kembali');
            $table->date('tanggal_aktual_kembali')->nullable();
        
            $table->integer('lama_sewa');
            $table->integer('total_tagihan');
            $table->integer('denda')->default(0);
        
            $table->enum('status', ['Pending','Aktif', 'Selesai', 'Dibatalkan'])
                ->default('Aktif');
        
            $table->timestamps();
        
            $table->foreign('id_pelanggan')
                ->references('id_pelanggan')->on('pelanggan')
                ->cascadeOnDelete('restrict');
        
            $table->foreign('id_mobil')
                ->references('id_mobil')->on('mobil')
                ->cascadeOnDelete();
        
            $table->foreign('id_karyawan')
                ->references('id_karyawan')->on('karyawan')
                ->nullOnDelete();
        });
    }        

    public function down(): void
    {
        Schema::dropIfExists('sewa');
    }
};
