<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'barcode_path',
        'jumlah',
        'lokasi',
    ];

    public function riwayatScans()
    {
        return $this->hasMany(RiwayatScan::class);
    }
}