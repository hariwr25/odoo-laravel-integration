@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .stat-card {
        transition: all 0.2s ease;
        border: 1px solid #eef2f6;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px -6px rgba(0, 0, 0, 0.08);
        border-color: #e2e8f0;
    }
    .progress-container {
        width: 100%;
        overflow: hidden;
    }
</style>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-500 text-sm mt-0.5">Overview data Odoo dan sistem backup</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="stat-card bg-white rounded-xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wide">Total Produk</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ count($productsFromOdoo) }}</p>
                <p class="text-green-500 text-xs mt-2">+12.5% vs last month</p>
            </div>
            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-box text-blue-500 text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-3">PostgreSQL · Odoo Pusat</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wide">Data Backup</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ count($backupProducts) }}</p>
                <p class="text-emerald-500 text-xs mt-2">{{ count($productsFromOdoo) > 0 ? min(round((count($backupProducts) / count($productsFromOdoo)) * 100), 100) : 0 }}% completed</p>
            </div>
            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-database text-emerald-500 text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-3">SQL Server · Kantor Cabang</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wide">Total Nilai</p>
                <p class="text-lg font-bold text-gray-800 mt-1">Rp {{ number_format($productsFromOdoo->sum('price'), 0, ',', '.') }}</p>
                <p class="text-amber-500 text-xs mt-2">+16.5% vs last month</p>
            </div>
            <div class="w-9 h-9 bg-amber-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-rupiah-sign text-amber-500 text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-3">Total inventory value</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wide">Riwayat Backup</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalBackupLogs ?? 0 }}</p>
                <div class="flex gap-2 mt-2">
                    <span class="text-xs text-green-500">✓ {{ $successfulBackups ?? 0 }}</span>
                    <span class="text-xs text-red-400">✗ {{ $failedBackups ?? 0 }}</span>
                </div>
            </div>
            <div class="w-9 h-9 bg-purple-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-history text-purple-500 text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-3">Total backup attempts</p>
    </div>

    <div class="stat-card bg-white rounded-xl p-5">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-400 text-xs uppercase tracking-wide">Total Users</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ DB::connection('mysql')->table('users')->count() }}</p>
                <p class="text-rose-500 text-xs mt-2">+3.4% since last month</p>
            </div>
            <div class="w-9 h-9 bg-rose-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-rose-500 text-sm"></i>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-3">Registered accounts</p>
    </div>
</div>

<!-- Charts & Backup Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- BAR CHART: Top 5 Produk Termahal -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">
                    <i class="fas fa-chart-bar text-blue-500 mr-1"></i>Top 5 Produk Termahal
                </h3>
                <p class="text-xs text-gray-400">Berdasarkan harga jual</p>
            </div>
            <span class="bg-blue-50 text-blue-600 text-xs px-2 py-1 rounded-full">5 Tertinggi</span>
        </div>
        <canvas id="topProductsChart" height="180"></canvas>
    </div>

    <!-- PIE CHART: Distribusi Harga Produk -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">
                    <i class="fas fa-chart-pie text-green-500 mr-1"></i>Distribusi Harga Produk
                </h3>
                <p class="text-xs text-gray-400">Kategori harga produk</p>
            </div>
        </div>
        <canvas id="priceDistributionChart" height="180"></canvas>
        <div class="text-center mt-3">
            <p class="text-lg font-bold text-gray-800">Rp {{ number_format($productsFromOdoo->avg('price'), 0, ',', '.') }}</p>
            <p class="text-xs text-green-500">Rata-rata harga produk</p>
        </div>
    </div>

    <!-- Backup Card -->
    <div class="bg-slate-800 rounded-xl p-5 shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-500/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-cloud-upload-alt text-blue-400 text-sm"></i>
                </div>
                <div>
                    <h3 class="text-white font-semibold text-sm">Backup System</h3>
                    <p class="text-gray-400 text-xs">Odoo → SQL Server</p>
                </div>
            </div>
            <span class="bg-emerald-500/20 text-emerald-400 text-xs px-2 py-0.5 rounded-full">Active</span>
        </div>
        
        @php
            $progressPercent = count($productsFromOdoo) > 0 ? min((count($backupProducts) / count($productsFromOdoo)) * 100, 100) : 0;
        @endphp
        
        <div class="mb-4 progress-container">
            <div class="flex justify-between text-xs mb-1">
                <span class="text-gray-400">Progress</span>
                <span class="text-white font-medium">{{ round($progressPercent) }}%</span>
            </div>
            <div class="w-full bg-gray-700 rounded-full h-1.5">
                <div class="bg-gradient-to-r from-blue-400 to-purple-500 h-1.5 rounded-full" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-3 mb-4">
            <div class="bg-slate-700/50 rounded-lg p-2 text-center">
                <p class="text-xl font-bold text-white">{{ count($backupProducts) }}</p>
                <p class="text-xs text-gray-400">Backup Data</p>
            </div>
            <div class="bg-slate-700/50 rounded-lg p-2 text-center">
                <p class="text-xl font-bold text-white">{{ count($productsFromOdoo) - count($backupProducts) }}</p>
                <p class="text-xs text-gray-400">Pending</p>
            </div>
        </div>
        
        <form action="{{ route('backup') }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium transition flex items-center justify-center gap-2">
                <i class="fas fa-sync-alt text-xs"></i>
                <span>Backup Now</span>
            </button>
        </form>
        
        @if(isset($lastBackup) && $lastBackup)
        <p class="text-center text-xs text-gray-500 mt-3">
            Last backup: {{ \Carbon\Carbon::parse($lastBackup->backup_date)->diffForHumans() }}
        </p>
        @endif
    </div>
