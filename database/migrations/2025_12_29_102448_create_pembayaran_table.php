<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->unsignedBigInteger('id_sewa');

            $table->date('tanggal_bayar');
            $table->integer('jumlah_bayar');

            $table->string('metode_pembayaran', 50); 
            // cash / transfer / e-wallet

            $table->enum('jenis_pembayaran', ['dp', 'lunas', 'denda']);

            $table->enum('status_pembayaran', ['pending', 'dp', 'lunas'])
                  ->default('pending');

            $table->timestamps();

            // FK
            $table->foreign('id_sewa')
                  ->references('id_sewa')
                  ->on('sewa')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
