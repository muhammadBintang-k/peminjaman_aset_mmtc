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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset')->unique(); // AST001
            $table->string('nama_aset');
            
            $table->unsignedBigInteger('kategori_id');
            $table->foreign('kategori_id')->references('id')->on('categories')->onDelete('cascade');
            
            $table->string('keterangan')->nullable();
            
            $table->unsignedBigInteger('lokasi_id');
            $table->foreign('lokasi_id')->references('id')->on('locations')->onDelete('cascade');
            
            $table->enum('status_pemeliharaan', ['baik', 'rusak', 'maintenance'])->default('baik');
            $table->enum('status_peminjaman', ['tersedia', 'dipinjam', 'tidak aktif'])->default('tersedia');
            
            $table->string('qr_code')->nullable();
            $table->date('tanggal_pengadaan')->nullable();
            $table->integer('jadwal_pemeliharaan')->nullable(); // in days
            $table->date('pemeliharaan_terakhir')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
