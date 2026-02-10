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
        DB::statement("ALTER TABLE assets MODIFY COLUMN status_pemeliharaan ENUM('baik', 'rusak', 'maintenance', 'rusak ringan', 'rusak berat', 'hilang') DEFAULT 'baik'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE assets MODIFY COLUMN status_pemeliharaan ENUM('baik', 'rusak', 'maintenance') DEFAULT 'baik'");
    }
};
