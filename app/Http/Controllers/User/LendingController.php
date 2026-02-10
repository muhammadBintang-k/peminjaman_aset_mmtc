<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Peminjaman;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LendingController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::query();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_aset', 'like', '%' . $search . '%')
                  ->orWhere('kode_aset', 'like', '%' . $search . '%');
            });
        }

        // Filter by Category
        if ($request->has('category') && $request->category != '') {
            $query->where('kategori_id', $request->category);
        }

        // Only show assets that are generally available (not broken or permanently inactive)
        $query->where('status_peminjaman', '!=', 'tidak aktif')
              ->where('status_pemeliharaan', '!=', 'rusak');

        // New Grouping Strategy:
        // We want to group by 'nama_aset' and 'kategori_id'.
        // We will select these columns plus a count.
        // For the 'assets' variable in view, we'll need a paginator of these groups.
        
        $assetGroups = Asset::select('nama_aset', 'kategori_id', DB::raw('count(*) as total'))
            ->where('status_peminjaman', '!=', 'tidak aktif')
            ->where('status_pemeliharaan', '!=', 'rusak');

        if ($request->has('search') && $request->search != '') {
            $assetGroups->where('nama_aset', 'like', '%' . $request->search . '%');
        }
        if ($request->has('category') && $request->category != '') {
            $assetGroups->where('kategori_id', $request->category);
        }

        $assets = $assetGroups->groupBy('nama_aset', 'kategori_id')
                              ->with('category')
                              ->paginate(12);

        // Transform the collection to add extra data needed for the card
        $assets->getCollection()->transform(function ($group) {
            // Find one representative for image/details
            $rep = Asset::where('nama_aset', $group->nama_aset)->first();
            
            // Calculate available count
            // Available = Total - (Borrowed OR Broken)
            $unavailableCount = Asset::where('nama_aset', $group->nama_aset)
                ->where(function($q) {
                    $q->where('status_peminjaman', 'dipinjam')
                      ->orWhere('status_pemeliharaan', '!=', 'baik');
                })->count();
            
            $group->available_count = $group->total - $unavailableCount;
            $group->lokasi_id = $rep->lokasi_id;
            $group->location = $rep->location; // Relationship
            
            // We use the representative's ID for the 'code' or just use name for looking up details
            $group->representative_id = $rep->id;

            return $group;
        });

        $categories = Category::all();

        return view('user.lending.index', compact('assets', 'categories'));
    }

    public function getGroupDetails(Request $request)
    {
        $request->validate(['nama_aset' => 'required|string']);
        
        // Fetch all specific units for this group name
        $assets = Asset::where('nama_aset', $request->nama_aset)
            ->where('status_peminjaman', '!=', 'tidak aktif')
            ->where('status_pemeliharaan', '!=', 'rusak')
            ->with(['location'])
            ->get();
            
        // Attach schedule for each asset
        $assets->transform(function($asset) {
             $asset->bookings = Peminjaman::where('aset_id', $asset->id)
                ->whereIn('status', ['Dipinjam', 'Menunggu'])
                ->where('tanggal_kembali', '>=', Carbon::today())
                ->get(['tanggal_pinjam', 'jam_pinjam', 'tanggal_kembali', 'jam_kembali']);
             return $asset;
        });

        return response()->json([
            'status' => 'success',
            'assets' => $assets
        ]);
    }

    public function checkAsset(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string'
        ]);

        $asset = Asset::where('qr_code', $request->qr_code)
                      ->orWhere('kode_aset', $request->qr_code) // Allow manual entry of asset code too
                      ->with('category', 'location')
                      ->first();

        if (!$asset) {
            return response()->json(['status' => 'error', 'message' => 'Aset tidak ditemukan'], 404);
        }

        if ($asset->status_peminjaman == 'tidak aktif') {
             return response()->json(['status' => 'error', 'message' => 'Aset tidak aktif'], 400);
        }

        if ($asset->status_pemeliharaan == 'rusak') {
             return response()->json(['status' => 'error', 'message' => 'Aset sedang rusak dan tidak dapat dipinjam'], 400);
        }

        // Get future bookings or active loans
        $bookings = Peminjaman::where('aset_id', $asset->id)
            ->where(function($q) {
                $q->where('status', 'Dipinjam')
                  ->orWhere('status', 'Menunggu');
            })
            ->where('tanggal_kembali', '>=', Carbon::today())
            ->get(['tanggal_pinjam', 'jam_pinjam', 'tanggal_kembali', 'jam_kembali']);

        return response()->json([
            'status' => 'success',
            'asset' => $asset,
            'bookings' => $bookings
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'aset_id'         => 'required|exists:assets,id',
            'tanggal_pinjam'  => 'required|date|after_or_equal:today',
            'jam_pinjam'      => 'required',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'jam_kembali'     => 'required',
            'keterangan'      => 'nullable|string'
        ]);

        // Check availability strictly
        $start = Carbon::parse($request->tanggal_pinjam . ' ' . $request->jam_pinjam);
        $end = Carbon::parse($request->tanggal_kembali . ' ' . $request->jam_kembali);

        if ($end->lessThanOrEqualTo($start)) {
            return back()->with('error', 'Waktu kembali harus setelah waktu pinjam.')->withInput();
        }

        // Check for overlaps
        $overlap = Peminjaman::where('aset_id', $request->aset_id)
            ->whereIn('status', ['Dipinjam', 'Menunggu'])
            ->where(function ($query) use ($start, $end) {
                 // Existing Start < New End AND Existing End > New Start
                 $query->whereRaw("CONCAT(tanggal_pinjam, ' ', jam_pinjam) < ?", [$end])
                       ->whereRaw("CONCAT(tanggal_kembali, ' ', jam_kembali) > ?", [$start]);
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'Aset tidak tersedia pada jadwal yang dipilih.')->withInput();
        }

        // Generate Code
        $code = 'PMJ-' . strtoupper(uniqid());

        Peminjaman::create([
            'kode_peminjaman' => $code,
            'aset_id' => $request->aset_id,
            'user_id' => Auth::id(),
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'jam_pinjam' => $request->jam_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jam_kembali' => $request->jam_kembali,
            'status' => 'Menunggu',
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('user.lending.history')->with('success', 'Permintaan peminjaman berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function history(Request $request)
    {
        $tab = $request->get('tab', 'all');
        
        $query = Peminjaman::where('user_id', Auth::id())->with('asset');

        if ($tab == 'active') {
            $query->whereIn('status', ['Menunggu', 'Dipinjam']);
        } elseif ($tab == 'completed') {
            $query->whereIn('status', ['Dikembalikan', 'Ditolak']);
        }

        $loans = $query->orderBy('created_at', 'desc')->paginate(10);
                           
        return view('user.lending.history', compact('loans', 'tab'));
    }

    public function returnBook($id)
    {
        $loan = Peminjaman::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        if ($loan->status == 'Dipinjam') {
            $loan->status = 'Menunggu Pengembalian';
            $loan->save();
            
            return back()->with('success', 'Permintaan pengembalian aset berhasil dikirim. Menunggu validasi admin.');
        }

        return back()->with('error', 'Status peminjaman tidak valid untuk dikembalikan.');
    }
    public function returnByQr(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string'
        ]);

        $code = trim(strtoupper($request->qr_code));

        // Find Asset
        $asset = Asset::where('qr_code', $code)
                      ->orWhere('kode_aset', $code)
                      ->first();

        if (!$asset) {
            return response()->json(['status' => 'error', 'message' => 'Aset tidak ditemukan'], 404);
        }

        // Search for active loan for this user and this asset
        $loan = Peminjaman::where('user_id', Auth::id())
            ->where('aset_id', $asset->id)
            ->where('status', 'Dipinjam')
            ->first();

        if ($loan) {
            $loan->status = 'Menunggu Pengembalian';
            $loan->save();
            return response()->json([
                'status' => 'success', 
                'message' => 'Berhasil! Aset ' . $asset->nama_aset . ' (' . $asset->kode_aset . ') telah diajukan pengembaliannya.'
            ]);
        } else {
             // Check if it's already pending return
             $pending = Peminjaman::where('user_id', Auth::id())
                ->where('aset_id', $asset->id)
                ->where('status', 'Menunggu Pengembalian')
                ->first();

             if ($pending) {
                 return response()->json(['status' => 'error', 'message' => 'Aset ini sudah dalam proses pengembalian (menunggu validasi admin).'], 400);
             }

             return response()->json(['status' => 'error', 'message' => 'Anda tidak sedang meminjam aset ini.'], 400);
        }
    }
}
