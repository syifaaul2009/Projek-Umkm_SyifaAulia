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
 Schema::create('tb_transaksi', function (Blueprint $table) {
    $table->id('id_transaksi');
    $table->foreignId('id_pelanggan')->constrained('tb_users');
    $table->date('tanggal');
    $table->integer('total_harga');
    $table->enum('status', ['pending','dibayar','dikirim','selesai']);
    $table->string('metode_pembayaran');
    $table->text('alamat');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_transaksi');
    }
};