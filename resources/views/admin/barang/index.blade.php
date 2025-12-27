@extends('layouts.admin')

@section('title', 'Data Barang')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Data Barang</h2>
        <p class="text-gray-600">Kelola data barang inventory</p>
    </div>
    <div class="space-x-2">
        <form method="POST" action="{{ route('admin.barang.generateAll') }}" class="inline">
            @csrf
            <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded" onclick="return confirm('Generate barcode untuk semua barang?')">
                <i class="fas fa-sync-alt mr-1"></i> Generate Semua Barcode
            </button>
        </form>
        <a href="{{ route('admin.barang.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded inline-block">
            <i class="fas fa-plus mr-1"></i> Tambah Barang
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Barang</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode Barang</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Barcode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($barangs as $barang)
            <tr>
                <td class="px-6 py-4">{{ $barang->nama_barang }}</td>
                <td class="px-6 py-4">{{ $barang->kode_barang }}</td>
                <td class="px-6 py-4">{{ $barang->jumlah }}</td>
                <td class="px-6 py-4">{{ $barang->lokasi }}</td>
                <td class="px-6 py-4">
                    @if($barang->barcode_path)
                        <a href="{{ route('admin.barang.download', $barang) }}" class="text-blue-500 hover:underline">Download</a>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-2">
                        @if(!$barang->barcode_path)
                        <form method="POST" action="{{ route('admin.barang.generate', $barang) }}">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-800" title="Generate Barcode"><i class="fas fa-sync-alt"></i></button>
                        </form>
                        @endif
                        <a href="{{ route('admin.barang.edit', $barang) }}" class="text-blue-600 hover:text-blue-800" title="Edit"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.barang.destroy', $barang) }}" onsubmit="return confirm('Yakin hapus barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data barang</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $barangs->links() }}
</div>
@endsection