<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\RiwayatScan;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = RiwayatScan::with('barang')
            ->where('user_id', auth()->id())
            ->latest('waktu_scan');

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_scan', $request->tanggal);
        }

        $riwayats = $query->paginate(20);

        return view('staf.riwayat', compact('riwayats'));
    }
}