<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;

class LendingController extends Controller
{
    public function index()
    {
        $loans = Peminjaman::with(['user', 'asset'])->orderBy('created_at', 'desc')->get();
        return view('admin.lending.index', compact('loans'));
    }

    public function validateData(Request $request, $id)
    {
        $loan = Peminjaman::with('asset')->findOrFail($id);
        $status = $request->input('status'); // 'Dipinjam', 'Ditolak', 'Dikembalikan'
        
        if (in_array($status, ['Dipinjam', 'Ditolak', 'Dikembalikan'])) {
            $loan->status = $status;
            
            // Should also update Asset status?
            if ($status == 'Dipinjam') {
                if ($loan->asset->status_peminjaman !== 'tersedia') {
                    return redirect()->back()->withErrors(['msg' => 'Aset ini sedang tidak tersedia (Status: ' . $loan->asset->status_peminjaman . '). Tidak dapat menyetujui peminjaman.']);
                }
                $loan->asset->update(['status_peminjaman' => 'dipinjam']);
            } elseif ($status == 'Dikembalikan') {
                $loan->jam_kembali = now()->format('H:i:s');
                $loan->tanggal_kembali = now()->toDateString();
                
                // Handle Asset Condition Update
                if($request->has('status_pemeliharaan')) {
                    $pemeliharaan = $request->input('status_pemeliharaan');
                    $peminjamanStatus = 'tersedia';

                    if (in_array($pemeliharaan, ['rusak ringan', 'rusak berat', 'hilang'])) {
                        $peminjamanStatus = 'tidak aktif';
                    }

                    $loan->asset->update([
                        'status_peminjaman' => $peminjamanStatus,
                        'status_pemeliharaan' => $pemeliharaan
                    ]);
                } else {
                    $loan->asset->update(['status_peminjaman' => 'tersedia']);
                }
            } elseif ($status == 'Ditolak') {
                 // If rejecting, ensure asset is free? Usually only relevant if it was reserved?
                 // But current logic assumes 'Menunggu' -> 'Dipinjam' doesn't lock the asset yet, so no strict unlock needed unless we reserved it.
            }
            
            $loan->save();
        }
        
        return redirect()->back()->with('success', 'Status peminjaman diperbarui');
    }
}
