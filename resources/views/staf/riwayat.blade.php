@extends('layouts.staf')

@section('title', 'Riwayat Scan')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Riwayat Scan Saya</h2>
    <p class="text-gray-600">Semua riwayat scan barang yang saya lakukan</p>
</div>

<!-- Filter -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" action="{{ route('staf.riwayat.index') }}" class="flex gap-4 items-end">
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" 
                   class="w-full px-3 py-2 border rounded-md">
        </div>
        <div class="flex space-x-2">
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded">
                <i class="fas fa-search mr-1"></i> Filter
            </button>
            <a href="{{ route('staf.riwayat.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Tabel Riwayat -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barang</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Barang</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Scan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($riwayats as $index => $riwayat)
            <tr>
                <td class="px-6 py-4">{{ $riwayats->firstItem() + $index }}</td>
                <td class="px-6 py-4">{{ $riwayat->barang->nama_barang }}</td>
                <td class="px-6 py-4">{{ $riwayat->barang->kode_barang }}</td>
                <td class="px-6 py-4">{{ $riwayat->barang->lokasi }}</td>
                <td class="px-6 py-4">{{ $riwayat->waktu_scan->format('d/m/Y H:i:s') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada riwayat scan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $riwayats->links() }}
</div>
@endsection