@extends('layouts.app')

@section('content')
<div class="mb-6">
    <a href="{{ route('products.index') }}" class="text-blue-600 hover:text-blue-800 text-sm mb-4 inline-block">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Produk
    </a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Detail Produk</h1>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
        <h3 class="font-semibold text-gray-800 text-lg">{{ $product->name }}</h3>
        <p class="text-xs text-gray-400 mt-0.5">ID Produk: #{{ $product->product_id }}</p>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-500 text-sm mb-1">SKU</p>
                <p class="text-gray-800 font-medium">{{ $product->sku ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm mb-1">Harga</p>
                <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm mb-1">Tanggal Dibuat</p>
                <p class="text-gray-700">{{ \Carbon\Carbon::parse($product->create_date)->format('d/m/Y H:i:s') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm mb-1">Terakhir Update</p>
                <p class="text-gray-700">{{ \Carbon\Carbon::parse($product->write_date)->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection