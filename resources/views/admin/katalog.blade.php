@extends('layouts.admin-master')

@section('title', 'Katalog Produk - Admin')
@section('header_title', 'Katalog Produk')

@section('content')
    <div class="fixed bottom-6 right-6 z-[100] flex flex-col gap-3 pointer-events-none">
        @if (session('success'))
            <div id="flash-success"
                class="bg-[#0B9556] text-white px-6 py-4 rounded-xl flex items-center gap-3 shadow-2xl transition-opacity duration-500 pointer-events-auto">
                <i class="fas fa-check-circle text-xl"></i>
                <p class="font-medium text-sm">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div id="flash-error"
                class="bg-[#FD4040] text-white px-6 py-4 rounded-xl flex items-center gap-3 shadow-2xl transition-opacity duration-500 pointer-events-auto">
                <i class="fas fa-exclamation-triangle text-xl"></i>
                <p class="font-medium text-sm">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    <div class="flex flex-col xl:flex-row gap-6 mb-6 items-start xl:items-center justify-between">
        <div class="flex flex-col sm:flex-row gap-4 w-full xl:w-1/2">
            <div class="w-full sm:w-2/3 relative group">
                <i
                    class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors"></i>
                <input type="text" placeholder="Cari Produk..."
                    class="w-full bg-white border border-gray-200 text-gray-700 rounded-xl py-2.5 pl-11 pr-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary shadow-sm transition-all">
            </div>

            <div class="w-full sm:w-1/3 relative" id="container-status">
                <button type="button" onclick="toggleCustomDropdown('status')"
                    class="w-full bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 rounded-xl py-2.5 px-4 flex justify-between items-center focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm">
                    <div class="flex items-center gap-2 truncate">
                        <i class="fas fa-filter text-gray-400"></i>
                        <span id="text-status" class="truncate font-medium">Semua Status</span>
                    </div>
                    <i id="icon-status"
                        class="fas fa-chevron-down text-gray-400 text-sm transition-transform duration-300"></i>
                </button>

                <div id="menu-status"
                    class="absolute z-40 w-full mt-2 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible transform scale-95 transition-all duration-200 origin-top">
                    <div class="p-1.5 space-y-0.5">
                        <div onclick="selectOption('status', 'Semua Status')"
                            class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                            Semua Status</div>
                        <div onclick="selectOption('status', 'Aktif')"
                            class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                            Aktif</div>
                        <div onclick="selectOption('status', 'Non-Aktif')"
                            class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                            Non-Aktif</div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl p-1.5 shadow-sm border border-gray-100 flex overflow-x-auto w-full xl:w-auto custom-scrollbar">
            <button onclick="switchTab(this)" data-target="view-semua-produk"
                class="tab-btn active bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-medium whitespace-nowrap transition-all duration-200 focus:outline-none flex items-center gap-2">
                Semua Produk
            </button>
            <button onclick="switchTab(this)" data-target="view-pengajuan-baru"
                class="tab-btn text-gray-500 hover:text-gray-800 hover:bg-gray-50 px-5 py-2.5 rounded-xl text-sm font-medium flex items-center gap-2 whitespace-nowrap transition-all duration-200 focus:outline-none group">
                Pengajuan baru
                <span id="badge-baru"
                    class="badge bg-[#FDC040] text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm transition-colors">{{ count($pengajuanBaru ?? []) }}</span>
            </button>
            <button onclick="switchTab(this)" data-target="view-perlu-revisi"
                class="tab-btn text-gray-500 hover:text-gray-800 hover:bg-gray-50 px-5 py-2.5 rounded-xl text-sm font-medium flex items-center gap-2 whitespace-nowrap transition-all duration-200 focus:outline-none group">
                Perlu Revisi
                <span id="badge-revisi"
                    class="badge bg-[#606060] text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm transition-colors">{{ count($perluRevisi ?? []) }}</span>
            </button>
        </div>
    </div>

    <div id="view-semua-produk"
        class="content-view bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden block">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead class="bg-tableheader text-gray-700 font-semibold text-sm">
                    <tr>
                        <th class="py-4 px-6 tracking-wide font-semibold uppercase">PRODUK</th>
                        <th class="py-4 px-6 tracking-wide font-semibold uppercase">KATEGORI</th>
                        <th class="py-4 px-6 tracking-wide font-semibold uppercase">HARGA</th>
                        <th class="py-4 px-6 tracking-wide font-semibold text-center uppercase w-48">AKSI TAMPILAN</th>
                    </tr>
                </thead>
                <tbody id="tbody-semua-produk" class="divide-y divide-gray-100 bg-white">
                    @forelse($semuaProduk ?? [] as $item)
                        <tr class="hover:bg-gray-50/50 transition duration-150 border-b border-gray-50">
                            <td class="py-4 px-6">
                                <div class="text-black font-semibold text-base mb-0.5">{{ $item['nama_produk'] }}</div>
                                <div class="text-gray-500 text-sm">{{ $item['umkm']['nama_usaha'] ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span
                                    class="text-gray-700 font-medium">{{ $item['umkm']['bidang']['nama_bidang'] ?? 'Lainnya' }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-black font-semibold">Rp
                                    {{ number_format($item['harga_satuan'], 0, ',', '.') }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-4">
                                    <label class="relative inline-flex items-center cursor-pointer group"
                                        title="Tampilkan di Beranda">
                                        <input type="checkbox" class="sr-only peer" checked
                                            onchange="toggleProductStatus({{ $item['id'] }}, this)">
                                        <div
                                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0B9556]">
                                        </div>
                                        <span class="ml-3 text-sm font-medium text-[#0B9556] w-12 text-left"
                                            id="toggle-label-{{ $item['id'] }}">Aktif</span>
                                    </label>
                                    <div class="w-px h-6 bg-gray-200"></div>
                                    <button type="button" onclick="openDeleteModal({{ $item['id'] }})"
                                        class="text-gray-400 hover:text-[#FD4040] hover:bg-red-50 p-2 rounded-lg transition-colors focus:outline-none"
                                        title="Hapus Produk">
                                        <i class="far fa-trash-alt text-lg"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-500">Belum ada data produk aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="view-pengajuan-baru"
        class="content-view bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden hidden">
        <div class="px-6 py-6 border-b border-gray-100 bg-white">
            <h2 class="text-lg md:text-xl font-bold text-[#606060]">Daftar Persetujuan Admin</h2>
        </div>
        <div id="list-pengajuan-baru" class="p-6 md:p-8 flex flex-col gap-5 bg-white">
            @forelse($pengajuanBaru ?? [] as $item)
                @php $fotoPath = $item['foto_1'] ?? ($item['foto_2'] ?? ($item['foto_3'] ?? null)); @endphp
                <div
                    class="bg-white rounded-2xl p-4 pr-6 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] border border-gray-100 relative overflow-hidden flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] group">
                    <div class="absolute left-0 top-0 bottom-0 w-3 bg-[#FDC040]"></div>
                    <div class="flex items-center gap-5 pl-5">
                        <div
                            class="w-[84px] h-[84px] bg-[#E5E5E5] border border-gray-200 rounded-2xl flex items-center justify-center overflow-hidden shrink-0">
                            @if ($fotoPath)
                                <img src="{{ env('API_STORAGE') }}{{ $fotoPath }}" alt="Foto Produk"
                                    class="w-full h-full object-cover"
                                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($item['nama_produk']) }}&background=random';">
                            @else
                                <div class="flex flex-col items-center justify-center text-gray-400"><i
                                        class="fas fa-image text-xl mb-1"></i><span class="text-[10px]">No Foto</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col gap-1.5 py-1">
                            <div
                                class="inline-flex items-center gap-1.5 bg-[#FEF9C3] text-[#AE6207] px-3 py-1 rounded-full text-[11px] font-bold self-start mb-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#FDC040]"></span> Menunggu Review
                            </div>
                            <h4 class="text-black font-extrabold text-base md:text-lg leading-tight">
                                {{ $item['nama_produk'] }}</h4>
                            <p class="text-gray-400 text-xs font-medium flex items-center gap-1.5">
                                <i class="fas fa-user text-[10px]"></i> {{ $item['umkm']['nama_usaha'] ?? '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="w-full md:w-auto pl-5 md:pl-0 flex justify-end">
                        <button type="button" onclick="openReviewModal({{ $item['id'] }})"
                            class="bg-[#0B9556] hover:bg-[#097A46] text-white font-bold px-6 py-2.5 rounded-full text-sm flex items-center gap-2 shadow-sm transition-all focus:outline-none w-full md:w-auto justify-center">
                            Review <i class="fas fa-arrow-right text-xs"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500 font-medium">Tidak ada pengajuan produk baru.</div>
            @endforelse
        </div>
    </div>

    <div id="view-perlu-revisi"
        class="content-view bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden hidden">
        <div class="px-6 py-6 border-b border-gray-100 bg-white flex items-center gap-3">
            <i class="fas fa-exclamation-triangle text-[#606060] text-xl"></i>
            <h2 class="text-lg md:text-xl font-bold text-[#606060]">Dikembalikan untuk Revisi</h2>
        </div>
        <div id="list-perlu-revisi" class="p-6 md:p-8 flex flex-col gap-5 bg-white">
            @forelse($perluRevisi ?? [] as $item)
                @php $fotoPath = $item['foto_1'] ?? ($item['foto_2'] ?? ($item['foto_3'] ?? null)); @endphp
                <div
                    class="bg-white rounded-2xl p-4 pr-6 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.07)] border border-gray-100 relative overflow-hidden flex flex-col md:flex-row items-start md:items-center justify-between gap-4 transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] group">
                    <div class="absolute left-0 top-0 bottom-0 w-3 bg-[#FDC040]"></div>
                    <div class="flex items-center gap-5 pl-5">
                        <div
                            class="w-[84px] h-[84px] bg-[#E5E5E5] border border-gray-200 rounded-2xl flex items-center justify-center overflow-hidden shrink-0">
                            @if ($fotoPath)
                                <img src="{{ env('API_STORAGE') }}{{ $fotoPath }}" alt="Foto Produk"
                                    class="w-full h-full object-cover"
                                    onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($item['nama_produk']) }}&background=random';">
                            @else
                                <div class="flex flex-col items-center justify-center text-gray-400"><i
                                        class="fas fa-image text-xl mb-1"></i><span class="text-[10px]">No Foto</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-col gap-1 py-1">
                            <h4 class="text-black font-extrabold text-base md:text-lg leading-tight">
                                {{ $item['nama_produk'] }}</h4>
                            <p class="text-[#E63E3E] font-bold text-sm mt-0.5">Alasan:
                                "{{ $item['catatan_admin'] ?? 'Tidak ada catatan spesifik' }}"</p>
                            <p class="text-gray-400 text-xs font-medium flex items-center gap-1.5 mt-1">
                                <i class="fas fa-user text-[10px]"></i> {{ $item['umkm']['nama_usaha'] ?? '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="w-full md:w-auto pl-5 md:pl-0 flex items-center justify-end gap-4 mt-2 md:mt-0">
                        <button type="button" onclick="openDeleteModal({{ $item['id'] }})"
                            class="text-gray-400 hover:text-gray-600 transition-colors focus:outline-none"
                            title="Hapus Pengajuan">
                            <i class="far fa-trash-alt text-xl"></i>
                        </button>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500 font-medium">Tidak ada produk yang perlu direvisi.</div>
            @endforelse
        </div>
    </div>
@endsection

@section('modals')
    <div id="reviewModal"
        class="fixed inset-0 bg-black/50 z-[80] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300 p-4">
        <form id="formReviewProduct" method="POST" action="" class="w-full max-w-4xl">
            @csrf
            <input type="hidden" name="status" id="inputStatus" value="">

            <div class="bg-white rounded-[2rem] w-full flex flex-col md:flex-row overflow-hidden transform scale-95 transition-transform duration-300 shadow-2xl max-h-[95vh] overflow-y-auto custom-scrollbar relative"
                id="reviewModalContent">
                <button type="button" onclick="closeReviewModal()"
                    class="absolute top-4 right-4 md:top-6 md:right-6 text-gray-400 hover:text-gray-700 bg-white/50 backdrop-blur-sm md:bg-transparent rounded-full w-8 h-8 flex items-center justify-center z-20 focus:outline-none transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>

                <div
                    class="w-full md:w-[45%] bg-[#F3F4F6] p-8 flex flex-col justify-between relative min-h-[300px] md:min-h-0 overflow-hidden group border-r border-gray-100">
                    <img id="review_foto_produk" class="absolute inset-0 w-full h-full object-contain p-4 z-0 hidden">
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none z-0">
                        <span id="review_foto_placeholder"
                            class="text-5xl md:text-6xl font-bold text-gray-400/40 tracking-wider">Foto</span>
                    </div>

                    <button type="button" id="btn_prev_foto" onclick="prevImage(event)"
                        class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-gray-800 rounded-full w-10 h-10 flex items-center justify-center shadow-lg z-20 hidden transition-transform transform hover:scale-110 focus:outline-none">
                        <i class="fas fa-chevron-left text-sm"></i>
                    </button>
                    <button type="button" id="btn_next_foto" onclick="nextImage(event)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-gray-800 rounded-full w-10 h-10 flex items-center justify-center shadow-lg z-20 hidden transition-transform transform hover:scale-110 focus:outline-none">
                        <i class="fas fa-chevron-right text-sm"></i>
                    </button>

                    <div id="foto_indicator"
                        class="absolute bottom-6 left-1/2 -translate-x-1/2 bg-black/60 text-white text-xs font-bold px-3 py-1.5 rounded-full z-20 hidden backdrop-blur-sm tracking-widest">
                        1 / 3
                    </div>

                    <div id="review_kategori"
                        class="inline-block bg-[#FDE68A] text-[#B45309] px-4 py-1.5 rounded-full font-bold text-sm w-max shadow-sm relative z-10">
                        Kategori</div>
                    <div id="review_harga"
                        class="text-4xl md:text-5xl font-extrabold text-[#0B9556] relative z-10 mt-auto drop-shadow-md bg-white/80 backdrop-blur-sm p-3 rounded-2xl w-max">
                        Rp 0</div>
                </div>

                <div class="w-full md:w-[55%] p-6 md:p-8 flex flex-col bg-white">
                    <div class="mb-5 md:pr-8">
                        <h2 id="review_nama_produk" class="text-2xl font-extrabold text-black tracking-tight mb-1">Nama
                            Produk</h2>
                        <p class="text-gray-500 text-sm font-medium flex items-center gap-2"><i
                                class="fas fa-user text-gray-400"></i> <span id="review_pemilik">Nama Pemilik</span></p>
                    </div>

                    <div class="space-y-4 mb-6 flex-1">
                        <div class="grid grid-cols-2 gap-4">
                            <div><label
                                    class="block text-gray-500 font-bold text-[11px] uppercase tracking-wider mb-1">Status
                                    Stok</label><input type="text" id="review_status_stok" value="Tersedia" readonly
                                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm text-gray-800 bg-gray-50 outline-none cursor-default">
                            </div>
                            <div><label
                                    class="block text-gray-500 font-bold text-[11px] uppercase tracking-wider mb-1">Berat
                                    (gr)</label><input type="text" id="review_berat" value="0" readonly
                                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm text-gray-800 bg-gray-50 outline-none cursor-default">
                            </div>
                        </div>
                        <div><label
                                class="block text-gray-500 font-bold text-[11px] uppercase tracking-wider mb-1">Deskripsi</label>
                            <textarea id="review_deskripsi" readonly
                                class="w-full border border-gray-300 rounded-xl p-3 text-sm text-gray-800 bg-gray-50 resize-none h-20 outline-none leading-relaxed cursor-default custom-scrollbar"></textarea>
                        </div>
                        <div class="relative mt-2"><i
                                class="fas fa-map-marker-alt text-gray-400 absolute left-3.5 top-1/2 transform -translate-y-1/2"></i><input
                                type="text" id="review_alamat" value="" readonly
                                class="w-full border border-gray-300 rounded-xl pl-10 pr-3 py-2.5 text-sm text-gray-800 bg-gray-50 outline-none cursor-default">
                        </div>
                        <div class="pt-2">
                            <label class="block text-black font-bold text-sm mb-2">Kontak</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                                <input type="text" id="review_whatsapp" value="" readonly
                                    class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm text-gray-800 bg-gray-50 outline-none cursor-default">
                                <div class="space-y-2.5">
                                    <div class="relative"><i
                                            class="fab fa-instagram text-pink-500 absolute left-3.5 top-1/2 transform -translate-y-1/2"></i><input
                                            type="text" id="review_ig" value="" readonly
                                            class="w-full border border-gray-300 rounded-xl pl-10 pr-3 py-2 text-sm text-gray-800 bg-gray-50 outline-none cursor-default">
                                    </div>
                                    <div class="relative"><i
                                            class="fas fa-shopping-bag text-orange-500 absolute left-3.5 top-1/2 transform -translate-y-1/2"></i><input
                                            type="text" id="review_shopee" value="" readonly
                                            class="w-full border border-gray-300 rounded-xl pl-10 pr-3 py-2 text-sm text-gray-800 bg-gray-50 outline-none cursor-default">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-auto">
                        <div class="bg-[#FFF4E5] rounded-xl p-4 mb-4 flex items-start gap-3 border border-[#FDE0B4]">
                            <input type="checkbox" id="checkVerifyReview" onchange="toggleReviewButtons()"
                                class="mt-0.5 w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500 cursor-pointer accent-blue-600 shrink-0">
                            <label for="checkVerifyReview"
                                class="text-xs text-gray-700 leading-tight cursor-pointer font-medium select-none">Saya
                                telah memeriksa kelengkapan produk ini dan sesuai dengan standar.</label>
                        </div>
                        <div id="rejectionNoteArea" class="hidden mb-4 transition-all">
                            <label class="block text-gray-700 font-bold text-xs mb-2">Catatan Revisi / Penolakan</label>
                            <textarea name="catatan_admin" id="rejectionTextarea"
                                class="w-full border border-gray-300 rounded-xl p-3 text-sm text-gray-800 resize-none h-24 focus:outline-none focus:border-[#FD4040] focus:ring-1 focus:ring-[#FD4040] transition"
                                placeholder="Tuliskan alasan penolakan atau revisi produk di sini..."></textarea>
                        </div>
                        <div id="actionButtonsArea" class="flex gap-3 w-full">
                            <button type="button" id="btnRevisi" onclick="handleRevisiClick()"
                                class="flex-1 bg-white border-2 border-[#FD4040] text-[#FD4040] font-bold py-3 rounded-xl hover:bg-red-50 transition-all text-sm focus:outline-none">Revisi</button>
                            <button type="submit" onclick="document.getElementById('inputStatus').value='1'"
                                id="btnVerifikasi"
                                class="hidden flex-1 bg-[#0B9556] border-2 border-[#0B9556] hover:bg-[#097A46] text-white font-bold py-3 rounded-xl shadow-md transition-all text-sm focus:outline-none">Verifikasi</button>
                        </div>
                        <div id="submitRejectionArea" class="hidden gap-3 w-full">
                            <button type="button" onclick="cancelRevisiMode()"
                                class="flex-1 bg-white border-2 border-gray-300 text-gray-600 font-bold py-3 rounded-xl hover:bg-gray-50 transition-all text-sm focus:outline-none">Batal</button>
                            <button type="submit" onclick="document.getElementById('inputStatus').value='3'"
                                id="btnKirimPenolakan"
                                class="flex-1 bg-[#FD4040] border-2 border-[#FD4040] hover:bg-[#E63E3E] text-white font-bold py-3 rounded-xl shadow-md transition-all text-sm focus:outline-none">Kirim
                                Penolakan</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="deleteModal"
        class="fixed inset-0 bg-black/50 z-[70] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300 p-4">
        <form id="formDeleteProduct" method="POST" action="">
            @csrf @method('DELETE')
            <div class="bg-white rounded-[2rem] w-full max-w-[450px] px-8 py-8 transform scale-95 transition-transform duration-300 shadow-2xl text-center"
                id="deleteModalContent">
                <div class="w-20 h-20 bg-[#FFD6D6] rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        class="w-10 h-10 text-[#A62626]">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-extrabold text-black mb-2 tracking-tight">Hapus Produk?</h2>
                <p class="text-gray-500 text-sm mb-8 leading-relaxed px-2">Produk yang dihapus tidak dapat
                    dikembalikan.<br>Lanjutkan?</p>
                <div class="flex items-center justify-center gap-3">
                    <button type="button" onclick="closeDeleteModal()"
                        class="flex-1 border-2 border-[#FF4D4D] text-[#FF4D4D] hover:bg-red-50 font-bold px-4 py-2.5 rounded-full text-sm transition-colors focus:outline-none">Batal</button>
                    <button type="submit"
                        class="flex-1 bg-[#FF4D4D] hover:bg-[#E63E3E] text-white font-bold px-4 py-2.5 rounded-full text-sm shadow-md transition-all focus:outline-none border-2 border-[#FF4D4D]">Ya,
                        Hapus</button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        const globalProductData = @json(collect($semuaProduk ?? [])->merge($pengajuanBaru ?? [])->merge($perluRevisi ?? [])->keyBy('id'));
        const STORAGE_URL = "{{ env('API_STORAGE', 'http://127.0.0.1:8000/storage/') }}";

        document.addEventListener('DOMContentLoaded', () => {
            ['flash-success', 'flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) setTimeout(() => {
                    el.classList.add('opacity-0');
                    setTimeout(() => el.remove(), 500);
                }, 3500);
            });
        });

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);
        }

        function showMessage(message, isSuccess = true) {
            const toast = document.createElement('div');
            toast.className =
                `fixed bottom-6 right-6 px-6 py-4 rounded-xl text-white font-medium shadow-2xl transition-opacity duration-300 z-[100] ${isSuccess ? 'bg-[#0B9556]' : 'bg-[#FD4040]'}`;
            toast.innerText = message;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        function toggleProductStatus(id, checkbox) {
            const label = document.getElementById(`toggle-label-${id}`);
            if (checkbox.checked) {
                label.textContent = 'Aktif';
                label.classList.remove('text-gray-400');
                label.classList.add('text-[#0B9556]');
                showMessage('Status diaktifkan (Hanya UI, butuh API jika ingin tersimpan)', true);
            } else {
                label.textContent = 'Sembunyi';
                label.classList.remove('text-[#0B9556]');
                label.classList.add('text-gray-400');
                showMessage('Status disembunyikan', true);
            }
        }

        const reviewModal = document.getElementById('reviewModal');
        const reviewModalContent = document.getElementById('reviewModalContent');
        const formReview = document.getElementById('formReviewProduct');
        let isRevisiMode = false;
        let currentModalImages = [];
        let currentImageIndex = 0;
        let currentProductName = '';

        function updateCarouselUI() {
            const photoEl = document.getElementById('review_foto_produk');
            const photoPlaceholder = document.getElementById('review_foto_placeholder');
            const btnPrev = document.getElementById('btn_prev_foto');
            const btnNext = document.getElementById('btn_next_foto');
            const indicator = document.getElementById('foto_indicator');

            if (currentModalImages.length > 0) {
                photoEl.src = `${STORAGE_URL}${currentModalImages[currentImageIndex]}`;
                photoEl.onerror = function() {
                    this.onerror = null;
                    this.src =
                        `https://ui-avatars.com/api/?name=${encodeURIComponent(currentProductName)}&background=random`;
                };
                photoEl.classList.remove('hidden');
                photoPlaceholder.classList.add('hidden');
                if (currentModalImages.length > 1) {
                    btnPrev.classList.remove('hidden');
                    btnNext.classList.remove('hidden');
                    indicator.classList.remove('hidden');
                    indicator.innerText = `${currentImageIndex + 1} / ${currentModalImages.length}`;
                } else {
                    btnPrev.classList.add('hidden');
                    btnNext.classList.add('hidden');
                    indicator.classList.add('hidden');
                }
            } else {
                photoEl.src = '';
                photoEl.classList.add('hidden');
                photoPlaceholder.classList.remove('hidden');
                btnPrev.classList.add('hidden');
                btnNext.classList.add('hidden');
                indicator.classList.add('hidden');
            }
        }

        function prevImage(e) {
            e.preventDefault();
            if (currentModalImages.length > 1) {
                currentImageIndex = (currentImageIndex - 1 + currentModalImages.length) % currentModalImages.length;
                updateCarouselUI();
            }
        }

        function nextImage(e) {
            e.preventDefault();
            if (currentModalImages.length > 1) {
                currentImageIndex = (currentImageIndex + 1) % currentModalImages.length;
                updateCarouselUI();
            }
        }

        function openReviewModal(id) {
            const product = globalProductData[id];
            formReview.action = `/admin/katalog/verify/${id}`;
            if (product) {
                currentProductName = product.nama_produk || 'Produk';
                document.getElementById('review_nama_produk').innerText = currentProductName;
                document.getElementById('review_pemilik').innerText = product.umkm?.nama_usaha || '-';
                document.getElementById('review_kategori').innerText = product.umkm?.bidang?.nama_bidang || 'Lainnya';
                document.getElementById('review_harga').innerText = formatRupiah(product.harga_satuan || 0);
                document.getElementById('review_status_stok').value = 'Tersedia';
                document.getElementById('review_berat').value = '0';
                document.getElementById('review_deskripsi').value = product.deskripsi || '-';
                document.getElementById('review_alamat').value = product.umkm?.detail_alamat || '-';
                document.getElementById('review_whatsapp').value = product.no_whatsapp || '-';
                document.getElementById('review_ig').value = product.username_ig || '-';
                document.getElementById('review_shopee').value = product.link_shopee || '-';
                currentModalImages = [];
                if (product.foto_1) currentModalImages.push(product.foto_1);
                if (product.foto_2) currentModalImages.push(product.foto_2);
                if (product.foto_3) currentModalImages.push(product.foto_3);
                currentImageIndex = 0;
                updateCarouselUI();
            }
            reviewModal.classList.remove('pointer-events-none');
            setTimeout(() => {
                reviewModal.classList.remove('opacity-0');
                reviewModalContent.classList.remove('scale-95');
                reviewModalContent.classList.add('scale-100');
            }, 10);
        }

        function closeReviewModal() {
            reviewModal.classList.add('opacity-0');
            reviewModalContent.classList.remove('scale-100');
            reviewModalContent.classList.add('scale-95');
            setTimeout(() => {
                reviewModal.classList.add('pointer-events-none');
                document.getElementById('checkVerifyReview').checked = false;
                document.getElementById('rejectionTextarea').value = '';
                cancelRevisiMode();
                toggleReviewButtons();
            }, 300);
        }

        function toggleReviewButtons() {
            const isChecked = document.getElementById('checkVerifyReview').checked;
            const btnVerifikasi = document.getElementById('btnVerifikasi');
            const btnRevisi = document.getElementById('btnRevisi');
            if (isRevisiMode) cancelRevisiMode();
            if (isChecked) {
                btnVerifikasi.classList.remove('hidden');
                btnRevisi.classList.add('hidden');
            } else {
                btnVerifikasi.classList.add('hidden');
                btnRevisi.classList.remove('hidden');
            }
        }

        function handleRevisiClick() {
            isRevisiMode = true;
            document.getElementById('actionButtonsArea').classList.add('hidden');
            document.getElementById('rejectionNoteArea').classList.remove('hidden');
            const submitArea = document.getElementById('submitRejectionArea');
            submitArea.classList.remove('hidden');
            submitArea.classList.add('flex');
        }

        function cancelRevisiMode() {
            isRevisiMode = false;
            document.getElementById('rejectionNoteArea').classList.add('hidden');
            const submitArea = document.getElementById('submitRejectionArea');
            submitArea.classList.add('hidden');
            submitArea.classList.remove('flex');
            document.getElementById('actionButtonsArea').classList.remove('hidden');
        }

        const deleteModal = document.getElementById('deleteModal');
        const deleteModalContent = document.getElementById('deleteModalContent');
        const formDelete = document.getElementById('formDeleteProduct');

        function openDeleteModal(id) {
            formDelete.action = `/admin/katalog/delete/${id}`;
            deleteModal.classList.remove('pointer-events-none');
            setTimeout(() => {
                deleteModal.classList.remove('opacity-0');
                deleteModalContent.classList.remove('scale-95');
                deleteModalContent.classList.add('scale-100');
            }, 10);
        }

        function closeDeleteModal() {
            deleteModal.classList.add('opacity-0');
            deleteModalContent.classList.remove('scale-100');
            deleteModalContent.classList.add('scale-95');
            setTimeout(() => {
                deleteModal.classList.add('pointer-events-none');
            }, 300);
        }

        function switchTab(clickedBtn) {
            document.querySelectorAll('.tab-btn').forEach(tab => {
                tab.classList.remove('active', 'bg-primary', 'text-white');
                tab.classList.add('text-gray-500', 'hover:text-gray-800', 'hover:bg-gray-50');
            });
            clickedBtn.classList.remove('text-gray-500', 'hover:text-gray-800', 'hover:bg-gray-50');
            clickedBtn.classList.add('active', 'bg-primary', 'text-white');
            const targetViewId = clickedBtn.getAttribute('data-target');
            document.querySelectorAll('.content-view').forEach(view => {
                if (view.id === targetViewId) {
                    view.classList.remove('hidden');
                    view.classList.add('block');
                } else {
                    view.classList.add('hidden');
                    view.classList.remove('block', 'flex');
                }
            });
        }

        let openDropdownId = null;

        function toggleCustomDropdown(id) {
            const menu = document.getElementById(`menu-${id}`);
            const icon = document.getElementById(`icon-${id}`);
            if (openDropdownId && openDropdownId !== id) closeCustomDropdown(openDropdownId);
            if (menu.classList.contains('invisible')) {
                menu.classList.remove('invisible', 'opacity-0', 'scale-95');
                menu.classList.add('visible', 'opacity-100', 'scale-100');
                icon.classList.add('rotate-180');
                openDropdownId = id;
            } else {
                closeCustomDropdown(id);
            }
        }

        function closeCustomDropdown(id) {
            const menu = document.getElementById(`menu-${id}`);
            const icon = document.getElementById(`icon-${id}`);
            if (menu) {
                menu.classList.remove('visible', 'opacity-100', 'scale-100');
                menu.classList.add('invisible', 'opacity-0', 'scale-95');
                icon.classList.remove('rotate-180');
            }
            openDropdownId = null;
        }

        function selectOption(dropdownId, value) {
            const textElement = document.getElementById(`text-${dropdownId}`);
            textElement.textContent = value;
            textElement.classList.remove('text-gray-400');
            textElement.classList.add('text-black');
            closeCustomDropdown(dropdownId);
        }
    </script>
@endpush
