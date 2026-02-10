<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class InventoryAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure categories exist
        $cameraCat = Category::firstOrCreate(['nama_kategori' => 'Kamera']);
        $lightingCat = Category::firstOrCreate(['nama_kategori' => 'Lighting']);
        $audioCat = Category::firstOrCreate(['nama_kategori' => 'Audio']);
        $furnitureCat = Category::firstOrCreate(['nama_kategori' => 'Perabotan']);

        DB::table('inventory_assets')->insert([
            [
                'nama_aset' => 'Kamera Sony Alpha A7 III',
                'jumlah' => 5,
                'satuan' => 'Unit',
                'keterangan' => 'Kamera Mirrorless Full Frame untuk produksi mahasiswa.',
                'kategori_id' => $cameraCat->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_aset' => 'Lampu Studio Godox',
                'jumlah' => 10,
                'satuan' => 'Set',
                'keterangan' => 'Lampu studio professional dengan softbox.',
                'kategori_id' => $lightingCat->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_aset' => 'Microphone Rode NT1',
                'jumlah' => 8,
                'satuan' => 'Pcs',
                'keterangan' => 'Condenser microphone untuk recording studio.',
                'kategori_id' => $audioCat->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_aset' => 'Tripod Manfrotto',
                'jumlah' => 12,
                'satuan' => 'Unit',
                'keterangan' => 'Tripod video heavy duty.',
                'kategori_id' => $cameraCat->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_aset' => 'Meja Rapat',
                'jumlah' => 3,
                'satuan' => 'Unit',
                'keterangan' => 'Meja rapat besar untuk ruang sidang.',
                'kategori_id' => $furnitureCat->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
