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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman')->unique(); // PMJ-XXXX
            
            $table->unsignedBigInteger('aset_id');
            $table->foreign('aset_id')->references('id')->on('assets')->onDelete('cascade');
            
            $table->unsignedBigInteger('user_id'); // Assuming user ID is BigInt
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->date('tanggal_pinjam');
            $table->time('jam_pinjam');
            
            $table->date('tanggal_kembali')->nullable();
            $table->time('jam_kembali')->nullable();
            
            $table->enum('status', ['Menunggu', 'Dipinjam', 'Dikembalikan', 'Ditolak'])->default('Menunggu'); // Added Ditolak for logic
            $table->text('keterangan')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
