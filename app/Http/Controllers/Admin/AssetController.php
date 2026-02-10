<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\InventoryAsset;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;

class AssetController extends Controller
{
    public function index()
    {
        $inventory = InventoryAsset::where('jumlah', '>', 0)->get();
        $assets = Asset::with(['category', 'location'])->get();
        // Passing data for dropdowns in manual add modal if needed
        $categories = Category::all();
        $locations = Location::all();
        
        return view('admin.assets.index', compact('inventory', 'assets', 'categories', 'locations'));
    }

    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('admin.assets.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_aset' => 'required',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'keterangan' => 'nullable',
            'jadwal_pemeliharaan' => 'nullable|integer',
        ]);

        $lastAsset = Asset::orderBy('id', 'desc')->first();
        $nextId = $lastAsset ? $lastAsset->id + 1 : 1;
        $code = 'AST' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        
        while(Asset::where('kode_aset', $code)->exists()) {
            $nextId++;
            $code = 'AST' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        }

        Asset::create([
            'kode_aset' => $code,
            'nama_aset' => $validated['nama_aset'],
            'kategori_id' => $validated['kategori_id'],
            'lokasi_id' => $validated['lokasi_id'],
            'keterangan' => $validated['keterangan'],
            'status_peminjaman' => 'tersedia',
            'status_pemeliharaan' => 'baik',
            'tanggal_pengadaan' => now(),
            'jadwal_pemeliharaan' => $validated['jadwal_pemeliharaan'] ?? null,
            'pemeliharaan_terakhir' => now(),
        ]);

        return redirect()->route('admin.assets.index')->with('success', 'Aset berhasil ditambahkan');
    }

    public function split($inventoryId)
    {
        $inventory = InventoryAsset::findOrFail($inventoryId);
        $locations = Location::all();
        return view('admin.assets.split', compact('inventory', 'locations'));
    }

    public function storeSplit(Request $request, $inventoryId)
    {
        $inventory = InventoryAsset::findOrFail($inventoryId);
        
        $request->validate([
            'items.*.lokasi_id' => 'required',
            'items.*.keterangan' => 'nullable',
            'items.*.jadwal_pemeliharaan' => 'nullable|integer',
        ]);

        $items = $request->input('items', []);
        
        if (count($items) > $inventory->jumlah) {
            return back()->withErrors(['msg' => 'Jumlah item melebihi stok inventori']);
        }

        DB::transaction(function () use ($items, $inventory) {
            foreach ($items as $item) {
                // Determine next ID safely
                // We might need to lock the table or just be optimistic. 
                // For simplicity in this context, we stay optimistic but we need to fetch fresh ID each time or increment locally if we knew the start.
                // Since we rely on DB existence check, we do it inside.
                
                $lastAsset = Asset::orderBy('id', 'desc')->first(); // This might be same if transaction not committed? No, inside transaction it should see previous inserts if same connection.
                $nextId = $lastAsset ? $lastAsset->id + 1 : 1;
                $code = 'AST' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
                
                while(Asset::where('kode_aset', $code)->exists()) {
                    $nextId++;
                    $code = 'AST' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
                }
                
                Asset::create([
                    'kode_aset' => $code,
                    'nama_aset' => $inventory->nama_aset,
                    'kategori_id' => $inventory->kategori_id ?? 1,
                    'lokasi_id' => $item['lokasi_id'],
                    'keterangan' => $item['keterangan'] ?? $inventory->keterangan,
                    'status_peminjaman' => 'tersedia',
                    'status_pemeliharaan' => 'baik',
                    'tanggal_pengadaan' => now(),
                    'jadwal_pemeliharaan' => $item['jadwal_pemeliharaan'] ?? null,
                    'pemeliharaan_terakhir' => now(),
                ]);
                
                $inventory->decrement('jumlah');
            }
        });
        
        return redirect()->route('admin.assets.index')->with('success', count($items) . ' Aset berhasil dipisahkan dari inventori');
    }

    public function edit($id)
    {
        $asset = Asset::findOrFail($id);
        $categories = Category::all();
        $locations = Location::all();
        return view('admin.assets.edit', compact('asset', 'categories', 'locations'));
    }

    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);
        
        $validated = $request->validate([
            'nama_aset' => 'required',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'status_pemeliharaan' => 'required|in:baik,rusak,maintenance',
            'status_peminjaman' => 'required|in:tersedia,dipinjam,tidak aktif',
            'keterangan' => 'nullable',
            'jadwal_pemeliharaan' => 'nullable|integer',
            'pemeliharaan_terakhir' => 'nullable|date',
        ]);

        $asset->update($validated);

        return redirect()->route('admin.assets.index')->with('success', 'Aset berhasil diperbarui');
    }

    public function destroy($id)
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();
        return redirect()->route('admin.assets.index')->with('success', 'Aset berhasil dihapus');
    }

    public function downloadQrCode($id)
    {
        $asset = Asset::findOrFail($id);
        
        $qrcode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                    ->size(500)
                    ->margin(2)
                    ->errorCorrection('H')
                    ->generate($asset->kode_aset);

        return response($qrcode)->header('Content-type','image/svg+xml')->header('Content-Disposition', 'attachment; filename="qr_code_'.$asset->kode_aset.'.svg"');
    }
}
