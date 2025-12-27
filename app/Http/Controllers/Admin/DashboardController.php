<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\User;
use App\Models\RiwayatScan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalStaf = User::where('role', 'staf')->count();
        $totalScanHariIni = RiwayatScan::whereDate('waktu_scan', today())->count();
        $recentScans = RiwayatScan::with(['user', 'barang'])
            ->latest('waktu_scan')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalStaf',
            'totalScanHariIni',
            'recentScans'
        ));
    }
}