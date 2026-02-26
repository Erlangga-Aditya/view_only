@extends('layouts.admin-master')

@section('title', 'Dashboard - Admin')
@section('header_title', 'Dashboard Overview')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-black mb-1">Dashboard Overview</h1>
            <p class="text-gray-500 text-sm md:text-base">Selamat datang kembali, berikut ringkasan hari ini.
                {{ session('user')['nama_lengkap'] ?? 'Admin' }}</p>
        </div>
        <div class="inline-flex items-center bg-[#F1F5F9] px-4 py-1.5 rounded-full border border-gray-200 shrink-0">
            <i class="far fa-clock text-[#A5ABB3] mr-2 text-xs"></i>
            <span class="text-[#A5ABB3] text-xs font-medium">Last update: Just now</span>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
            <div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider mb-2 uppercase">TOTAL UMKM</h3>
                <p class="text-3xl font-bold text-black">{{ $dashboardData['summary']['total_umkm'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                <i class="fas fa-store text-primary text-xl"></i>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
            <div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider mb-2 uppercase">PERLU VALIDASI</h3>
                <p class="text-3xl font-bold text-black mb-1">{{ $dashboardData['summary']['total_antrian_validasi'] ?? 0 }}
                </p>
                <p class="text-warning text-xs font-semibold">Segera Proses</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-warning flex items-center justify-center shrink-0 shadow-inner">
                <i class="fas fa-check text-white text-xl"></i>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
            <div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider mb-2 uppercase">TOTAL PRODUK</h3>
                <p class="text-3xl font-bold text-black">{{ $dashboardData['summary']['total_produk'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-full bg-info/10 flex items-center justify-center shrink-0">
                <i class="fas fa-shopping-bag text-info text-xl"></i>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
            <div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider mb-2 uppercase">PELAPORAN</h3>
                <p class="text-3xl font-bold text-black mb-1">
                    {{ $dashboardData['summary']['total_permintaan_update'] ?? 0 }}</p>
                <p class="text-black/40 text-xs font-semibold">Menunggu review</p>
            </div>
            <div class="relative w-12 h-12 flex items-center justify-center shrink-0">
                <svg viewBox="0 0 24 24" class="absolute w-full h-full text-warning fill-current drop-shadow-sm">
                    <path d="M12 2L2 22h20L12 2z" stroke-linejoin="round" stroke-linecap="round" />
                </svg>
                <i class="fas fa-exclamation text-white z-10 text-lg mt-2"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-black">Aktivitas Terbaru</h2>
            <a href="#" class="text-[#0B9556] text-sm font-semibold hover:underline">Lihat Semua</a>
        </div>

        <div class="flex flex-col">
            <div class="flex justify-between items-center py-4 border-b border-gray-100">
                <div>
                    <h4 class="text-gray-800 font-medium mb-1">Update Data: "Batik Sekartaji"</h4>
                    <p class="text-gray-500 text-sm">12 Feb 2026 &bull; 10:30 WIB</p>
                </div>
                <div class="bg-[#FEF9C3] text-[#AE6207] px-4 py-1.5 rounded-full text-xs font-semibold shrink-0">
                    Review
                </div>
            </div>

            <div class="flex justify-between items-center py-4">
                <div>
                    <h4 class="text-gray-800 font-medium mb-1">Update Data: "Batik Sekartaji"</h4>
                    <p class="text-gray-500 text-sm">12 Feb 2026 &bull; 10:30 WIB</p>
                </div>
                <div class="bg-[#DCFCE7] text-[#115E40] px-4 py-1.5 rounded-full text-xs font-semibold shrink-0">
                    Auto-approve
                </div>
            </div>
        </div>
    </div>
@endsection
