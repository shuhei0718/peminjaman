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
    Schema::create('transaksis', function (Blueprint $table) {
        $table->id();

        // relasi ke user
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        // nama barang (sementara simple dulu)
        $table->string('nama_barang');

        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali')->nullable();

        // status peminjaman
        $table->enum('status', ['dipinjam', 'dikembalikan'])->default('dipinjam');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
