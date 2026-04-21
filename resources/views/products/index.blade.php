@extends('layouts.app')

@section('title', 'Produk Odoo')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Produk Odoo</h1>
    <p class="text-gray-500 text-sm mt-1">Daftar semua produk dari Odoo Kantor Pusat (PostgreSQL)</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-boxes text-blue-500 mr-2"></i>Semua Produk
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Total <span class="font-medium">{{ $products->total() }}</span> produk</p>
            </div>
            
            <!-- Search Form - PASTIKAN INI BENAR -->
            <form method="GET" action="{{ route('products.index') }}" class="flex gap-2">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" name="search" value="{{ $search ?? request('search') }}" 
                        placeholder="Cari produk..."
                        class="pl-9 pr-4 py-2 w-64 rounded-lg border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-200 transition outline-none text-sm">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    <i class="fas fa-search mr-1"></i> Cari
                </button>
                @if($search ?? request('search'))
                    <a href="{{ route('products.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition">
                        <i class="fas fa-times mr-1"></i> Reset
                    </a>
                @endif
            </form>
        </div>
    </div>
    
    <!-- Hasil Pencarian -->
    @if($search ?? request('search'))
    <div class="px-5 py-2 bg-blue-50 border-b border-blue-100">
        <p class="text-sm text-blue-700">
            <i class="fas fa-search mr-2"></i>Hasil untuk: <strong>"{{ $search ?? request('search') }}"</strong>
            ({{ $products->total() }} produk)
        </p>
    </div>
    @endif
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-500 text-xs">#{{ $product->product_id }}</td>
                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $product->sku ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-700 text-sm">{{ $product->name }}</td>
                    <td class="px-5 py-3 text-right text-gray-700 text-sm font-semibold">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3 text-center">
                        <a href="{{ route('products.show', $product->product_id) }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                        Tidak ada produk ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
        {{ $products->links() }}
    </div>
</div>
@endsection