</div>

<!-- Top Products & Receipts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Top Products List -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">
                    <i class="fas fa-chart-line text-blue-500 mr-2"></i>Top Products
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Best selling items this month</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-blue-600 text-xs">View all →</a>
        </div>
        <div class="space-y-2">
            @foreach($productsFromOdoo->take(5) as $index => $product)
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-400 w-5">{{ $index + 1 }}</span>
                    <p class="text-sm text-gray-700">{{ \Str::limit($product->name, 25) }}</p>
                </div>
                <p class="text-sm font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Receipts Card -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-semibold text-gray-800 text-sm">
                    <i class="fas fa-truck text-blue-500 mr-2"></i>Receipts
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Penerimaan barang dari Odoo</p>
            </div>
            <i class="fas fa-arrow-right text-gray-300 text-xs"></i>
        </div>
        <div class="space-y-2">
            @forelse($receipts ?? [] as $receipt)
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <div>
                    <p class="text-sm font-medium text-gray-800">{{ $receipt->name ?? '-' }}</p>
                    <p class="text-xs text-gray-400">{{ $receipt->formatted_date ?? '-' }}</p>
                </div>
                <div>
                    @if(($receipt->state ?? '') == 'done')
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">Done</span>
                    @elseif(($receipt->state ?? '') == 'ready')
                        <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full">Ready</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-0.5 rounded-full">Waiting</span>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">Tidak ada data receipts</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Tables Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Odoo Products Table -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 bg-gray-50/30">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-semibold text-gray-800 text-sm">
                        <i class="fas fa-database text-blue-500 mr-2"></i>Produk Odoo
                    </h3>
                    <p class="text-xs text-gray-400">PostgreSQL · Kantor Pusat</p>
                </div>
                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full">{{ count($productsFromOdoo) }} items</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-left">
                        <th class="px-4 py-2 text-xs font-medium text-gray-500">ID</th>
                        <th class="px-4 py-2 text-xs font-medium text-gray-500">Nama</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($productsFromOdoo->take(6) as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-500 text-xs">#{{ $product->product_id }}</td>
                        <td class="px-4 py-2 text-gray-700 text-sm">{{ \Str::limit($product->name, 28) }}</td>
                        <td class="px-4 py-2 text-right text-gray-800 text-sm font-medium">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                    </td>
                    @empty
                    <td><td colspan="3" class="px-4 py-8 text-center text-gray-400">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Backup Table -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 bg-gray-50/30">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-semibold text-gray-800 text-sm">
                        <i class="fas fa-archive text-emerald-500 mr-2"></i>Data Backup
                    </h3>
                    <p class="text-xs text-gray-400">SQL Server · Kantor Cabang</p>
                </div>
                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full">{{ count($backupProducts) }} items</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr class="text-left">
                        <th class="px-4 py-2 text-xs font-medium text-gray-500">ID</th>
                        <th class="px-4 py-2 text-xs font-medium text-gray-500">Nama</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Harga</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($backupProducts->take(6) as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-500 text-xs">#{{ $product->id }}</td>
                        <td class="px-4 py-2 text-gray-700 text-sm">{{ \Str::limit($product->name, 22) }}</td>
                        <td class="px-4 py-2 text-right text-gray-800 text-sm font-medium">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2 text-gray-400 text-xs">{{ \Carbon\Carbon::parse($product->backup_date)->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">No backup yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Charts Script - GRAFIK INVENTORY -->
<script>
    // BAR CHART: Top 5 Produk Termahal
    const topProducts = @json($productsFromOdoo->sortByDesc('price')->take(5)->values());
    const ctx1 = document.getElementById('topProductsChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: topProducts.map(p => p.name.length > 15 ? p.name.substring(0, 15) + '...' : p.name),
            datasets: [{
                label: 'Harga (Rp)',
                data: topProducts.map(p => p.price),
                backgroundColor: ['#3b82f6', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981'],
                borderRadius: 8,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top', labels: { boxWidth: 10, font: { size: 10 } } }
            },
            scales: {
                y: { beginAtZero: true, grid: { drawBorder: false } }
            }
        }
    });

    // PIE CHART: Distribusi Harga Produk (Murah, Sedang, Mahal)
    const products = @json($productsFromOdoo);
    const cheap = products.filter(p => p.price < 100).length;
    const medium = products.filter(p => p.price >= 100 && p.price < 500).length;
    const expensive = products.filter(p => p.price >= 500).length;
    
    const ctx2 = document.getElementById('priceDistributionChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Murah (< Rp100)', 'Sedang (Rp100-500)', 'Mahal (> Rp500)'],
            datasets: [{
                data: [cheap, medium, expensive],
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } }
            }
        }
    });
</script>

<!-- Toast Notifications -->
@if(session('success'))
<div class="fixed bottom-5 right-5 bg-emerald-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 z-50">
    <i class="fas fa-check-circle"></i>
    <span class="text-sm">{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div class="fixed bottom-5 right-5 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 z-50">
    <i class="fas fa-exclamation-circle"></i>
    <span class="text-sm">{{ session('error') }}</span>
</div>
@endif
@endsection