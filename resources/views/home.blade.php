@extends('layouts.app')

@section('content')
    <!-- HERO SECTION -->
    <section class="relative mt-[72px] w-full h-[550px] flex items-center justify-center overflow-hidden">
        <!-- Background Slider -->
        <div class="absolute inset-0 z-0">
            <!-- Slide 1 -->
            <div id="slide-1" class="absolute inset-0 transition-opacity duration-1000 opacity-100 z-10">
                <img src="{{ asset('images/backround_beranda.png') }}" class="w-full h-full object-cover" alt="Background 1">
                <div class="absolute inset-0 bg-black/30"></div>
            </div>
            <!-- Slide 2 -->
            <div id="slide-2" class="absolute inset-0 transition-opacity duration-1000 opacity-0 z-0">
                <img src="{{ asset('images/backround_beranda.png') }}" class="w-full h-full object-cover" alt="Background 2">
                <div class="absolute inset-0 bg-black/30"></div>
            </div>
            <!-- Slide 3 -->
            <div id="slide-3" class="absolute inset-0 transition-opacity duration-1000 opacity-0 z-0">
                <img src="{{ asset('images/backround_beranda.png') }}" class="w-full h-full object-cover" alt="Background 3">
                <div class="absolute inset-0 bg-black/30"></div>
            </div>
        </div>

        <!-- Slider Arrows -->
        <button id="slider-prev" class="absolute left-4 md:left-10 z-20 text-white opacity-75 hover:opacity-100 transition-all hover:scale-110">
            <i class="fas fa-chevron-left text-4xl md:text-5xl"></i>
        </button>
        <button id="slider-next" class="absolute right-4 md:right-10 z-20 text-white opacity-75 hover:opacity-100 transition-all hover:scale-110">
            <i class="fas fa-chevron-right text-4xl md:text-5xl"></i>
        </button>

        <!-- Content -->
        <div class="relative z-10 text-center px-6 max-w-4xl mx-auto mt-[-40px]">
            <h1 class="text-4xl md:text-5xl lg:text-[56px] font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
                Pusat Pertumbuhan & <br>Digitalisasi UMKM Kediri
            </h1>
            <p class="text-white text-base md:text-lg font-medium opacity-95 mb-10 max-w-[700px] mx-auto leading-relaxed drop-shadow-md">
                Kami hadir membantu bisnis lokal berkembang dengan produk berkualitas, layanan profesional, dan harga yang bersahabat untuk mitra UMKM.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-[#B11217] hover:bg-black text-white px-8 py-3.5 rounded-full font-bold text-sm transition-colors shadow-lg">Mulai Usaha Anda</a>
                <a href="{{ route('katalog') }}" class="bg-[#F58F00] hover:bg-orange-600 text-white px-8 py-3.5 rounded-full font-bold text-sm transition-colors shadow-lg">Jelajahi Katalog</a>
            </div>
        </div>

        <!-- Pagination Dots -->
        <div class="absolute bottom-[90px] left-1/2 transform -translate-x-1/2 flex gap-3 z-20">
            <div class="w-3 h-3 rounded-full bg-white opacity-100 cursor-pointer slider-dot" data-slide="1"></div>
            <div class="w-3 h-3 rounded-full bg-white opacity-40 hover:opacity-75 cursor-pointer transition-opacity slider-dot" data-slide="2"></div>
            <div class="w-3 h-3 rounded-full bg-white opacity-40 hover:opacity-75 cursor-pointer transition-opacity slider-dot" data-slide="3"></div>
        </div>
    </section>

    <!-- FLOATING STATS SECTION -->
    <div class="relative z-30 max-w-[1000px] mx-auto px-6 mt-[-55px]">
        <div class="bg-white rounded-3xl shadow-[0_15px_40px_rgba(0,0,0,0.1)] p-8 flex flex-col md:flex-row justify-between items-center gap-8 md:gap-0">
            <!-- Stat 1 -->
            <div class="flex items-center gap-5 w-full md:w-1/3 justify-start md:justify-center">
                <div class="text-[#B11217] text-[40px]">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-[900] text-gray-900 tracking-tight">12.500</h3>
                    <p class="text-[10px] text-gray-400 font-bold tracking-widest uppercase mt-0.5">UMKM Terdaftar</p>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="hidden md:block w-px h-16 bg-gray-100"></div>
            
            <!-- Stat 2 -->
            <div class="flex items-center gap-5 w-full md:w-1/3 justify-start md:justify-center">
                <div class="text-[#F58F00] text-[40px]">
                    <i class="fas fa-box-open"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-[900] text-gray-900 tracking-tight">5,200+</h3>
                    <p class="text-[10px] text-gray-400 font-bold tracking-widest uppercase mt-0.5">Produk di Katalog</p>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="hidden md:block w-px h-16 bg-gray-100"></div>
            
            <!-- Stat 3 -->
            <div class="flex items-center gap-5 w-full md:w-1/3 justify-start md:justify-center">
                <div class="text-blue-600 text-[40px]">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-[900] text-gray-900 tracking-tight">22+</h3>
                    <p class="text-[10px] text-gray-400 font-bold tracking-widest uppercase mt-0.5">Program Pelatihan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- LAYANAN & FITUR SECTION -->
    <section class="py-24 bg-[#F8FAFC] relative">
        <div class="max-w-[1100px] mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-[32px] font-bold text-gray-900 tracking-tight">Layanan & Fitur Unggulan</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-16">
                <!-- Layanan 1 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-white shadow-soft rounded-full flex items-center justify-center mb-6 border border-gray-100 text-[#B11217]">
                        <i class="fas fa-file-alt text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Pendataan & Legalitas</h3>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-[280px]">
                        Kemudahan pendataan resmi serta verifikasi dokumen legalitas usaha (NIB, PIRT, Sertifikat Halal) secara gratis dan didampingi langsung oleh Dinas.
                    </p>
                </div>
                <!-- Layanan 2 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-white shadow-soft rounded-full flex items-center justify-center mb-6 border border-gray-100 text-[#B11217]">
                        <i class="fas fa-store text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Katalog Produk Digital</h3>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-[280px]">
                        Etalase online gratis untuk menampilkan produk unggulan Anda kepada masyarakat luas serta mendukung proses kurasi pengadaan daerah.
                    </p>
                </div>
                <!-- Layanan 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-white shadow-soft rounded-full flex items-center justify-center mb-6 border border-gray-100 text-[#B11217]">
                        <i class="fas fa-chalkboard-teacher text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Pusat Pelatihan</h3>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-[280px]">
                        Akses prioritas ke berbagai modul pelatihan dan bimbingan teknis rutin dari dinas terkait, mulai dari manajemen bisnis hingga pemasaran digital.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUK UNGGULAN SECTION -->
    <section class="py-24 bg-[#F8FAFC] relative" id="katalog">
        <div class="max-w-[1240px] mx-auto px-6 relative">
            
            <!-- Header & Filter -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Produk Unggulan UMKM</h2>
                
                <div class="flex items-center bg-gray-100/80 p-1.5 rounded-full border border-gray-200/60 overflow-hidden">
                    <button class="bg-white text-gray-800 text-sm font-semibold py-2 px-6 rounded-full shadow-sm">Semua</button>
                    <button class="text-gray-500 hover:text-gray-800 text-sm font-semibold py-2 px-6 rounded-full transition-colors">Makanan & Minuman</button>
                    <button class="text-gray-500 hover:text-gray-800 text-sm font-semibold py-2 px-6 rounded-full transition-colors">Fashion</button>
                    <button class="w-8 h-8 flex items-center justify-center bg-white rounded-full shadow-sm text-gray-500 ml-2 hover:bg-gray-50">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Products Grid Wrapper -> with absolute arrows -->
            <div class="relative">
                <!-- Navigation Arrows -->
                <button class="hidden md:flex absolute -left-5 top-1/2 -translate-y-1/2 w-11 h-11 bg-white border border-gray-200 rounded-full shadow-md items-center justify-center text-gray-600 hover:text-brand hover:border-brand transition-all z-10">
                    <i class="fas fa-arrow-left"></i>
                </button>
                <button class="hidden md:flex absolute -right-5 top-1/2 -translate-y-1/2 w-11 h-11 bg-white border border-gray-200 rounded-full shadow-md items-center justify-center text-gray-600 hover:text-brand hover:border-brand transition-all z-10">
                    <i class="fas fa-arrow-right"></i>
                </button>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Product 1 -->
                    <a href="{{ route('katalog.detail') }}" class="block bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] transition-all group flex flex-col h-full">
                        <div class="relative h-[220px] p-2 bg-gray-50 overflow-hidden">
                            <img src="{{ asset('images/sambelPecel.png') }}" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-500" alt="Sambel Pecel">
                            <div class="absolute top-4 right-4">
                                <span class="bg-[#A4161A] text-white text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">Makanan & Minuman</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-bold text-gray-900 text-base mb-2 leading-snug">Sambel Pecel - FISU</h3>
                            <p class="text-[#A4161A] font-extrabold text-lg mb-4">Rp. 25.000</p>
                            <div class="mt-auto flex items-center text-gray-400 text-xs font-semibold gap-1.5">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Pare</span>
                            </div>
                        </div>
                    </a>

                    <!-- Product 2 -->
                    <a href="{{ route('katalog.detail') }}" class="block bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] transition-all group flex flex-col h-full">
                        <div class="relative h-[220px] p-2 bg-gray-50 overflow-hidden">
                            <img src="{{ asset('images/Dubai Chocolate - D’bites.png') }}" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-500" alt="Dubai Chocolate">
                            <div class="absolute top-4 right-4">
                                <span class="bg-[#A4161A] text-white text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">Makanan & Minuman</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-bold text-gray-900 text-base mb-2 leading-snug">Dubai Chocolate - D'bites</h3>
                            <p class="text-[#A4161A] font-extrabold text-lg mb-4">Rp. 35.000</p>
                            <div class="mt-auto flex items-center text-gray-400 text-xs font-semibold gap-1.5">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Kandat</span>
                            </div>
                        </div>
                    </a>

                    <!-- Product 3 -->
                    <a href="{{ route('katalog.detail') }}" class="block bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] transition-all group flex flex-col h-full">
                        <div class="relative h-[220px] p-2 bg-gray-50 overflow-hidden">
                            <img src="{{ asset('images/aksesoris gelang.png') }}" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-500" alt="Aksesoris Gelang">
                            <div class="absolute top-4 right-4">
                                <span class="bg-[#A4161A] text-white text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">Kerajinan Tangan</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-bold text-gray-900 text-base mb-2 leading-snug">Aksesoris Gelang - Pare Ethnic</h3>
                            <p class="text-[#A4161A] font-extrabold text-lg mb-4">Rp. 15.000</p>
                            <div class="mt-auto flex items-center text-gray-400 text-xs font-semibold gap-1.5">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Pare</span>
                            </div>
                        </div>
                    </a>

                    <!-- Product 4 -->
                    <a href="{{ route('katalog.detail') }}" class="block bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] transition-all group flex flex-col h-full">
                        <div class="relative h-[220px] p-2 bg-gray-50 overflow-hidden">
                            <img src="{{ asset('images/tasrajut.png') }}" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-500" alt="Tas Rajut">
                            <div class="absolute top-4 right-4">
                                <span class="bg-[#A4161A] text-white text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">Fashion</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-bold text-gray-900 text-base mb-2 leading-snug">Tas Rajut - Lanang Rajut</h3>
                            <p class="text-[#A4161A] font-extrabold text-lg mb-4">Rp. 47.000</p>
                            <div class="mt-auto flex items-center text-gray-400 text-xs font-semibold gap-1.5">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Puncu</span>
                            </div>
                        </div>
                    </a>
                    <a href="{{ route('katalog.detail') }}" class="block bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] transition-all group flex flex-col h-full">
                        <div class="relative h-[220px] p-2 bg-gray-50 overflow-hidden">
                            <img src="{{ asset('images/tasrajut.png') }}" class="w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-500" alt="Tas Rajut">
                            <div class="absolute top-4 right-4">
                                <span class="bg-[#A4161A] text-white text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">Fashion</span>
                            </div>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-bold text-gray-900 text-base mb-2 leading-snug">Tas Rajut - Lanang Rajut</h3>
                            <p class="text-[#A4161A] font-extrabold text-lg mb-4">Rp. 47.000</p>
                            <div class="mt-auto flex items-center text-gray-400 text-xs font-semibold gap-1.5">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Puncu</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- View All Button -->
            <div class="text-center mt-14">
                <a href="{{ route('katalog') }}" class="inline-block bg-[#A4161A] hover:bg-black text-white px-10 py-3.5 rounded-full font-bold text-sm transition-colors shadow-md hover:shadow-lg">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    <!-- SKALA USAHA UMKM SECTION -->
    <section class="relative py-14 md:py-24 bg-[#F8FAFC] overflow-hidden">
        <div class="max-w-[1240px] mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-[1.1fr_0.9fr] gap-12 lg:gap-20 items-center">
                <!-- Left Card Container -->
                <div class="relative z-10 w-full max-w-[600px] mx-auto lg:mx-0">
                    <!-- Decorative Circles behind card -->
                    <div class="hidden md:block absolute -top-10 right-10 w-32 h-32 rounded-full bg-[#F58F00] z-[-1]"></div>
                    <div class="hidden md:block absolute -top-4 right-32 w-16 h-16 rounded-full border-[6px] border-[#B11217] z-[-1]"></div>
                    <div class="hidden md:block absolute -bottom-8 -left-8 w-28 h-28 rounded-full bg-[#F58F00] z-[-1]"></div>

                    <!-- Main White Card -->
                    <div class="bg-white rounded-[32px] shadow-[0_15px_40px_rgba(0,0,0,0.06)] border border-gray-100 p-8 md:p-10 w-full">
                        <h3 class="text-2xl md:text-3xl font-bold text-gray-900 text-center mb-8">Skala Usaha UMKM</h3>

                        <!-- Desktop Chart with Pointers -->
                        <div class="hidden md:block relative mx-auto w-full max-w-[500px] h-[300px]">
                            <!-- Chart.js Donut Chart overlay -->
                            <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[180px] h-[180px]">
                                <canvas id="skalaUmkmChart"></canvas>
                            </div>

                            <!-- Pointers SVG -->
                            <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 500 300">
                                <!-- Mikro (Yellow) -->
                                <polyline points="190,95 130,75 115,75" fill="none" stroke="#E5D80B" stroke-width="2"/>
                                <circle cx="190" cy="95" r="4" fill="#E5D80B"/>

                                <!-- Kecil (Orange) -->
                                <polyline points="210,225 150,245 135,245" fill="none" stroke="#F58F00" stroke-width="2"/>
                                <circle cx="210" cy="225" r="4" fill="#F58F00"/>

                                <!-- Menengah (Red) -->
                                <polyline points="335,160 365,160" fill="none" stroke="#8B0000" stroke-width="2"/>
                                <circle cx="335" cy="160" r="4" fill="#8B0000"/>
                            </svg>

                            <!-- Texts -->
                            <div class="absolute left-[5px] top-[55px]">
                                <div class="flex items-start gap-1.5 leading-none">
                                    <span class="text-3xl font-extrabold text-[#E5D80B]">55%</span>
                                    <div class="pt-0.5 bg-white/60 px-1 rounded">
                                        <p class="text-[11px] font-bold text-gray-800">Mikro</p>
                                        <p class="text-[9px] text-gray-500">230 Unit Usaha</p>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute left-[20px] top-[228px]">
                                <div class="flex items-start gap-1.5 leading-none">
                                    <span class="text-3xl font-extrabold text-[#F58F00]">25%</span>
                                    <div class="pt-0.5 bg-white/60 px-1 rounded">
                                        <p class="text-[11px] font-bold text-gray-800">Kecil</p>
                                        <p class="text-[9px] text-gray-500">88 Unit Usaha</p>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute right-[5px] top-[148px]">
                                <div class="flex items-start gap-1.5 leading-none">
                                    <span class="text-3xl font-extrabold text-[#8B0000]">20%</span>
                                    <div class="pt-0.5 bg-white/60 px-1 rounded">
                                        <p class="text-[11px] font-bold text-gray-800">Menengah</p>
                                        <p class="text-[9px] text-gray-500">66 Unit Usaha</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Chart (No Pointers) -->
                        <div class="md:hidden relative mx-auto w-full max-w-[200px] h-[200px] mb-8">
                            <canvas id="skalaUmkmChartMobile"></canvas>
                        </div>

                        <!-- Legend -->
                        <div class="mt-4 md:mt-6 flex items-center justify-center gap-6 md:gap-8">
                            <div class="flex items-center gap-2 text-gray-600 font-bold text-[13px]">
                                <span class="w-8 h-3 rounded-full bg-[#E5D80B]"></span>
                                Mikro
                            </div>
                            <div class="flex items-center gap-2 text-gray-600 font-bold text-[13px]">
                                <span class="w-8 h-3 rounded-full bg-[#F58F00]"></span>
                                Kecil
                            </div>
                            <div class="flex items-center gap-2 text-gray-600 font-bold text-[13px]">
                                <span class="w-8 h-3 rounded-full bg-[#8B0000]"></span>
                                Menengah
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Text Column -->
                <div class="max-w-[500px]">
                    <h4 class="text-3xl md:text-[40px] font-bold text-gray-900 leading-tight mb-5 md:mb-6">Potret UMKM Kab. Kediri</h4>
                    <p class="text-gray-600 text-[15px] md:text-base leading-relaxed mb-6 md:mb-8">
                        UMKM Kabupaten Kediri terus berkembang sebagai penggerak ekonomi lokal. Dari usaha mikro hingga menengah, setiap pelaku usaha berkontribusi dalam menciptakan peluang, inovasi, dan kemandirian ekonomi masyarakat.
                    </p>
                    <a href="#" class="inline-flex items-center gap-2 text-[#F58F00] text-sm md:text-base font-bold hover:text-[#e76700] transition-colors group">
                        Selengkapnya 
                        <i class="fas fa-arrow-right text-xs md:text-sm transform group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERI KEGIATAN UMKM SECTION -->
    <section class="relative pt-4 pb-12 md:pb-16 bg-[#F8FAFC] overflow-hidden">
        <div class="max-w-[1240px] mx-auto px-0">
            <div class="relative rounded-sm overflow-hidden bg-[#611213]">
                <div class="absolute inset-0">
                    <img src="{{ asset('images/galeri-home/backround-banner.png') }}" alt="Banner Galeri Kegiatan" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#611213]/90 via-[#7D181A]/75 to-[#611213]/55"></div>
                </div>

                <div class="relative min-h-[130px] md:min-h-[150px] px-5 md:px-7 py-5 md:py-7 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[#F4A100] text-xs font-extrabold uppercase tracking-[0.15em] mb-1.5">DOKUMENTASI</p>
                        <h3 class="text-white text-[26px] leading-tight font-extrabold">Galeri Kegiatan UMKM</h3>
                    </div>

                    <div class="flex items-center gap-2 mt-2">
                        <button class="w-11 h-11 rounded-full border-2 border-[#F4A100] text-[#F4A100] bg-transparent hover:bg-[#F4A100]/10 transition-colors flex items-center justify-center">
                            <i class="fas fa-chevron-left text-sm"></i>
                        </button>
                        <button class="w-11 h-11 rounded-full border-2 border-[#F4A100] text-white bg-[#F4A100] hover:bg-[#e89600] transition-colors flex items-center justify-center">
                            <i class="fas fa-chevron-right text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="relative z-20 -mt-10 md:-mt-12 px-0 pb-5 md:pb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-5">
                        <div class="h-[170px] md:h-[190px] rounded-none shadow-lg overflow-hidden border-l-4 border-[#EAD80A] bg-white">
                            <img src="{{ asset('images/galeri-home/gambar1.png') }}" alt="Kegiatan UMKM 1" class="w-full h-full object-cover">
                        </div>
                        <div class="h-[170px] md:h-[190px] rounded-none shadow-lg overflow-hidden bg-white">
                            <img src="{{ asset('images/galeri-home/gambar2.png') }}" alt="Kegiatan UMKM 2" class="w-full h-full object-cover">
                        </div>
                        <div class="h-[170px] md:h-[190px] rounded-none shadow-lg overflow-hidden bg-white">
                            <img src="{{ asset('images/galeri-home/gambar3.png') }}" alt="Kegiatan UMKM 3" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $upcomingTrainings = [
            [
                'title' => 'Pelatihan Manajemen Keuangan UMKM',
                'description' => 'Pengelolaan keuangan sederhana untuk usaha kecil',
                'date' => '2026-04-02',
                'status' => 'daftar',
            ],
            [
                'title' => 'Workshop Digital Marketing UMKM',
                'description' => 'Strategi promosi digital untuk meningkatkan penjualan',
                'date' => '2026-04-10',
                'status' => 'segera',
            ],
            [
                'title' => 'Bimbingan Legalitas dan NIB',
                'description' => 'Pendampingan dokumen legal usaha secara bertahap',
                'date' => '2026-04-10',
                'status' => 'segera',
            ],
        ];
    @endphp

    <!-- AGENDA KEGIATAN SECTION -->
    <section class="py-14 md:py-16 bg-[#F8FAFC]">
        <div class="max-w-[1240px] mx-auto px-6">
            <h3 class="text-2xl md:text-4xl font-extrabold text-gray-900 text-center mb-12">Agenda Kegiatan</h3>

            <div class="grid grid-cols-1 xl:grid-cols-[0.95fr_1.05fr] gap-8 xl:gap-10 items-start">
                <div class="w-full max-w-md mx-auto bg-[#f3f4f6] rounded-[2rem] shadow-md overflow-hidden border border-gray-200/90">
                    <div class="bg-red-700 px-5 py-3 rounded-t-[2rem]">
                        <h4 class="text-white text-[18px] font-bold tracking-[0.02em] text-center">KALENDER AGENDA</h4>
                    </div>
                    <div class="p-3 md:p-3.5">
                        <div id="agenda-fullcalendar"></div>
                    </div>
                </div>

                <div>
                    <h4 class="text-[#B11217] text-2xl md:text-4xl font-black mb-5">Pelatihan Mendatang</h4>
                    <div id="agenda-training-list" class="space-y-4">
                        @foreach ($upcomingTrainings as $training)
                            @php
                                $dateObject = \Carbon\Carbon::parse($training['date']);
                                $statusClass = $training['status'] === 'daftar'
                                    ? 'bg-[#B11217] text-white'
                                    : 'bg-gray-300 text-gray-700';
                            @endphp
                            <div class="agenda-training-item bg-white rounded-xl shadow-sm p-3.5 md:p-4 flex items-center gap-3 md:gap-4 border border-gray-100" data-date="{{ $training['date'] }}">
                                <div class="shrink-0 bg-gray-100 rounded-lg px-3 py-2 text-center min-w-[62px]">
                                    <p class="text-[30px] font-black leading-none text-gray-900">{{ $dateObject->format('j') }}</p>
                                    <p class="text-[10px] font-bold text-gray-500 mt-1">{{ strtoupper($dateObject->format('M')) }}</p>
                                </div>
                                <div class="min-w-0">
                                    <h5 class="text-[12px] md:text-[13px] font-extrabold text-gray-900 leading-tight">{{ $training['title'] }}</h5>
                                    <p class="text-[10px] text-gray-500 mt-1 truncate">{{ $training['description'] }}</p>
                                </div>
                                <span class="ml-auto shrink-0 text-[9px] font-bold px-2.5 py-1 rounded-full uppercase {{ $statusClass }}">
                                    {{ strtoupper($training['status']) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <p id="agenda-empty-state" class="hidden text-sm text-gray-500 mt-5">Tidak ada pelatihan pada tanggal ini.</p>

                    <a href="#" class="mt-6 inline-flex items-center gap-2 text-[#F59E0B] text-sm font-extrabold hover:text-[#d88900] transition-colors">
                        Selengkapnya
                        <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- BERITA SECTION -->
    <section class="py-16 md:py-24 bg-[#F8FAFC]">
        <div class="max-w-[1240px] mx-auto px-6">
            <h2 class="text-3xl md:text-[38px] font-extrabold text-gray-900 text-center mb-12 md:mb-16 tracking-tight">Berita Terkini</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-10 lg:gap-14">
                <!-- Left Side: Berita Terkini -->
                <div>
                    <!-- Tabs -->
                    <div class="flex items-center gap-6 md:gap-8 mb-8 border-b border-gray-200/60">
                        <div class="relative pb-3 cursor-pointer">
                            <h3 class="text-[17px] md:text-xl font-bold text-gray-900">Berita Terkini</h3>
                            <div class="absolute bottom-0 left-0 w-full h-[3px] bg-[#990000]"></div>
                        </div>
                        <div class="relative pb-3 cursor-pointer group">
                            <h3 class="text-[17px] md:text-xl font-bold text-gray-400 group-hover:text-gray-600 transition-colors">Daftar Acara</h3>
                        </div>
                    </div>

                    <!-- Grid Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-7">
                        @for ($i = 0; $i < 4; $i++)
                        @php
                            $isGambar1 = $i % 2 == 0;
                            $img = $isGambar1 ? 'gambar1.png' : 'gambar2.png';
                            $title = $isGambar1 ? 'Selamat Hari Jadi Kabupaten Kediri ke-1222' : 'Selamat Hari Raya Idul Fitri 1447 H';
                            $desc = $isGambar1 ? 'Selamat Hari Jadi Kabupaten Kediri ke-1222 Mari bersama kita wujudkan Kabupaten...' : 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten Kediri mengucapkan...';
                            $dateNum = $isGambar1 ? '25' : '20';
                        @endphp
                        <div class="bg-white rounded-2xl shadow-[0_2px_15px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col group hover:shadow-[0_8px_25px_rgba(0,0,0,0.08)] transition-all">
                            <div class="relative h-[220px] md:h-[240px] overflow-hidden bg-gray-50">
                                <img src="{{ asset('images/berita-home/' . $img) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Berita">
                                <div class="absolute bottom-0 right-0 bg-[#990000] text-white px-5 py-3 rounded-tl-xl text-center min-w-[75px]">
                                    <p class="text-[26px] font-black leading-none">{{ $dateNum }}</p>
                                    <p class="text-[10px] font-extrabold mt-1 tracking-wide">Maret 2026</p>
                                </div>
                            </div>
                            <div class="p-5 md:p-6 flex-1 flex flex-col">
                                <h3 class="text-[15px] font-bold text-gray-900 leading-snug mb-2.5">{{ $title }}</h3>
                                <p class="text-[13px] text-gray-500 leading-relaxed line-clamp-2">{{ $desc }}</p>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>

                <!-- Right Side: Berita Terpopuler -->
                <div class="pt-2 lg:pt-0">
                    <div class="mb-8 border-b border-transparent">
                        <h3 class="text-[17px] md:text-xl font-bold text-gray-900 pb-3">Berita Terpopuler</h3>
                    </div>
                    
                    <div class="space-y-6">
                        @for ($i = 0; $i < 4; $i++)
                        <div class="flex gap-4 md:gap-5 group cursor-pointer">
                            <div class="shrink-0 w-[110px] md:w-[120px] h-[80px] md:h-[85px] rounded-xl overflow-hidden bg-gray-50 relative">
                                <img src="{{ asset('images/berita-home/gambar1.png') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="Terpopuler">
                            </div>
                            <div class="flex-1 min-w-0 flex flex-col justify-center">
                                <p class="text-[#B11217] text-[11px] font-extrabold mb-1">11 Juni 2025</p>
                                <h4 class="text-[13px] font-bold text-gray-900 leading-tight mb-1.5 group-hover:text-[#B11217] transition-colors line-clamp-2">Selamat Hari Raya Idul Fitri 1447 H</h4>
                                <p class="text-[11px] text-gray-500 line-clamp-1 mb-2">Segenap jajaran Dinas Koperasi dan Usaha Mikro...</p>
                                <a href="#" class="text-[#F58F00] text-[10px] font-bold flex items-center gap-1.5 hover:text-[#d88900] transition-colors">
                                    Selengkapnya 
                                    <i class="fas fa-arrow-right text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
        // --- CAROUSEL LOGIC ---
        let currentSlide = 1;
        const totalSlides = 3;
        let slideInterval;

        function showSlide(index) {
            document.querySelectorAll('.slider-dot').forEach((dot, idx) => {
                dot.classList.replace('opacity-100', 'opacity-40');
                if (idx + 1 === index) dot.classList.replace('opacity-40', 'opacity-100');
            });

            for (let i = 1; i <= totalSlides; i++) {
                const slide = document.getElementById(`slide-${i}`);
                if (slide) {
                    if (i === index) {
                        slide.classList.replace('opacity-0', 'opacity-100');
                        slide.classList.replace('z-0', 'z-10');
                    } else {
                        slide.classList.replace('opacity-100', 'opacity-0');
                        slide.classList.replace('z-10', 'z-0');
                    }
                }
            }
            currentSlide = index;
        }

        function nextSlide() {
            showSlide(currentSlide === totalSlides ? 1 : currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide === 1 ? totalSlides : currentSlide - 1);
        }

        function startSlide() {
            slideInterval = setInterval(nextSlide, 5000);
        }

        function stopSlide() {
            clearInterval(slideInterval);
        }

        document.getElementById('slider-next').addEventListener('click', () => { nextSlide(); stopSlide(); startSlide(); });
        document.getElementById('slider-prev').addEventListener('click', () => { prevSlide(); stopSlide(); startSlide(); });
        
        document.querySelectorAll('.slider-dot').forEach(dot => {
            dot.addEventListener('click', (e) => {
                showSlide(parseInt(e.target.getAttribute('data-slide')));
                stopSlide(); startSlide();
            });
        });

        startSlide();

        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('agenda-fullcalendar');
            const trainingItems = document.querySelectorAll('.agenda-training-item');
            const emptyStateEl = document.getElementById('agenda-empty-state');
            const trainingData = JSON.parse('{!! json_encode($upcomingTrainings, JSON_HEX_APOS) !!}');

            function filterTrainingByDate(selectedDate) {
                let visibleCount = 0;

                trainingItems.forEach((item) => {
                    const itemDate = item.getAttribute('data-date');
                    const isVisible = !selectedDate || itemDate === selectedDate;
                    item.classList.toggle('hidden', !isVisible);
                    if (isVisible) visibleCount += 1;
                });

                if (emptyStateEl) {
                    emptyStateEl.classList.toggle('hidden', visibleCount > 0);
                }
            }

            if (calendarEl && typeof FullCalendar !== 'undefined') {
                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    initialDate: '2026-04-01',
                    locale: 'id',
                    headerToolbar: {
                        left: 'prev',
                        center: 'title',
                        right: 'next'
                    },
                    buttonText: {
                        today: 'Hari ini',
                    },
                    fixedWeekCount: true,
                    dayMaxEventRows: false,
                    eventDisplay: 'none',
                    events: [
                        { title: 'Pelatihan UMKM', date: '2026-04-02' },
                        { title: 'Workshop Digital', date: '2026-04-10' },
                    ],
                    dateClick: function(info) {
                        document.querySelectorAll('#agenda-fullcalendar .fc-daygrid-day-number.agenda-date-selected')
                            .forEach((el) => el.classList.remove('agenda-date-selected'));
                        const clickedNumber = info.dayEl.querySelector('.fc-daygrid-day-number');
                        if (clickedNumber) clickedNumber.classList.add('agenda-date-selected');
                        filterTrainingByDate(info.dateStr);
                        console.log('Tanggal dipilih:', info.dateStr);
                        console.log('Pelatihan terkait:', trainingData.filter((item) => item.date === info.dateStr));
                    },
                });

                calendar.render();
                const defaultSelected = calendarEl.querySelector('.fc-day[data-date="2026-04-02"] .fc-daygrid-day-number');
                if (defaultSelected) defaultSelected.classList.add('agenda-date-selected');
            }

            filterTrainingByDate(null);

            // --- CHART.JS INITIALIZATION ---
            const chartData = {
                labels: ['Mikro', 'Menengah', 'Kecil'],
                datasets: [{
                    data: [55, 20, 25],
                    backgroundColor: ['#E5D80B', '#8B0000', '#F58F00'],
                    borderWidth: 0,
                    hoverOffset: 0 // Disable hover offset so it doesn't break SVG pointer alignment
                }]
            };

            const chartOptions = {
                cutout: '65%', // Matches the original visual thickness
                rotation: 210, // Rotate to match exact start point of original CSS conic-gradient (7 o'clock)
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    animateScale: true,
                    animateRotate: true
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const units = [230, 66, 88];
                                return ` ${context.label}: ${context.raw}% (${units[context.dataIndex]} Unit Usaha)`;
                            }
                        }
                    }
                }
            };

            // Desktop Chart
            const ctxDesktop = document.getElementById('skalaUmkmChart').getContext('2d');
            new Chart(ctxDesktop, {
                type: 'doughnut',
                data: chartData,
                options: chartOptions
            });

            // Mobile Chart
            const ctxMobile = document.getElementById('skalaUmkmChartMobile').getContext('2d');
            new Chart(ctxMobile, {
                type: 'doughnut',
                data: chartData,
                options: chartOptions
            });
        });

    </script>
@endpush
