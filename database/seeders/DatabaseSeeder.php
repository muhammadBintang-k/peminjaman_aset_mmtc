<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Location;
use App\Models\InventoryAsset;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin MMTC',
            'email' => 'admin@mmtc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'ADMIN',
        ]);
        
        User::create([
            'name' => 'Peminjam MMTC',
            'email' => 'peminjam@mmtc.ac.id',
            'password' => Hash::make('password'),
            'role' => 'USER',
        ]);

        // Categories
        $cat1 = Category::create(['nama_kategori' => 'Elektronik', 'keterangan' => 'Peralatan elektronik kampus']);
        $cat2 = Category::create(['nama_kategori' => 'Kendaraan', 'keterangan' => 'Aset kendaraan dinas']);
        $cat3 = Category::create(['nama_kategori' => 'Perabotan', 'keterangan' => 'Meja, Kursi, dll']);

        // Locations
        Location::create(['nama_lokasi' => 'Gedung A', 'keterangan' => 'Rektorat']);
        Location::create(['nama_lokasi' => 'Lab Komputer', 'keterangan' => 'Lantai 2']);
        Location::create(['nama_lokasi' => 'Garasi', 'keterangan' => 'Area parkir kendaraan dinas']);

        // Inventory
        InventoryAsset::create([
            'nama_aset' => 'Laptop Dell Inspiron',
            'jumlah' => 5,
            'satuan' => 'unit',
            'keterangan' => 'Digunakan untuk ruang lab komputer',
            'kategori_id' => $cat1->id,
        ]);
        
        InventoryAsset::create([
            'nama_aset' => 'Mobil Operasional Toyota Avanza',
            'jumlah' => 3,
            'satuan' => 'unit',
            'keterangan' => 'Mobil dinas fakultas teknik',
            'kategori_id' => $cat2->id,
        ]);
        
        InventoryAsset::create([
            'nama_aset' => 'Kursi Kantor Hidrolik',
            'jumlah' => 10,
            'satuan' => 'pcs',
            'keterangan' => 'Digunakan di ruang dosen',
            'kategori_id' => $cat3->id,
        ]);
    }
}
