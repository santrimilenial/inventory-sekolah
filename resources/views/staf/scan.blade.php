@extends('layouts.staf')

@section('title', 'Scan Barcode')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Scan Barcode Barang</h2>
    <p class="text-gray-600">Arahkan kamera ke barcode untuk memindai</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Scanner -->
    <div class="bg-white rounded-lg shadow p-6">
        <div id="reader" class="w-full"></div>
        
        <div class="mt-4">
            <select id="cameraSelect" class="w-full px-3 py-2 border rounded-md">
                <option value="">Pilih Kamera...</option>
            </select>
        </div>

        <div id="scanStatus" class="mt-4 hidden">
            <div class="p-4 rounded-md" id="statusBox">
                <p id="statusMessage" class="font-semibold"></p>
            </div>
        </div>
    </div>

    <!-- Hasil Scan -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4">Hasil Scan</h3>
        <div id="scanResult" class="text-gray-500 text-center py-8">
            Belum ada hasil scan
        </div>
        
        <div id="barangDetail" class="hidden">
            <div class="border-t pt-4 space-y-3">
                <div>
                    <label class="text-sm text-gray-600">Nama Barang:</label>
                    <p class="font-semibold" id="namaBarang"></p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Kode Barang:</label>
                    <p class="font-semibold" id="kodeBarang"></p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Jumlah:</label>
                    <p class="font-semibold" id="jumlahBarang"></p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Lokasi:</label>
                    <p class="font-semibold" id="lokasiBarang"></p>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Waktu Scan:</label>
                    <p class="font-semibold" id="waktuScan"></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let html5QrcodeScanner;
let isProcessing = false;

function onScanSuccess(decodedText, decodedResult) {
    if (isProcessing) return;
    
    isProcessing = true;
    console.log(`Scan result: ${decodedText}`, decodedResult);
    
    // Kirim ke server
    fetch('{{ route("staf.scan.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            kode_barang: decodedText
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showStatus('success', data.message);
            displayBarangDetail(data.data);
        } else {
            showStatus('error', data.message);
        }
        
        setTimeout(() => {
            isProcessing = false;
        }, 2000);
    })
    .catch(error => {
        showStatus('error', 'Terjadi kesalahan: ' + error.message);
        setTimeout(() => {
            isProcessing = false;
        }, 2000);
    });
}

function showStatus(type, message) {
    const statusDiv = document.getElementById('scanStatus');
    const statusBox = document.getElementById('statusBox');
    const statusMessage = document.getElementById('statusMessage');
    
    statusDiv.classList.remove('hidden');
    statusMessage.textContent = message;
    
    if (type === 'success') {
        statusBox.className = 'p-4 rounded-md bg-green-100 border border-green-400 text-green-700';
    } else {
        statusBox.className = 'p-4 rounded-md bg-red-100 border border-red-400 text-red-700';
    }
    
    setTimeout(() => {
        statusDiv.classList.add('hidden');
    }, 3000);
}

function displayBarangDetail(data) {
    document.getElementById('scanResult').classList.add('hidden');
    document.getElementById('barangDetail').classList.remove('hidden');
    
    document.getElementById('namaBarang').textContent = data.barang.nama_barang;
    document.getElementById('kodeBarang').textContent = data.barang.kode_barang;
    document.getElementById('jumlahBarang').textContent = data.barang.jumlah;
    document.getElementById('lokasiBarang').textContent = data.barang.lokasi;
    document.getElementById('waktuScan').textContent = data.waktu_scan;
}

// Inisialisasi scanner
document.addEventListener('DOMContentLoaded', function() {
    html5QrcodeScanner = new Html5Qrcode("reader");
    
    // Dapatkan daftar kamera
    Html5Qrcode.getCameras().then(cameras => {
        if (cameras && cameras.length) {
            const select = document.getElementById('cameraSelect');
            cameras.forEach((camera, index) => {
                const option = document.createElement('option');
                option.value = camera.id;
                option.text = camera.label || `Camera ${index + 1}`;
                select.appendChild(option);
            });
            
            // Auto start dengan kamera pertama
            if (cameras.length > 0) {
                select.value = cameras[0].id;
                startScanning(cameras[0].id);
            }
        }
    }).catch(err => {
        console.error('Error getting cameras:', err);
        alert('Tidak dapat mengakses kamera. Pastikan izin kamera telah diberikan.');
    });
    
    // Event listener untuk perubahan kamera
    document.getElementById('cameraSelect').addEventListener('change', function(e) {
        if (e.target.value) {
            html5QrcodeScanner.stop().then(() => {
                startScanning(e.target.value);
            }).catch(err => {
                startScanning(e.target.value);
            });
        }
    });
});

function startScanning(cameraId) {
    html5QrcodeScanner.start(
        cameraId,
        {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        },
        onScanSuccess
    ).catch(err => {
        console.error('Error starting scanner:', err);
    });
}
</script>
@endpush