<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the column directly using raw SQL for enum modification in MySQL
        DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('Menunggu', 'Dipinjam', 'Dikembalikan', 'Ditolak', 'Menunggu Pengembalian') DEFAULT 'Menunggu'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('Menunggu', 'Dipinjam', 'Dikembalikan', 'Ditolak') DEFAULT 'Menunggu'");
    }
};
