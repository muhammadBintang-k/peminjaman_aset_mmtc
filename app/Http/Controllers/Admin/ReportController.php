<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use PDF; // Alias for Barryvdh\DomPDF\Facade\Pdf

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');

        $query = Peminjaman::with(['user', 'asset'])->orderBy('created_at', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $loans = $query->get();

        return view('admin.reports.index', compact('loans', 'startDate', 'endDate', 'status'));
    }

    public function export(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');

        $query = Peminjaman::with(['user', 'asset'])->orderBy('created_at', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('tanggal_pinjam', [$startDate, $endDate]);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $loans = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.pdf', compact('loans', 'startDate', 'endDate', 'status'));
        // Using A4 Landscape for better table fit
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan_peminjaman_' . date('Y-m-d_H-i') . '.pdf');
    }
}
