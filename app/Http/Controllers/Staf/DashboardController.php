<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\RiwayatScan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalScanHariIni = RiwayatScan::where('user_id', auth()->id())
            ->whereDate('waktu_scan', today())
            ->count();

        $recentScans = RiwayatScan::with('barang')
            ->where('user_id', auth()->id())
            ->latest('waktu_scan')
            ->take(5)
            ->get();

        return view('staf.dashboard', compact('totalScanHariIni', 'recentScans'));
    }
}