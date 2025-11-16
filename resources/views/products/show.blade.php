@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">Detail Produk</h1>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Nama Produk</label>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $product->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Kode Produk</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $product->code }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Barcode</label>
                        <div class="mt-1">
                            @if($product->barcode)
                                <img src="{{ route('products.barcode', $product->id) }}" alt="Barcode" style="height: 60px;">
                            @else
                                <p class="text-lg text-gray-900">Tidak ada barcode</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Stok</label>
                        <p class="mt-1 text-lg text-gray-900">{{ $product->stock }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Harga</label>
                        <p class="mt-1 text-lg font-semibold text-green-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Deskripsi</label>
                        <p class="mt-1 text-gray-900">{{ $product->description ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end space-x-4">
                <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-200">
                    Edit Produk
                </a>
                <a href="{{ route('products.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2 px-4 rounded-lg transition duration-200">
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
