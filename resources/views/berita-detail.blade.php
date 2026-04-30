@extends('layouts.app')

@section('content')
    <div class="relative min-h-screen bg-[#FDFDFD]">
        <!-- Background Pattern -->
        <div class="absolute top-0 left-0 w-full h-[400px] z-0">
            <img src="{{ asset('images/pelatihan/backround.png') }}" class="w-full h-full object-cover object-top" alt="Background">
        </div>

        <div class="relative z-10 max-w-[1200px] mx-auto px-6 pt-28 pb-20">

            <!-- BREADCRUMB -->
            <div class="flex items-center gap-3 mb-6">
                <a href="{{ route('berita') }}" class="text-gray-500 hover:text-gray-800 font-medium text-[13px] transition-colors">
                    Kembali
                </a>
                <i class="fas fa-chevron-right text-[10px] text-gray-400"></i>
                <div class="bg-[#A4161A] text-white text-[12px] font-bold px-4 py-1 rounded-full shadow-sm">
                    Detail Berita
                </div>
            </div>

            <!-- TWO COLUMN LAYOUT -->
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-10">

                <!-- LEFT: Article Content -->
                <div>
                    <!-- Hero Image with Overlay -->
                    <div class="relative rounded-[24px] overflow-hidden mb-8 shadow-[0_8px_40px_rgba(0,0,0,0.12)]" style="height: 420px;">
                        <img src="{{ asset('images/berita-home/gambar1.png') }}" 
                             class="w-full h-full object-cover" 
                             alt="Workshop Level Up Komoditas Nanas Kediri">

                        <!-- Dark gradient overlay at bottom -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

                        <!-- Text on top of image -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 pb-7">
                            <span class="inline-block text-white text-[11px] font-bold mb-2 tracking-wide opacity-90">
                                "Program Hilirasi Nanas Kabupaten Kediri!"
                            </span>
                            <h2 class="text-[28px] md:text-[34px] font-black leading-tight"
                                style="color: #FFD700; text-shadow: 1px 2px 8px rgba(0,0,0,0.5);">
                                Workshop Level Up<br>Komoditas Nanas<br>Kediri
                            </h2>
                        </div>
                    </div>

                    <!-- Article Title -->
                    <h1 class="text-[22px] md:text-[26px] font-extrabold text-[#A4161A] mb-4 leading-snug">
                        Workshop Online dengan tema "Level Up Komoditas Nanas Kediri"
                    </h1>

                    <!-- Meta Info -->
                    <div class="flex flex-wrap items-center gap-4 text-[12px] text-gray-500 font-semibold mb-6 pb-6 border-b border-gray-100">
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-user text-gray-400"></i>
                            <span>Admin</span>
                        </div>
                        <span class="text-gray-200">|</span>
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-calendar-alt text-gray-400"></i>
                            <span>14 Apr 2026</span>
                        </div>
                        <span class="text-gray-200">|</span>
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-tag text-gray-400"></i>
                            <span>UMKM</span>
                        </div>
                    </div>

                    <!-- Article Body -->
                    <div class="prose max-w-none text-gray-600 text-[14px] leading-[1.9] font-medium space-y-4">
                        <p>
                            Workshop Online dengan tema "Level Up Komoditas Nanas Kediri" merupakan wujud komitmen pemerintah daerah dalam mendorong peningkatan nilai tambah dan daya saing produk unggulan lokal. Melalui kegiatan ini, para pelaku usaha, petani, UMKM, dan masyarakat umum akan mendapatkan wawasan strategis mengenai pengembangan budidaya, inovasi produk olahan, pengemasan, hingga strategi pemasaran digital untuk memperluas akses pasar.
                        </p>
                        <p>
                            Sebagai salah satu komoditas potensial di wilayah Kediri, nanas memiliki peluang besar untuk dikembangkan menjadi produk bernilai ekonomi tinggi. Workshop ini diharapkan mampu menjadi ruang belajar dan kolaborasi, sehingga komoditas nanas Kediri dapat naik kelas, berdaya saing, serta berkontribusi nyata terhadap peningkatan kesejahteraan masyarakat dan pertumbuhan ekonomi daerah. Mari bersama kita dukung transformasi komoditas lokal menuju pasar yang lebih luas dan berkelanjutan.
                        </p>
                    </div>

                    <!-- Share Section -->
                    <div class="mt-10 pt-6 border-t border-gray-100">
                        <p class="text-gray-800 font-extrabold text-[15px] mb-4">Bagikan</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="#" class="flex items-center gap-2 bg-[#E1306C] hover:bg-[#c1145a] text-white text-[12px] font-bold px-5 py-2.5 rounded-full transition-colors shadow-sm">
                                <i class="fab fa-instagram text-[14px]"></i>
                                Instagram
                            </a>
                            <a href="#" class="flex items-center gap-2 bg-[#1877F2] hover:bg-[#0d65d8] text-white text-[12px] font-bold px-5 py-2.5 rounded-full transition-colors shadow-sm">
                                <i class="fab fa-facebook-f text-[14px]"></i>
                                Facebook
                            </a>
                            <a href="#" class="flex items-center gap-2 bg-black hover:bg-gray-800 text-white text-[12px] font-bold px-5 py-2.5 rounded-full transition-colors shadow-sm">
                                <i class="fab fa-x-twitter text-[14px]"></i>
                                X
                            </a>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Berita Terpopuler -->
                <div>
                    <h2 class="text-gray-900 font-extrabold text-[17px] pb-3 mb-6 border-b-2 border-gray-200">
                        Berita Terpopuler
                    </h2>

                    <div class="flex flex-col gap-4">
                        @php
                            $popular = [
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                            ];
                        @endphp

                        @foreach($popular as $item)
                        <a href="{{ route('berita.detail') }}" class="flex gap-3 group cursor-pointer hover:bg-gray-50 p-2 -mx-2 rounded-xl transition-colors">
                            <!-- Thumbnail -->
                            <div class="w-[90px] h-[64px] rounded-[12px] overflow-hidden shrink-0 bg-gray-100">
                                <img src="{{ asset('images/berita-home/' . $item['img']) }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" 
                                     alt="Terpopuler">
                            </div>
                            <!-- Text -->
                            <div class="flex flex-col flex-1 justify-center">
                                <span class="text-[#A4161A] text-[11px] font-extrabold mb-0.5">{{ $item['date'] }}</span>
                                <h4 class="text-[12px] font-bold text-gray-900 leading-snug line-clamp-2 group-hover:text-[#A4161A] transition-colors mb-1">
                                    {{ $item['title'] }}
                                </h4>
                                <p class="text-gray-400 text-[11px] line-clamp-1 font-medium mb-1">{{ $item['desc'] }}</p>
                                <span class="text-[#F58F00] text-[11px] font-extrabold flex items-center gap-1">
                                    Selengkapnya <i class="fas fa-arrow-right text-[9px]"></i>
                                </span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
