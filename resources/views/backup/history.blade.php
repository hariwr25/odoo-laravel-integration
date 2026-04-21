@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Riwayat Backup</h1>
    <p class="text-gray-500 text-sm mt-1">Log backup dari Odoo ke SQL Server</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="font-semibold text-gray-800">
                    <i class="fas fa-history text-green-500 mr-2"></i>Log Backup
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Total {{ $logs->total() }} riwayat</p>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                <i class="fas fa-cloud-upload-alt mr-1"></i> Backup Baru
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Backup</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Produk</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-gray-500 text-xs">#{{ $log->id }}</td>
                    <td class="px-5 py-3 text-gray-700 text-sm">{{ \Carbon\Carbon::parse($log->backup_date)->format('d/m/Y H:i:s') }}</td>
                    <td class="px-5 py-3 text-right text-gray-700 text-sm font-medium">{{ number_format($log->total_products) }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($log->status == 'SUCCESS')
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-check-circle mr-1"></i> Sukses
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">
                                <i class="fas fa-times-circle mr-1"></i> Gagal
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-500 text-xs max-w-xs truncate">{{ $log->notes ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada riwayat backup</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-gray-100 bg-gray-50/50">
        {{ $logs->links() }}
    </div>
</div>
@endsection