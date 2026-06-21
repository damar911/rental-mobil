<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mobil', function (Blueprint $table) {
            $table->id('id_mobil');
        
            $table->unsignedBigInteger('id_cabang');
            $table->foreign('id_cabang')
                  ->references('id_cabang')
                  ->on('cabang')
                  ->onDelete('cascade');
        
            $table->string('no_plat',20);
            $table->string('merek',50);
            $table->string('model',50);
            $table->integer('tahun');
            $table->string('warna',30);
            $table->decimal('harga_sewa_per_hari',12,2);
            $table->enum('status',['Tersedia','Disewa'])->default('Tersedia');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
        
     
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};
