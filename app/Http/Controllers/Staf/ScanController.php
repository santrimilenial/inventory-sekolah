<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\RiwayatScan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScanController extends Controller
{
    public function index()
    {
        return view('staf.scan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string',
        ]);

        // Cari barang berdasarkan kode
        $barang = Barang::where('kode_barang', $request->kode_barang)->first();

        if (!$barang) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan',
            ], 404);
        }

        // Simpan riwayat scan
        $riwayat = RiwayatScan::create([
            'user_id' => auth()->id(),
            'barang_id' => $barang->id,
            'waktu_scan' => Carbon::now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Scan berhasil',
            'data' => [
                'barang' => $barang,
                'waktu_scan' => $riwayat->waktu_scan->format('d/m/Y H:i:s'),
            ],
        ]);
    }
}