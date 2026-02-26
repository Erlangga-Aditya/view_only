@extends('layouts.admin-master')

@section('title', 'Dashboard - Admin')
@section('header_title', 'Dashboard Overview')

@section('content')
<!-- Header Page -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Overview</h1>
        <p class="text-gray-500 mt-1">Selamat datang kembali, berikut ringkasan hari ini. {{ session('user')['nama_lengkap'] ?? 'Admin' }}</p>
    </div>
    <div class="flex items-center">
        <span class="px-4 py-2 bg-white text-gray-400 rounded-full text-xs font-medium border border-gray-100 shadow-sm">
            <i class="far fa-clock mr-1.5"></i> Last update: Just now
        </span>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Card 1: Total UMKM -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Total UMKM</h3>
                <div class="text-3xl font-bold text-gray-800">{{ $dashboardData['summary']['total_umkm'] ?? 0 }}</div>
            </div>
            <div class="p-3 bg-green-50 rounded-xl text-kediri-green">
                <i class="fas fa-store text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Card 2: Perlu Validasi -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-orange-100 hover:shadow-md transition relative overflow-hidden">
        <div class="flex items-start justify-between relative z-10">
            <div>
                <h3 class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Perlu Validasi</h3>
                <div class="text-3xl font-bold text-gray-800">{{ $dashboardData['summary']['total_antrian_validasi'] ?? 0 }}</div>
                <span class="inline-block mt-2 text-[10px] font-bold text-orange-600 bg-orange-50 px-2.5 py-1 rounded-full uppercase tracking-tight">
                    Segera Proses
                </span>
            </div>
            <div class="p-3 bg-orange-50 rounded-xl text-orange-500">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Produk -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Total Produk</h3>
                <div class="text-3xl font-bold text-gray-800">{{ $dashboardData['summary']['total_produk'] ?? 0 }}</div>
            </div>
            <div class="p-3 bg-blue-50 rounded-xl text-blue-500">
                <i class="fas fa-shopping-bag text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Card 4: Pelaporan -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-red-50 hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <h3 class="text-gray-400 text-xs font-bold tracking-wider uppercase mb-1">Pelaporan</h3>
                <div class="text-3xl font-bold text-gray-800">{{ $dashboardData['summary']['total_permintaan_update'] ?? 0 }}</div>
                <span class="inline-block mt-2 text-[10px] font-bold text-red-600 bg-red-50 px-2.5 py-1 rounded-full uppercase tracking-tight">
                    Menunggu Review
                </span>
            </div>
            <div class="p-3 bg-red-50 rounded-xl text-red-500">
                <i class="fas fa-exclamation-triangle text-xl"></i>
            </div>
        </div>
    </div>

</div>

<!-- Aktivitas Terbaru Section -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-bold text-lg text-gray-800">Aktivitas Terbaru</h3>
        <a href="#" class="text-sm font-semibold text-kediri-green hover:underline">
            Lihat Semua
        </a>
    </div>

    <div class="divide-y divide-gray-100">
        <!-- Item 1 -->
        <div class="p-6 hover:bg-gray-50 transition flex items-center justify-between group">
            <div>
                <h4 class="font-semibold text-gray-800 group-hover:text-kediri-green transition">Update Data: "Batik Sekartaji"</h4>
                <p class="text-sm text-gray-400 mt-1">12 Feb 2026 • 10:30 WIB</p>
            </div>
            <span class="px-3.5 py-1.5 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-700 uppercase tracking-wider">
                Review
            </span>
        </div>

        <!-- Item 2 -->
        <div class="p-6 hover:bg-gray-50 transition flex items-center justify-between group">
            <div>
                <h4 class="font-semibold text-gray-800 group-hover:text-kediri-green transition">Update Data: "Batik Sekartaji"</h4>
                <p class="text-sm text-gray-400 mt-1">12 Feb 2026 • 10:30 WIB</p>
            </div>
            <span class="px-3.5 py-1.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700 uppercase tracking-wider">
                Auto-approve
            </span>
        </div>
    </div>
</div>
@endsection