@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-gray-600">Selamat datang di sistem inventory sekolah</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Total Barang</p>
                <h3 class="text-3xl font-bold text-blue-600">{{ $totalBarang }}</h3>
            </div>
            <div class="text-blue-600 text-5xl"><i class="fas fa-boxes"></i></div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Total Staf</p>
                <h3 class="text-3xl font-bold text-green-600">{{ $totalStaf }}</h3>
            </div>
            <div class="text-green-600 text-5xl"><i class="fas fa-users"></i></div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Scan Hari Ini</p>
                <h3 class="text-3xl font-bold text-purple-600">{{ $totalScanHariIni }}</h3>
            </div>
            <div class="text-purple-600 text-5xl"><i class="fas fa-chart-bar"></i></div>
        </div>
    </div>
</div>

<!-- Recent Scans -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h3 class="text-xl font-bold text-gray-800">Scan Terbaru</h3>
    </div>
    <div class="p-6">
        @if($recentScans->count() > 0)
            <table class="w-full">
                <thead>
                    <tr class="text-left border-b">
                        <th class="pb-3">Staf</th>
                        <th class="pb-3">Barang</th>
                        <th class="pb-3">Kode Barang</th>
                        <th class="pb-3">Waktu Scan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentScans as $scan)
                    <tr class="border-b">
                        <td class="py-3">{{ $scan->user->name }}</td>
                        <td class="py-3">{{ $scan->barang->nama_barang }}</td>
                        <td class="py-3">{{ $scan->barang->kode_barang }}</td>
                        <td class="py-3">{{ $scan->waktu_scan->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-600 text-center py-4">Belum ada scan hari ini</p>
        @endif
    </div>
</div>
@endsection