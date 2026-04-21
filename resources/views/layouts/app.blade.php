<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Odoo Integration - @yield('title', 'Dashboard')</title>
    <!-- Favicon - Database Icon -->
<link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/5969/5969260.png">
<link rel="apple-touch-icon" href="https://cdn-icons-png.flaticon.com/512/5969/5969260.png">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Flowbite -->
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.css" rel="stylesheet" />
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
        }
        .sidebar-item {
            transition: all 0.2s ease;
        }
        .sidebar-item:hover {
            background-color: #f3f4f6;
            color: #3b82f6;
        }
        .stat-card {
            transition: all 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="fixed top-0 left-0 z-40 w-64 h-screen bg-white border-r border-gray-200 transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto">
        <div class="flex items-center mb-8 pb-4 border-b border-gray-200">
            <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                <i class="fas fa-database text-white text-sm"></i>
            </div>
            <span class="text-xl font-semibold text-gray-800">Odoo<span class="text-blue-600">Integrate</span></span>
        </div>
        
        <ul class="space-y-1">
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }} group">
                    <i class="fas fa-chart-line w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-500' }}"></i>
                    <span class="ms-3 {{ request()->routeIs('dashboard') ? 'font-medium' : '' }}">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('products.index') }}" class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('products.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }} group">
                    <i class="fas fa-boxes w-5 h-5 {{ request()->routeIs('products.*') ? 'text-blue-600' : 'text-gray-500' }}"></i>
                    <span class="ms-3 {{ request()->routeIs('products.*') ? 'font-medium' : '' }}">Produk</span>
                </a>
            </li>
            <li>
                <a href="{{ route('backup.history') }}" class="flex items-center p-2.5 rounded-lg {{ request()->routeIs('backup.history') ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }} group">
                    <i class="fas fa-history w-5 h-5 {{ request()->routeIs('backup.history') ? 'text-blue-600' : 'text-gray-500' }}"></i>
                    <span class="ms-3 {{ request()->routeIs('backup.history') ? 'font-medium' : '' }}">Riwayat Backup</span>
                </a>
            </li>
        </ul>
        
        <div class="absolute bottom-5 left-0 right-0 px-3">
            <div class="pt-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                    </div>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-gray-400 hover:text-red-500">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                </div>
            </div>
        </div>
    </div>
</aside>

<!-- Main Content -->
<div class="sm:ml-64">
    <!-- Top Navbar (simplified, tanpa judul duplikasi) -->
    <nav class="bg-white border-b border-gray-200 fixed top-0 right-0 left-0 sm:left-64 z-30">
        <div class="px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <button data-drawer-target="sidebar" data-drawer-toggle="sidebar" aria-controls="sidebar" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <!-- Hanya icon dan user, tanpa judul halaman -->
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 font-medium text-sm">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="p-6 mt-14">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
</body>
</html>