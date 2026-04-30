@extends('layouts.app')

@section('content')
    <div class="relative min-h-screen bg-[#FDFDFD]">
        <!-- Background Pattern -->
        <div class="absolute top-0 left-0 w-full h-[480px] z-0">
            <img src="{{ asset('images/pelatihan/backround.png') }}" class="w-full h-full object-cover object-top" alt="Background">
        </div>

        <div class="relative z-10 max-w-[1200px] mx-auto px-6 pt-32 pb-20">
            
            <!-- HEADER TEXT -->
            <div class="text-center mb-8">
                <h1 class="text-[32px] md:text-[40px] font-bold text-[#A4161A] mb-3">Berita & Info</h1>
                <p class="text-gray-500 text-[14px] md:text-[15px] max-w-[700px] mx-auto font-medium leading-relaxed">
                    Temukan berbagai berita dan informasi terbaru seputar UMKM di sini. Isinya update penting,<br>
                    perkembangan terbaru, dan hal-hal yang bisa bantu kamu tetap mengikuti tren dan peluang yang ada
                </p>
            </div>

            <!-- SEARCH BAR -->
            <div class="flex justify-center mb-14">
                <div class="relative w-full max-w-[620px]">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" class="w-full pl-12 pr-5 py-3.5 rounded-full bg-white shadow-[0_2px_15px_rgba(0,0,0,0.07)] focus:outline-none focus:ring-1 focus:ring-[#A4161A] border border-gray-100 text-[14px] text-gray-700 placeholder-gray-400" placeholder="Cari Pelatihan">
                </div>
            </div>

            <!-- CONTENT SPLIT -->
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-10 lg:gap-12">
                
                <!-- Left: Main News -->
                <div>
                    <!-- Tabs -->
                    <div class="flex items-center gap-8 border-b-2 border-gray-200 mb-8">
                        <button class="pb-3 -mb-[2px] border-b-[3px] border-gray-900 text-gray-900 font-extrabold text-[17px]">
                            Berita Terkini
                        </button>
                        <button class="pb-3 -mb-[2px] border-b-[3px] border-transparent text-gray-400 hover:text-gray-600 font-semibold text-[17px] transition-colors">
                            Daftar Acara
                        </button>
                    </div>

                    <!-- Cards Grid 2 columns -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @php
                            $mainNews = [
                                [
                                    'title' => 'Selamat Hari Raya Idul Fitri 1447 H',
                                    'date_day' => '20',
                                    'date_month' => 'Maret 2026',
                                    'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten Kediri mengucapkan...',
                                    'image' => 'gambar2.png'
                                ],
                                [
                                    'title' => 'Selamat Hari Jadi Kabupaten Kediri ke-1222',
                                    'date_day' => '25',
                                    'date_month' => 'Maret 2026',
                                    'desc' => 'Selamat Hari Jadi Kabupaten Kediri ke-1222 Mari bersama kita wujudkan Kabupaten...',
                                    'image' => 'gambar1.png'
                                ],
                                [
                                    'title' => 'Selamat Hari Raya Idul Fitri 1447 H',
                                    'date_day' => '20',
                                    'date_month' => 'Maret 2026',
                                    'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten Kediri mengucapkan mohon maaf lahir dan batin...',
                                    'image' => 'gambar2.png'
                                ],
                                [
                                    'title' => 'Selamat Hari Jadi Kabupaten Kediri ke-1222',
                                    'date_day' => '25',
                                    'date_month' => 'Maret 2026',
                                    'desc' => 'Selamat Hari Jadi Kabupaten Kediri ke-1222 Mari bersama kita wujudkan Kabupaten Kediri Berbudaya...',
                                    'image' => 'gambar1.png'
                                ]
                            ];
                        @endphp

                        @foreach($mainNews as $news)
                        <div class="bg-white rounded-[20px] shadow-[0_2px_20px_rgba(0,0,0,0.07)] overflow-hidden border border-gray-100 flex flex-col group cursor-pointer hover:shadow-[0_6px_30px_rgba(0,0,0,0.1)] transition-all duration-300 hover:-translate-y-0.5">
                            <!-- Image Container -->
                            <div class="relative overflow-hidden bg-gray-100" style="height: 260px;">
                                <img src="{{ asset('images/berita-home/' . $news['image']) }}" 
                                     class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-500" 
                                     alt="{{ $news['title'] }}">
                                
                                <!-- Date Badge — bottom-right, rounded top-left only -->
                                <div class="absolute bottom-0 right-0 bg-[#A4161A] text-white flex flex-col items-center justify-center shadow-lg"
                                     style="min-width: 85px; padding: 10px 14px; border-top-left-radius: 18px;">
                                    <span class="text-[30px] font-black leading-none">{{ $news['date_day'] }}</span>
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider whitespace-nowrap mt-0.5">{{ $news['date_month'] }}</span>
                                </div>
                            </div>

                            <!-- Text Content -->
                            <div class="px-5 pt-4 pb-5 flex flex-col flex-1 bg-white">
                                <h3 class="text-[14px] font-extrabold text-gray-900 mb-2 leading-snug line-clamp-2">
                                    {{ $news['title'] }}
                                </h3>
                                <p class="text-gray-500 text-[12px] font-medium leading-relaxed line-clamp-2">
                                    {{ $news['desc'] }}
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Berita Terpopuler -->
                <div>
                    <div class="mb-8">
                        <h2 class="text-gray-900 font-extrabold text-[17px] pb-3 border-b-2 border-gray-200">
                            Berita Terpopuler
                        </h2>
                    </div>

                    <div class="flex flex-col gap-4">
                        @php
                            $popular = [
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                                ['img' => 'gambar2.png', 'date' => '11 Juni 2025', 'title' => 'Selamat Hari Raya Idul Fitri 1447 H', 'desc' => 'Segenap jajaran Dinas Koperasi dan Usaha Mikro Kabupaten...'],
                            ];
                        @endphp

                        @foreach($popular as $item)
                        <div class="flex gap-3 group cursor-pointer py-1 hover:bg-gray-50 px-2 -mx-2 rounded-xl transition-colors">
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
                                <a href="#" class="text-[#F58F00] text-[11px] font-extrabold flex items-center gap-1">
                                    Selengkapnya <i class="fas fa-arrow-right text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- Pagination -->
            <div class="flex justify-center items-center gap-2 mt-16 pt-10 border-t border-gray-100">
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-chevron-left text-[11px]"></i>
                </button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg bg-[#FEE2E2] border border-[#FECACA] text-[#A4161A] font-bold text-[13px]">1</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 font-semibold text-[13px] hover:bg-gray-50 transition-colors">2</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 font-semibold text-[13px] hover:bg-gray-50 transition-colors hidden sm:flex">3</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 font-semibold text-[13px] hover:bg-gray-50 transition-colors hidden sm:flex">4</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 font-semibold text-[13px] hover:bg-gray-50 transition-colors hidden sm:flex">5</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 font-semibold text-[13px] hover:bg-gray-50 transition-colors hidden sm:flex">6</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 font-semibold text-[13px] hover:bg-gray-50 transition-colors hidden sm:flex">7</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 font-semibold text-[13px] hover:bg-gray-50 transition-colors">8</button>
                <button class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-chevron-right text-[11px]"></i>
                </button>
            </div>

        </div>
    </div>
@endsection
