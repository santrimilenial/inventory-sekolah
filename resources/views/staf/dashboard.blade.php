@extends('layouts.staf')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Dashboard Staf</h2>
    <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Scan Hari Ini</p>
                <h3 class="text-3xl font-bold text-green-600">{{ $totalScanHariIni }}</h3>
            </div>
            <div class="text-green-600 text-5xl"><i class="fas fa-chart-bar"></i></div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Quick Action</p>
                <a href="{{ route('staf.scan.index') }}" class="inline-block mt-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                    <i class="fas fa-qrcode mr-1"></i> Mulai Scan
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Scans -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h3 class="text-xl font-bold text-gray-800">Scan Terbaru Saya</h3>
    </div>
    <div class="p-6">
        @if($recentScans->count() > 0)
            <table class="w-full">
                <thead>
                    <tr class="text-left border-b">
                        <th class="pb-3">Barang</th>
                        <th class="pb-3">Kode Barang</th>
                        <th class="pb-3">Lokasi</th>
                        <th class="pb-3">Waktu Scan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentScans as $scan)
                    <tr class="border-b">
                        <td class="py-3">{{ $scan->barang->nama_barang }}</td>
                        <td class="py-3">{{ $scan->barang->kode_barang }}</td>
                        <td class="py-3">{{ $scan->barang->lokasi }}</td>
                        <td class="py-3">{{ $scan->waktu_scan->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="mt-4">
                <a href="{{ route('staf.riwayat.index') }}" class="text-green-600 hover:underline">
                    Lihat Semua Riwayat →
                </a>
            </div>
        @else
            <p class="text-gray-600 text-center py-4">Belum ada riwayat scan</p>
        @endif
    </div>
</div>
@endsection