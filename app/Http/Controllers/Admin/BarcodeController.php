<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Illuminate\Support\Facades\Storage;

class BarcodeController extends Controller
{
    public function generate(Barang $barang)
    {
        try {
            $generator = new BarcodeGeneratorPNG();
            
            // Generate barcode sebagai PNG
            $barcode = $generator->getBarcode($barang->kode_barang, $generator::TYPE_CODE_128);
            
            // Simpan ke storage/app/public/barcodes
            $filename = 'barcodes/' . $barang->kode_barang . '.png';
            Storage::disk('public')->put($filename, $barcode);
            
            // Update path di database
            $barang->update(['barcode_path' => $filename]);
            
            return redirect()->route('admin.barang.index')
                ->with('success', 'Barcode berhasil di-generate');
        } catch (\Exception $e) {
            return redirect()->route('admin.barang.index')
                ->with('error', 'Gagal generate barcode: ' . $e->getMessage());
        }
    }

    public function download(Barang $barang)
    {
        if (!$barang->barcode_path || !Storage::disk('public')->exists($barang->barcode_path)) {
            return redirect()->back()->with('error', 'Barcode belum di-generate');
        }

        return Storage::disk('public')->download($barang->barcode_path, $barang->kode_barang . '.png');
    }

    public function generateAll()
    {
        $generator = new BarcodeGeneratorPNG();
        $barangs = Barang::all();
        $success = 0;
        $failed = 0;

        foreach ($barangs as $barang) {
            try {
                $barcode = $generator->getBarcode($barang->kode_barang, $generator::TYPE_CODE_128);
                $filename = 'barcodes/' . $barang->kode_barang . '.png';
                Storage::disk('public')->put($filename, $barcode);
                $barang->update(['barcode_path' => $filename]);
                $success++;
            } catch (\Exception $e) {
                $failed++;
            }
        }

        return redirect()->route('admin.barang.index')
            ->with('success', "Berhasil generate {$success} barcode. Gagal: {$failed}");
    }
}