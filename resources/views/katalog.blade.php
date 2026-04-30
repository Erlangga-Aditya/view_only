@extends('layouts.app')

@section('content')
    <div class="relative min-h-screen bg-[#FDFDFD]">
        <!-- Background Pattern -->
        <div class="absolute top-0 left-0 w-full h-{{ $isDetail ? '800px' : '600px' }} z-0">
            <img src="{{ asset('images/pelatihan/backround.png') }}" class="w-full h-full object-cover object-top" alt="Background">
        </div>

        @if(!$isDetail)
        <!-- ==================== LIST KATALOG ==================== -->
        <div class="relative z-10 max-w-[1200px] mx-auto px-6 pt-32 pb-20">
            
            <!-- HEADER TEXT -->
            <div class="text-center mb-12">
                <h1 class="text-[32px] md:text-[40px] font-bold text-[#A4161A] mb-4">Produk Unggulan UMKM</h1>
                <p class="text-gray-500 text-[14px] md:text-[15px] max-w-[800px] mx-auto font-medium leading-relaxed">
                    Jelajahi berbagai produk unggulan UMKM dengan kualitas terbaik dari berbagai kategori. Temukan produk yang sesuai dengan kebutuhan Anda dan dukung perkembangan usaha lokal
                </p>
            </div>

            <!-- FILTER & SEARCH -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
                <!-- Pills -->
                <div class="flex items-center bg-[#F3F4F6] rounded-full p-1.5 shadow-[0_2px_10px_rgba(0,0,0,0.05)] w-full md:w-auto overflow-x-auto border border-white/50">
                    <button class="px-6 py-2 rounded-full bg-white text-gray-800 font-bold text-[13px] shadow-sm whitespace-nowrap">Semua</button>
                    <button class="px-6 py-2 rounded-full text-gray-500 font-semibold text-[13px] hover:text-gray-800 transition-colors whitespace-nowrap">Makanan & Minuman</button>
                    <button class="px-6 py-2 rounded-full text-gray-500 font-semibold text-[13px] hover:text-gray-800 transition-colors whitespace-nowrap">Fashion</button>
                    <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-600 ml-1 shadow-sm shrink-0">
                        <i class="fas fa-chevron-right text-[11px]"></i>
                    </button>
                </div>
                
                <!-- Search -->
                <div class="relative w-full md:w-[350px]">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" class="w-full pl-12 pr-5 py-3 rounded-full bg-white shadow-[0_2px_10px_rgba(0,0,0,0.05)] focus:outline-none focus:ring-1 focus:ring-[#A4161A] border-none text-[13px] text-gray-700 placeholder-gray-400" placeholder="Cari Produk">
                </div>
            </div>

            <!-- CARDS GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @php
                    $products = [
                        [
                            'title' => 'Sambel Pecel - FISU',
                            'price' => 'Rp. 25.000',
                            'location' => 'Pare',
                            'category' => 'Makanan & Minuman',
                            'image' => 'sambelPecel.png'
                        ],
                        [
                            'title' => 'Dubai Chocolate - D’bites',
                            'price' => 'Rp. 35.000',
                            'location' => 'Kandat',
                            'category' => 'Makanan & Minuman',
                            'image' => 'Dubai Chocolate - D’bites.png'
                        ],
                        [
                            'title' => 'Aksesoris Gelang - Pare Ethnic',
                            'price' => 'Rp. 15.000',
                            'location' => 'Pare',
                            'category' => 'Kerajinan Tangan',
                            'image' => 'aksesoris gelang.png'
                        ],
                        [
                            'title' => 'Tas Rajut - Lanang Rajut',
                            'price' => 'Rp. 47.000',
                            'location' => 'Puncu',
                            'category' => 'Fashion',
                            'image' => 'tasrajut.png'
                        ]
                    ];
                    // Duplicate to make 12 items (3 rows)
                    $productsList = array_merge($products, $products, $products);
                @endphp

                @foreach ($productsList as $item)
                <a href="{{ route('katalog.detail') }}" class="block bg-white rounded-[24px] overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.06)] flex flex-col group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                    <!-- Image -->
                    <div class="relative h-[220px] w-full overflow-hidden bg-gray-50">
                        <img src="{{ asset('images/' . $item['image']) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item['title'] }}">
                        
                        <!-- Top Right Badge -->
                        <div class="absolute top-4 right-4 bg-[#A4161A] text-white text-[9px] font-extrabold px-3 py-1.5 rounded-full uppercase tracking-wider shadow-sm">
                            {{ $item['category'] }}
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-5 flex flex-col flex-1">
                        <!-- Title -->
                        <h3 class="text-[14px] font-extrabold text-gray-900 leading-tight mb-2 line-clamp-2">
                            {{ $item['title'] }}
                        </h3>
                        
                        <!-- Price -->
                        <p class="text-[#A4161A] text-[16px] font-black mb-4">
                            {{ $item['price'] }}
                        </p>
                        
                        <!-- Location -->
                        <div class="mt-auto flex items-center gap-1.5 text-gray-500 text-[11px] font-semibold">
                            <i class="fas fa-map-marker-alt text-gray-400"></i>
                            <span>{{ $item['location'] }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        @else
        <!-- ==================== DETAIL KATALOG ==================== -->
        <div class="relative z-10 max-w-[1000px] mx-auto px-6 pt-32 pb-12">
            
            <!-- BREADCRUMB -->
            <div class="flex items-center gap-3 mb-6 pl-2">
                <a href="{{ route('katalog') }}" class="text-gray-500 hover:text-gray-800 font-medium text-[13px] flex items-center gap-2 transition-colors">
                    Kembali
                    <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
                <div class="bg-[#A4161A] text-white text-[12px] font-bold px-4 py-1 rounded-full shadow-sm">
                    Detail Produk
                </div>
            </div>

            <!-- DETAIL CARD -->
            <div class="bg-white rounded-[32px] shadow-[0_10px_40px_rgba(0,0,0,0.06)] flex flex-col md:flex-row p-6 md:p-8 gap-8 lg:gap-10 border border-gray-50">
                
                <!-- Left: Image Gallery -->
                <div class="md:w-[45%] flex flex-col gap-4">
                    <!-- Main Image -->
                    <div class="bg-gray-100 rounded-[28px] relative overflow-hidden aspect-square">
                        <img src="{{ asset('images/sambelPecel.png') }}" class="w-full h-full object-cover" alt="Sambel Pecel">
                        
                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4 bg-[#A4161A] text-white text-[11px] font-extrabold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-md">
                            Makanan & Minuman
                        </div>
                        
                        <!-- Fullscreen Icon -->
                        <button class="absolute bottom-4 left-4 w-9 h-9 bg-white/90 rounded-xl text-gray-700 flex items-center justify-center hover:bg-white shadow-sm transition-colors">
                            <i class="fas fa-expand text-[13px]"></i>
                        </button>
                    </div>
                    
                    <!-- Thumbnails -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-gray-100 rounded-[20px] overflow-hidden aspect-square border-[3px] border-[#F58F00] cursor-pointer">
                            <img src="{{ asset('images/sambelPecel.png') }}" class="w-full h-full object-cover" alt="Thumb 1">
                        </div>
                        <div class="bg-gray-100 rounded-[20px] overflow-hidden aspect-square border border-gray-100 cursor-pointer hover:border-[#F58F00] transition-colors">
                            <img src="{{ asset('images/specel2.png') }}" class="w-full h-full object-cover" alt="Thumb 2">
                        </div>
                        <div class="bg-gray-100 rounded-[20px] overflow-hidden aspect-square border border-gray-100 cursor-pointer hover:border-[#F58F00] transition-colors">
                            <img src="{{ asset('images/specel3.png') }}" class="w-full h-full object-cover" alt="Thumb 3">
                        </div>
                    </div>
                </div>

                <!-- Right: Content -->
                <div class="md:w-[55%] flex flex-col justify-center py-2">
                    <h1 class="text-[32px] md:text-[38px] font-black text-gray-900 mb-6 leading-tight tracking-tight">
                        Sambel Pecel
                    </h1>
                    
                    <!-- Store and Price Row -->
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-[#F58F00] text-white flex items-center justify-center shadow-sm">
                                <i class="fas fa-store text-lg"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[16px] font-extrabold text-gray-900 leading-tight">Fisu</span>
                                <div class="flex items-center gap-1.5 text-gray-500 text-[12px] font-bold mt-0.5">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Pare</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-[#A4161A] text-[28px] md:text-[32px] font-black leading-none">
                            Rp. 25.000
                        </div>
                    </div>
                    
                    <hr class="border-gray-200 mb-6">
                    
                    <h4 class="text-gray-900 font-extrabold text-[15px] mb-3">Deskripsi</h4>
                    <p class="text-[#6B7280] text-[13px] leading-relaxed mb-8 font-medium text-justify">
                        Rasakan sensasi klasik pecel dengan sentuhan modern dari Sambel Pecel Fisu. Kami menggunakan bahan-bahan terbaik yang diproses secara higienis untuk menghasilkan sambel pecel yang lezat dan aman dikonsumsi. Dikemas secara praktis agar mudah dibawa dan disimpan. Sambel Pecel Fisu, pilihan tepat untuk Anda yang merindukan cita rasa kampung halaman. Tersedia 2 varian rasa pedas sedang dan pedas. Untuk kemasan ready 250 gram serta 500 gram.
                    </p>
                    
                    <hr class="border-gray-200 mb-6 mt-auto">
                    
                    <!-- Social Links -->
                    <div class="flex flex-wrap gap-3 mb-8">
                        <a href="#" class="bg-gray-100 hover:bg-gray-200 transition-colors px-5 py-2.5 rounded-full text-gray-600 text-[12px] font-bold flex items-center gap-2">
                            <i class="fas fa-shopping-bag"></i> @sambel.pecel
                        </a>
                        <a href="#" class="bg-gray-100 hover:bg-gray-200 transition-colors px-5 py-2.5 rounded-full text-gray-600 text-[12px] font-bold flex items-center gap-2">
                            <i class="fab fa-instagram"></i> @sambel.pecel
                        </a>
                        <a href="#" class="bg-gray-100 hover:bg-gray-200 transition-colors px-5 py-2.5 rounded-full text-gray-600 text-[12px] font-bold flex items-center gap-2">
                            <i class="fab fa-whatsapp"></i> @sambel.pecel
                        </a>
                    </div>
                    
                    <!-- Action Button -->
                    <div class="flex justify-start md:justify-end">
                        <button class="w-full sm:w-auto bg-[#F97316] hover:bg-[#EA580C] text-white font-extrabold text-[15px] px-10 py-3.5 rounded-full transition-colors shadow-[0_4px_15px_rgba(249,115,22,0.3)]">
                            Hubungi UMKM
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- REKOMENDASI PRODUK SECTION -->
        <div class="relative z-10 max-w-[1000px] mx-auto px-6 pb-20">
            <h2 class="text-[22px] md:text-[26px] font-black text-gray-900 mb-6">Rekomendasi Produk</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @php
                    $rekomendasi = [
                        [
                            'title' => 'Sambel Pecel - FISU',
                            'price' => 'Rp. 25.000',
                            'location' => 'Pare',
                            'category' => 'Makanan & Minuman',
                            'image' => 'sambelPecel.png'
                        ],
                        [
                            'title' => 'Dubai Chocolate - D’bites',
                            'price' => 'Rp. 35.000',
                            'location' => 'Kandat',
                            'category' => 'Makanan & Minuman',
                            'image' => 'Dubai Chocolate - D’bites.png'
                        ],
                        [
                            'title' => 'Aksesoris Gelang - Pare Ethnic',
                            'price' => 'Rp. 15.000',
                            'location' => 'Pare',
                            'category' => 'Kerajinan Tangan',
                            'image' => 'aksesoris gelang.png'
                        ],
                        [
                            'title' => 'Tas Rajut - Lanang Rajut',
                            'price' => 'Rp. 47.000',
                            'location' => 'Puncu',
                            'category' => 'Fashion',
                            'image' => 'tasrajut.png'
                        ]
                    ];
                @endphp

                @foreach ($rekomendasi as $item)
                <a href="{{ route('katalog.detail') }}" class="block bg-white rounded-[24px] overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.06)] flex flex-col group hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                    <!-- Image -->
                    <div class="relative h-[180px] w-full overflow-hidden bg-gray-50">
                        <img src="{{ asset('images/' . $item['image']) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item['title'] }}">
                        
                        <!-- Badge -->
                        <div class="absolute top-3 right-3 bg-[#A4161A] text-white text-[8px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider shadow-sm">
                            {{ $item['category'] }}
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-4 flex flex-col flex-1">
                        <h3 class="text-[13px] font-extrabold text-gray-900 leading-tight mb-2 line-clamp-2">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-[#A4161A] text-[15px] font-black mb-3">
                            {{ $item['price'] }}
                        </p>
                        <div class="mt-auto flex items-center gap-1.5 text-gray-500 text-[10px] font-semibold">
                            <i class="fas fa-map-marker-alt text-gray-400"></i>
                            <span>{{ $item['location'] }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
@endsection
