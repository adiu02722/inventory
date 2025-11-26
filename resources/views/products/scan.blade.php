@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">Scan QR Code untuk Stok</h1>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Camera Section -->
                <div class="space-y-4">
                    <div class="bg-gray-100 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Kamera</h3>
                        <div id="camera-container" class="relative">
                            <video id="video" class="w-full rounded-lg border" autoplay muted playsinline></video>
                            <canvas id="canvas" class="hidden"></canvas>
                            <div id="overlay" class="absolute inset-0 border-2 border-blue-500 rounded-lg pointer-events-none">
                                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-48 h-48 border-2 border-white rounded-lg"></div>
                            </div>
                        </div>
                        <div class="mt-4 flex space-x-2">
                            <button id="start-camera" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                Mulai Kamera
                            </button>
                            <button id="stop-camera" class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200" disabled>
                                Stop Kamera
                            </button>
                        </div>
                    </div>

                    <!-- Manual Input -->
                    <div class="bg-gray-100 rounded-lg p-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Input Manual</h3>
                        <form id="manual-scan-form">
                            @csrf
                            <div class="mb-4">
                                <label for="manual-barcode" class="block text-sm font-medium text-gray-700">Barcode</label>
                                <input type="text" id="manual-barcode" name="barcode" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan barcode...">
                            </div>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                                Scan Manual
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Product Info & Actions -->
                <div class="space-y-4">
                    <div id="product-info" class="bg-gray-100 rounded-lg p-4 hidden">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Produk</h3>
                        <div id="product-details" class="space-y-2">
                            <!-- Product details will be populated here -->
                        </div>
                    </div>

                    <div id="stock-actions" class="bg-gray-100 rounded-lg p-4 hidden">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Kelola Stok</h3>
                        <form id="stock-form">
                            @csrf
                            <input type="hidden" id="product-id" name="product_id">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                                <div class="flex space-x-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="type" value="in" class="text-blue-600 focus:ring-blue-500" checked>
                                        <span class="ml-2">Masuk</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="type" value="out" class="text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2">Keluar</span>
                                    </label>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="quantity" class="block text-sm font-medium text-gray-700">Jumlah</label>
                                <input type="number" id="quantity" name="quantity" min="1" value="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="mb-4">
                                <label for="note" class="block text-sm font-medium text-gray-700">Catatan</label>
                                <textarea id="note" name="note" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Opsional..."></textarea>
                            </div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 w-full">
                                Proses
                            </button>
                        </form>
                    </div>

                    <!-- Status Messages -->
                    <div id="status-message" class="hidden p-4 rounded-lg">
                        <!-- Success/Error messages will appear here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@zxing/library@0.19.3/umd/index.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const startBtn = document.getElementById('start-camera');
    const stopBtn = document.getElementById('stop-camera');
    const manualForm = document.getElementById('manual-scan-form');
    const stockForm = document.getElementById('stock-form');
    const productInfo = document.getElementById('product-info');
    const stockActions = document.getElementById('stock-actions');
    const statusMessage = document.getElementById('status-message');
    const productDetails = document.getElementById('product-details');

    let codeReader;
    let isScanning = false;

    // Initialize ZXing code reader
    codeReader = new ZXing.BrowserMultiFormatReader();

    // Start camera
    startBtn.addEventListener('click', async function() {
        try {
            const result = await codeReader.decodeOnceFromVideoDevice(undefined, 'video');
            if (result) {
                handleBarcodeScan(result.text);
            }
        } catch (err) {
            console.error(err);
            showMessage('Error accessing camera: ' + err.message, 'error');
        }
    });

    // Stop camera
    stopBtn.addEventListener('click', function() {
        if (codeReader) {
            codeReader.reset();
        }
        video.srcObject = null;
        startBtn.disabled = false;
        stopBtn.disabled = true;
        isScanning = false;
    });

    // Manual scan form
    manualForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const barcode = document.getElementById('manual-barcode').value.trim();
        if (barcode) {
            handleBarcodeScan(barcode);
        }
    });

    // Stock form
    stockForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(stockForm);
        const data = Object.fromEntries(formData);

        try {
            const response = await fetch('{{ route("products.process-scan") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                showMessage(result.message, 'success');
                // Update stock display
                document.getElementById('current-stock').textContent = result.new_stock;
                // Reset form
                stockForm.reset();
                document.querySelector('input[name="type"][value="in"]').checked = true;
                document.getElementById('quantity').value = 1;
            } else {
                showMessage(result.message, 'error');
            }
        } catch (error) {
            showMessage('Error processing request', 'error');
        }
    });

    async function handleBarcodeScan(barcode) {
        try {
            const response = await fetch('{{ route("products.scan-barcode") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ barcode: barcode })
            });

            const result = await response.json();

            if (result.success) {
                displayProductInfo(result.product);
                showMessage('Produk ditemukan!', 'success');
            } else {
                showMessage(result.message, 'error');
                hideProductInfo();
            }
        } catch (error) {
            showMessage('Error scanning barcode', 'error');
        }
    }

    function displayProductInfo(product) {
        productDetails.innerHTML = `
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama:</p>
                    <p class="font-medium">${product.name}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Kode:</p>
                    <p class="font-medium">${product.code}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Stok Saat Ini:</p>
                    <p class="font-medium" id="current-stock">${product.stock}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Harga:</p>
                    <p class="font-medium">Rp ${new Intl.NumberFormat('id-ID').format(product.price)}</p>
                </div>
            </div>
        `;

        document.getElementById('product-id').value = product.id;
        productInfo.classList.remove('hidden');
        stockActions.classList.remove('hidden');
    }

    function hideProductInfo() {
        productInfo.classList.add('hidden');
        stockActions.classList.add('hidden');
    }

    function showMessage(message, type) {
        statusMessage.className = `p-4 rounded-lg ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
        statusMessage.textContent = message;
        statusMessage.classList.remove('hidden');

        setTimeout(() => {
            statusMessage.classList.add('hidden');
        }, 5000);
    }
});
</script>
@endsection
