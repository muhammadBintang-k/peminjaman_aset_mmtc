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
        Schema::create('inventory_assets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aset');
            $table->integer('jumlah');
            $table->string('satuan');
            $table->string('keterangan')->nullable();
            // Assuming category link is useful even for inventory, but optional
            $table->unsignedBigInteger('kategori_id')->nullable(); 
            // $table->foreign('kategori_id')->references('id')->on('categories')->nullOnDelete();
            // Not explicitly adding FK constraint to avoid strict dependency if procurement logic differs, 
            // but for good measure I'll skip FK and just keep column or minimal.
            // User screenshot 'Inventori Aset' shows 'Kategori' column.
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_assets');
    }
};
