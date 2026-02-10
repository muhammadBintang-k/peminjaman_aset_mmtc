<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Peminjaman;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_assets' => Asset::count(),
            'available_assets' => Asset::where('status_peminjaman', 'tersedia')->count(),
            'borrowed_assets' => Asset::where('status_peminjaman', 'dipinjam')->count(),
            'maintenance_assets' => Asset::where('status_pemeliharaan', '!=', 'baik')->count(),
            
            'total_users' => User::where('role', 'USER')->count(),
            
            'pending_loans' => Peminjaman::where('status', 'Menunggu')->count(),
            'active_loans' => Peminjaman::where('status', 'Dipinjam')->count(),
            'completed_loans' => Peminjaman::where('status', 'Dikembalikan')->count(),
        ];

        $recent_activities = Peminjaman::with(['user', 'asset'])
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();

        return view('admin.dashboard', compact('stats', 'recent_activities'));
    }
}
