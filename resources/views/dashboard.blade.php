@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard</h1>

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-lg shadow-lg p-6 flex flex-col justify-center items-center hover:shadow-xl transition-shadow duration-300">
            <div class="mb-4">
                <i class="bi bi-box-seam text-4xl"></i>
            </div>
            <h6 class="text-lg font-semibold mb-2">Total Produk</h6>
            <h2 class="text-3xl font-bold">{{ $totalProduk }}</h2>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg shadow-lg p-6 flex flex-col justify-center items-center hover:shadow-xl transition-shadow duration-300">
            <div class="mb-4">
                <i class="bi bi-cash-coin text-4xl"></i>
            </div>
            <h6 class="text-lg font-semibold mb-2">Total Pendapatan</h6>
            <h2 class="text-3xl font-bold">Rp {{ number_format($totalStok, 0, ',', '.') }}</h2>
        </div>
        <div class="bg-gradient-to-r from-teal-500 to-cyan-500 text-white rounded-lg shadow-lg p-6 flex flex-col justify-center items-center hover:shadow-xl transition-shadow duration-300">
            <div class="mb-4">
                <i class="bi bi-people text-4xl"></i>
            </div>
            <h6 class="text-lg font-semibold mb-2">Total Pengguna</h6>
            <h2 class="text-3xl font-bold">{{ $totalUser }}</h2>
        </div>
        <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-lg shadow-lg p-6 flex flex-col justify-center items-center hover:shadow-xl transition-shadow duration-300">
            <div class="mb-4">
                <i class="bi bi-exclamation-triangle text-4xl"></i>
            </div>
            <h6 class="text-lg font-semibold mb-2">Stok Rendah</h6>
            <h2 class="text-3xl font-bold">{{ $stokRendah->count() }}</h2>
        </div>
    </div>

    <!-- Reports Section -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h5 class="text-2xl font-bold text-gray-900">Laporan Pergerakan Stok</h5>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Lihat Detail Laporan
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Stock In Summary -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-green-100 rounded-full mr-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h6 class="text-lg font-semibold text-green-800">Stok Masuk Terbaru</h6>
                </div>
                <div class="space-y-3">
                    @foreach($pergerakanStok->where('tipe', 'Masuk')->take(5) as $item)
                    <div class="flex justify-between items-center py-3 px-4 bg-white rounded-lg shadow-sm border border-green-100">
                        <div>
                            <span class="text-sm font-medium text-gray-900">{{ $item['produk'] }}</span>
                            <p class="text-xs text-gray-500">{{ $item['pengguna'] }} • {{ $item['waktu']->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                            +{{ $item['jumlah'] }}
                        </span>
                    </div>
                    @endforeach
                    @if($pergerakanStok->where('tipe', 'Masuk')->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-5.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p>Tidak ada data stok masuk terbaru</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Stock Out Summary -->
            <div class="bg-gradient-to-br from-red-50 to-pink-50 border border-red-200 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-red-100 rounded-full mr-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                        </svg>
                    </div>
                    <h6 class="text-lg font-semibold text-red-800">Stok Keluar Terbaru</h6>
                </div>
                <div class="space-y-3">
                    @foreach($pergerakanStok->where('tipe', 'Keluar')->take(5) as $item)
                    <div class="flex justify-between items-center py-3 px-4 bg-white rounded-lg shadow-sm border border-red-100">
                        <div>
                            <span class="text-sm font-medium text-gray-900">{{ $item['produk'] }}</span>
                            <p class="text-xs text-gray-500">{{ $item['pengguna'] }} • {{ $item['waktu']->format('d/m/Y H:i') }}</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                            -{{ $item['jumlah'] }}
                        </span>
                    </div>
                    @endforeach
                    @if($pergerakanStok->where('tipe', 'Keluar')->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-5.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p>Tidak ada data stok keluar terbaru</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
