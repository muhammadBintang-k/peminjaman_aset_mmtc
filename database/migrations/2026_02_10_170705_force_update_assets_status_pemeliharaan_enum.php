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
        // Force the change with a different SQL syntax just in case, or same but verified.
        // It's possible the enum column needs to be dropped and re-added if data allows, but that loses data.
        // Let's stick to modify but ensure it's correct.
        DB::statement("ALTER TABLE assets MODIFY COLUMN status_pemeliharaan ENUM('baik', 'rusak', 'maintenance', 'rusak ringan', 'rusak berat', 'hilang') DEFAULT 'baik'");
        
        // Also update status_peminjaman to include 'tidak aktif' if not already
        DB::statement("ALTER TABLE assets MODIFY COLUMN status_peminjaman ENUM('tersedia', 'dipinjam', 'tidak aktif') DEFAULT 'tersedia'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to old enum
        DB::statement("ALTER TABLE assets MODIFY COLUMN status_pemeliharaan ENUM('baik', 'rusak', 'maintenance') DEFAULT 'baik'");
    }
};
