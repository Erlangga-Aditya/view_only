@extends('layouts.app')

@section('content')
    <div class="relative min-h-screen bg-[#FDFDFD]">
        <!-- Background Pattern (Shared) -->
        <div class="absolute top-0 left-0 w-full h-{{ $isDetail ? '800px' : '600px' }} z-0">
            <img src="{{ asset('images/pelatihan/backround.png') }}" class="w-full h-full object-cover object-top" alt="Background">
        </div>

        @if(!$isDetail)
        <!-- ==================== LIST PELATIHAN ==================== -->
        <div class="relative z-10 max-w-[1200px] mx-auto px-6 pt-32 pb-20">
            
            <!-- HEADER TEXT -->
            <div class="text-center mb-12">
                <h1 class="text-[32px] md:text-[40px] font-bold text-[#A4161A] mb-4">Agenda Pelatihan</h1>
                <p class="text-gray-500 text-[14px] md:text-[15px] max-w-[700px] mx-auto font-medium leading-relaxed">
                    Tingkatkan kemampuan bisnis Anda melalui berbagai pelatihan pilihan. Yuk, temukan pelatihan yang sesuai dengan kebutuhan usaha Anda di sini!
                </p>
            </div>

            <!-- FILTER & SEARCH -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
                <!-- Pills -->
                <div class="flex items-center bg-[#F3F4F6] rounded-full p-1.5 shadow-[0_2px_10px_rgba(0,0,0,0.05)] w-full md:w-auto overflow-x-auto border border-white/50">
                    <button class="px-6 py-2 rounded-full bg-white text-gray-800 font-bold text-[13px] shadow-sm">Semua</button>
                    <button class="px-6 py-2 rounded-full text-gray-500 font-semibold text-[13px] hover:text-gray-800 transition-colors">Dasar</button>
                    <button class="px-6 py-2 rounded-full text-gray-500 font-semibold text-[13px] hover:text-gray-800 transition-colors">Lanjutan</button>
                    <button class="px-6 py-2 rounded-full text-gray-500 font-semibold text-[13px] hover:text-gray-800 transition-colors">Fasilitas</button>
                    <button class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-600 ml-1 shadow-sm">
                        <i class="fas fa-chevron-right text-[11px]"></i>
                    </button>
                </div>
                
                <!-- Search -->
                <div class="relative w-full md:w-[350px]">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" class="w-full pl-12 pr-5 py-3 rounded-full bg-white shadow-[0_2px_10px_rgba(0,0,0,0.05)] focus:outline-none focus:ring-1 focus:ring-[#A4161A] border-none text-[13px] text-gray-700 placeholder-gray-400" placeholder="Cari Pelatihan">
                </div>
            </div>

            <!-- CARDS GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @for ($i = 0; $i < 6; $i++)
                @php
                    $isDasar = $i % 2 == 0;
                    $status = $i % 3 == 0 ? 'DIBUKA' : 'SEGERA';
                    $statusColor = $status == 'DIBUKA' ? 'bg-[#A4161A]' : 'bg-[#F97316]';
                    $level = $isDasar ? 'DASAR' : 'LANJUTAN';
                    $title = $isDasar ? 'Pelatihan Dasar Olahan' : 'Pelatihan Manajemen Keuangan UMKM';
                    $desc = $isDasar ? 'Pelatihan dasar pengolahan khusus wirausaha baru' : 'Pengelolaan keuangan sederhana untuk usaha kecil';
                    $quota = $isDasar ? '45/50' : '0/50';
                    $category = $isDasar ? 'OLAHAN' : 'KEUANGAN';
                    $imgNumber = ($i % 3) + 1;
                    $img = "gambar{$imgNumber}.png";
                @endphp
                
                <div class="bg-white rounded-[24px] overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.08)] flex flex-col group">
                    <!-- Image -->
                    <div class="relative h-[200px] w-full">
                        <img src="{{ asset('images/pelatihan/' . $img) }}" class="w-full h-full object-cover" alt="Pelatihan">
                        
                        <!-- Top Right Badge -->
                        <div class="absolute top-4 right-4 {{ $statusColor }} text-white text-[9px] font-extrabold px-3 py-1.5 rounded-full uppercase tracking-wider">
                            {{ $status }}
                        </div>
                        
                        <!-- Bottom Left Badge -->
                        <div class="absolute bottom-4 left-4 bg-[#E5E7EB] text-gray-700 text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">
                            {{ $level }}
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6 flex flex-col flex-1">
                        <!-- Title & Quota -->
                        <div class="flex justify-between items-start mb-1 gap-2">
                            <h3 class="text-[15px] font-extrabold text-gray-900 leading-tight">{{ $title }}</h3>
                            <span class="shrink-0 bg-[#A4161A] text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full">{{ $quota }}</span>
                        </div>
                        
                        <!-- Description -->
                        <p class="text-[#9CA3AF] text-[11px] mb-6 line-clamp-1">{{ $desc }}</p>
                        
                        <!-- Info Box -->
                        <div class="bg-[#F3F4F6] rounded-xl p-4 mb-6">
                            <div class="grid grid-cols-2 gap-y-3 gap-x-2 text-[11px] font-semibold text-[#6B7280]">
                                <div class="flex items-center gap-2">
                                    <i class="far fa-calendar-alt text-gray-900 w-3 text-center"></i>
                                    <span>25 Okt 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="far fa-clock text-gray-900 w-3 text-center"></i>
                                    <span>13:00 PM</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-gray-900 w-3 text-center"></i>
                                    <span class="truncate">Aula Diskop UMKM</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="bg-[#E5E7EB] text-gray-600 text-[9px] font-extrabold px-2 py-0.5 rounded-md uppercase tracking-wider">{{ $category }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Button -->
                        <div class="mt-auto">
                            <a href="{{ route('pelatihan.detail') }}" class="block w-full bg-[#990000] hover:bg-[#8B0000] text-white text-center font-bold text-[13px] py-3 rounded-full transition-colors">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                
                @endfor
            </div>
        </div>

        @else
        <!-- ==================== DETAIL PELATIHAN ==================== -->
        <div class="relative z-10 max-w-[1000px] mx-auto px-6 pt-32 pb-20">
            
            <!-- BREADCRUMB -->
            <div class="flex items-center gap-3 mb-6 pl-2">
                <a href="{{ route('pelatihan') }}" class="text-gray-500 hover:text-gray-800 font-medium text-[13px] flex items-center gap-2 transition-colors">
                    Kembali
                    <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
                <div class="bg-[#A4161A] text-white text-[12px] font-bold px-4 py-1 rounded-full shadow-sm">
                    Detail Pelatihan
                </div>
            </div>

            <!-- DETAIL CARD -->
            <div class="bg-white rounded-[28px] shadow-[0_10px_40px_rgba(0,0,0,0.08)] flex flex-col md:flex-row overflow-hidden border border-gray-50">
                
                <!-- Left: Red Background & Image -->
                <div class="md:w-[42%] bg-[#A4161A] p-6 relative flex flex-col justify-center">
                    <div class="relative w-full aspect-square md:aspect-[4/5] rounded-[20px] overflow-hidden shadow-inner">
                        <img src="{{ asset('images/pelatihan/gambar1.png') }}" class="w-full h-full object-cover" alt="Pelatihan Dasar Olahan">
                        
                        <!-- Top Right Badge -->
                        <div class="absolute top-4 right-4 bg-[#8B0000] text-white text-[11px] font-extrabold px-4 py-1.5 rounded-full uppercase tracking-widest shadow-md">
                            DIBUKA
                        </div>
                        
                        <!-- Bottom Left Badge -->
                        <div class="absolute bottom-0 left-0 bg-[#F97316] text-white text-[15px] font-extrabold px-6 py-2.5 rounded-tr-[16px] rounded-bl-[20px] uppercase tracking-wider shadow-lg">
                            DASAR
                        </div>
                    </div>
                </div>

                <!-- Right: Content -->
                <div class="md:w-[58%] p-8 lg:p-10 flex flex-col">
                    
                    <h1 class="text-[26px] lg:text-[32px] font-extrabold text-gray-900 mb-4 leading-tight tracking-tight">
                        Pelatihan Dasar Olahan
                    </h1>
                    
                    <p class="text-[#6B7280] text-[13px] leading-relaxed mb-8 font-medium pr-4">
                        Pelatihan Dasar Olahan ini dirancang untuk membantu pelaku UMKM dan masyarakat umum dalam mengembangkan keterampilan dasar pengolahan produk makanan yang berkualitas dan bernilai jual.
                    </p>
                    
                    <hr class="border-gray-200 mb-8">
                    
                    <!-- Schedule Info -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6 mb-8">
                        <!-- Column 1 -->
                        <div class="flex flex-col gap-6">
                            <div>
                                <h4 class="text-[#A4161A] font-bold text-[14px] mb-2 tracking-wide">Jadwal Pendaftaran</h4>
                                <div class="flex items-center gap-2.5 text-gray-700 font-semibold text-[14px]">
                                    <i class="far fa-calendar-alt text-gray-900 w-4 text-center"></i>
                                    <span>18 - 29 Oktober 2026</span>
                                </div>
                            </div>
                            <div>
                                <h4 class="text-[#A4161A] font-bold text-[14px] mb-2 tracking-wide">Jadwal Pelaksanaan</h4>
                                <div class="flex items-center gap-2.5 text-gray-700 font-semibold text-[14px]">
                                    <i class="far fa-calendar-alt text-gray-900 w-4 text-center"></i>
                                    <span>30 Oktober 2026</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Column 2 -->
                        <div class="flex flex-col gap-4 sm:pt-7">
                            <div class="flex items-center gap-3 text-gray-700 font-semibold text-[14px]">
                                <i class="far fa-clock text-gray-900 w-4 text-center"></i>
                                <span>13:00 PM</span>
                            </div>
                            <div class="flex items-center gap-3 text-gray-700 font-semibold text-[14px]">
                                <i class="fas fa-map-marker-alt text-gray-900 w-4 text-center"></i>
                                <span class="truncate">Aula Diskop UMKM</span>
                            </div>
                            <div class="mt-1">
                                <span class="bg-[#E5E7EB] text-gray-600 font-bold px-5 py-1.5 rounded-full text-[11px] uppercase tracking-wider inline-block">
                                    KEMASAN
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="border-gray-200 mb-6 mt-auto">
                    
                    <!-- Action Area -->
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-6">
                        <!-- Kuota -->
                        <div class="flex items-center gap-3 w-full sm:w-auto">
                            <div class="w-10 h-10 rounded-full bg-[#A4161A] text-white flex items-center justify-center font-extrabold text-[14px] shadow-sm">
                                30
                            </div>
                            <span class="text-[13px] font-bold text-gray-800">Kuota Tersisa</span>
                        </div>
                        
                        <!-- Button -->
                        <button class="w-full sm:w-auto bg-[#A4161A] hover:bg-[#8B0000] text-white font-extrabold text-[14px] px-8 py-3 rounded-full transition-colors shadow-[0_4px_15px_rgba(164,22,26,0.3)]">
                            Daftar Sekarang
                        </button>
                    </div>

                </div>
            </div>
            
        </div>
        @endif
    </div>
@endsection
