@extends('layouts.master')

@section('title', 'Katalog Produk - UMKM Hub')
@section('header_title', 'Katalog Produk')

@section('content')
    <div class="max-w-7xl mx-auto pb-8">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-8">
            <div class="relative w-full md:w-[450px]">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                </div>
                <input type="text" placeholder="Cari Produk..."
                    class="block w-full pl-12 pr-5 py-3.5 bg-white border border-gray-200 rounded-full text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all shadow-sm">
            </div>
            <button onclick="openKatalogModal()" id="btn-ajukan-katalog"
                class="flex items-center gap-2 bg-[#009FF9] hover:bg-[#008AE6] text-white px-7 py-3.5 rounded-full font-bold text-sm transition-all shadow-md shadow-blue-200 w-full md:w-auto justify-center hidden">
                <i data-lucide="plus" class="w-5 h-5"></i>
                <span>Ajukan Katalog Produk</span>
            </button>
        </div>

        <div id="product-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6">
            <div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-400">
                <i data-lucide="loader" class="w-8 h-8 animate-spin text-primary mb-3"></i>
                <p class="text-sm font-medium">Memuat katalog produk...</p>
            </div>
        </div>
    </div>
@endsection

@section('modals')
    <div id="katalog-modal-overlay"
        class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-[100] hidden transition-opacity duration-300 opacity-0 flex items-center justify-center p-4 sm:p-6">
        <div id="katalog-modal-box"
            class="bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col transform scale-95 transition-all duration-300 opacity-0 relative">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center gap-5 flex-shrink-0">
                <div
                    class="w-12 h-12 bg-[#2EBAFF] text-white rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i data-lucide="plus" class="w-6 h-6"></i>
                </div>
                <h2 class="text-[22px] font-bold text-gray-900">Pengajuan Katalog Produk</h2>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-8 space-y-10">
                <section>
                    <div class="flex items-center gap-3 mb-6">
                        <i data-lucide="shopping-bag" class="w-[18px] h-[18px] text-gray-900 fill-gray-900"></i>
                        <h3 class="font-bold text-gray-900 text-[15px]">Detail Produk</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">Nama Produk</label>
                            <input type="text" id="add_nama_produk" placeholder="Contoh Produk"
                                class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">Harga Satuan (Rp)</label>
                            <input type="number" id="add_harga_satuan" placeholder="15000"
                                class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                        </div>
                    </div>
                </section>
                <hr class="border-gray-100">
                <section>
                    <div class="flex items-center gap-3 mb-2">
                        <i data-lucide="image" class="w-[18px] h-[18px] text-gray-900 fill-gray-900"></i>
                        <h3 class="font-bold text-gray-900 text-[15px]">Foto Produk</h3>
                    </div>
                    <p class="text-xs text-gray-400 mb-6 font-medium">Upload Foto Maks 2MB (JPG, PNG, WEBP)</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @for ($i = 1; $i <= 3; $i++)
                            <label id="add-foto-{{ $i }}-container"
                                class="bg-[#D9D9D9]/40 border-2 border-dashed border-gray-300 rounded-2xl aspect-[4/3] flex items-center justify-center cursor-pointer hover:bg-gray-200/50 transition-colors group bg-center bg-cover relative overflow-hidden">
                                <input type="file" id="add_foto_{{ $i }}" class="hidden"
                                    accept="image/jpeg, image/png, image/jpg, image/webp">
                                <div class="absolute inset-0 bg-black/10 group-hover:bg-black/30 transition-colors z-0">
                                </div>
                                <span id="add-foto-{{ $i }}-label"
                                    class="bg-gray-500/70 backdrop-blur-sm text-white text-xs font-semibold px-5 py-2 rounded-full z-10">Pilih
                                    Foto {{ $i }}</span>
                            </label>
                        @endfor
                    </div>
                </section>
                <hr class="border-gray-100">
                <section>
                    <div class="flex items-center gap-3 mb-6">
                        <i data-lucide="user" class="w-[18px] h-[18px] text-gray-900 fill-gray-900"></i>
                        <h3 class="font-bold text-gray-900 text-[15px]">Kontak & Deskripsi</h3>
                    </div>
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-500 mb-2">Deskripsi Lengkap</label>
                        <textarea id="add_deskripsi" rows="4" placeholder="Deskripsi produk Anda"
                            class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none text-gray-700"></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">WhatsApp</label>
                            <input type="text" id="add_whatsapp" placeholder="0812345768910"
                                class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">Media Sosial</label>
                            <div class="space-y-3">
                                <div class="relative">
                                    <div
                                        class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-pink-500">
                                        <i data-lucide="instagram" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text" id="add_ig" placeholder="@username"
                                        class="block w-full pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                                </div>
                                <div class="relative">
                                    <div
                                        class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-blue-600">
                                        <i data-lucide="facebook" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text" id="add_fb" placeholder="@username"
                                        class="block w-full pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="bg-[#BCE6FD] rounded-2xl p-6 sm:p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <i data-lucide="shopping-bag" class="w-[18px] h-[18px] text-[#0086CE] fill-[#0086CE]"></i>
                        <h3 class="font-bold text-[#0086CE] text-[15px]">E-Commerce Link (Opsional)</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#EE4D2D]">
                                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="add_shopee" placeholder="Link Shopee"
                                class="block w-full pl-10 pr-4 py-3 bg-white border border-transparent rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                        </div>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#41B549]">
                                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="add_tokopedia" placeholder="Link Tokopedia"
                                class="block w-full pl-10 pr-4 py-3 bg-white border border-transparent rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                        </div>
                    </div>
                </section>
            </div>
            <div
                class="p-6 sm:px-8 sm:py-6 border-t border-gray-100 flex flex-col sm:flex-row gap-4 bg-white rounded-b-[2rem] flex-shrink-0">
                <button onclick="closeKatalogModal()"
                    class="w-full sm:w-1/2 py-3.5 rounded-full border-2 border-[#009FF9] text-[#009FF9] font-bold text-[15px] hover:bg-blue-50 transition-colors">Batal</button>
                <button id="btn_submit_tambah"
                    class="w-full sm:w-1/2 py-3.5 rounded-full bg-[#009FF9] hover:bg-[#008AE6] text-white font-bold text-[15px] flex items-center justify-center gap-2 transition-colors shadow-lg shadow-blue-200">
                    <i data-lucide="check" class="w-5 h-5"></i> Simpan Pengajuan
                </button>
            </div>
        </div>
    </div>

    <div id="edit-modal-overlay"
        class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-[110] hidden flex items-center justify-center p-4 sm:p-6 transition-opacity duration-300 opacity-0">
        <div id="edit-modal-box"
            class="bg-white rounded-[2rem] shadow-2xl w-full max-w-[900px] flex flex-col transform scale-95 transition-all duration-300 opacity-0 relative overflow-y-auto max-h-[90vh] custom-scrollbar">
            <div class="px-5 pt-6 md:px-8 md:pt-8 pb-4 flex items-center gap-4 flex-shrink-0">
                <div
                    class="w-[52px] h-[52px] bg-[#009FF9] text-white rounded-2xl flex items-center justify-center shadow-sm">
                    <i data-lucide="pencil" class="w-6 h-6"></i>
                </div>
                <h2 class="text-2xl md:text-[26px] font-extrabold text-gray-900">Edit Produk</h2>
            </div>
            <div class="px-5 pb-6 md:px-8 md:pb-8 grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-10">
                <div class="md:col-span-5 flex flex-col gap-5">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <i data-lucide="image" class="w-[18px] h-[18px] text-gray-900"></i>
                            <h3 class="font-bold text-gray-900 text-[15px]">Foto Produk (<span
                                    id="indicator_foto">1</span>/3)</h3>
                        </div>
                        <label id="edit-foto-container"
                            class="bg-[#D9D9D9]/80 rounded-2xl aspect-square flex items-center justify-between px-3 relative overflow-hidden group cursor-pointer border-2 border-dashed border-gray-300 bg-cover bg-center transition-all">
                            <input type="file" id="edit_foto" class="hidden"
                                accept="image/jpeg, image/png, image/jpg, image/webp">
                            <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors z-0"></div>
                            <button type="button" id="btn-prev-foto"
                                class="w-8 h-8 bg-black/30 rounded-full flex items-center justify-center text-white hover:bg-black/60 transition-colors z-10"><i
                                    data-lucide="chevron-left" class="w-5 h-5"></i></button>
                            <span id="label-edit-foto"
                                class="bg-black/50 text-white font-bold px-4 py-2 rounded-full text-sm z-10 backdrop-blur-sm border border-white/20 text-center">Ubah
                                Foto 1</span>
                            <button type="button" id="btn-next-foto"
                                class="w-8 h-8 bg-black/30 rounded-full flex items-center justify-center text-white hover:bg-black/60 transition-colors z-10"><i
                                    data-lucide="chevron-right" class="w-5 h-5"></i></button>
                        </label>
                    </div>
                    <div class="flex-1 flex flex-col">
                        <label class="block text-[13px] font-bold text-gray-500 mb-2">Deskripsi</label>
                        <textarea id="edit_deskripsi" rows="3"
                            class="block w-full flex-1 px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none text-gray-700"></textarea>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button onclick="closeEditModal()"
                            class="px-6 py-3 w-full sm:w-auto rounded-full border-2 border-[#009FF9] text-[#009FF9] font-bold text-sm hover:bg-blue-50 transition-colors">Batal</button>
                        <button id="btn_submit_edit"
                            class="flex-1 py-3 rounded-full bg-[#009FF9] hover:bg-[#008AE6] text-white font-bold text-sm flex items-center justify-center gap-2 transition-colors shadow-lg shadow-blue-200"><i
                                data-lucide="check" class="w-5 h-5"></i> Simpan Perubahan</button>
                    </div>
                </div>
                <div class="md:col-span-7 flex flex-col gap-6 md:border-l md:border-gray-100 md:pl-8">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <i data-lucide="info" class="w-[18px] h-[18px] text-gray-900"></i>
                            <h3 class="font-bold text-gray-900 text-[15px]">Informasi Produk</h3>
                        </div>
                        <div class="space-y-4">
                            <div><label class="block text-[13px] font-bold text-gray-500 mb-1.5">Nama Produk</label><input
                                    type="text" id="edit_nama_produk"
                                    class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                            </div>
                            <div><label class="block text-[13px] font-bold text-gray-500 mb-1.5">Tipe Produk</label><input
                                    type="text" id="edit_tipe_produk" readonly
                                    class="block w-full sm:w-2/3 px-4 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm outline-none transition-all text-gray-500 cursor-not-allowed capitalize">
                            </div>
                            <div><label class="block text-[13px] font-bold text-gray-500 mb-1.5">Harga (Rp)</label><input
                                    type="number" id="edit_harga_satuan"
                                    class="block w-full sm:w-2/3 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <i data-lucide="user" class="w-[18px] h-[18px] text-gray-900"></i>
                            <h3 class="font-bold text-gray-900 text-[15px]">Kontak & Link</h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">
                            <div><label class="block text-[13px] font-bold text-gray-500 mb-1.5">Nomor
                                    WhatsApp</label><input type="text" id="edit_whatsapp"
                                    class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                            </div>
                            <div class="row-span-2"><label class="block text-[13px] font-bold text-gray-500 mb-1.5">Media
                                    Sosial</label>
                                <div class="space-y-2.5">
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-pink-500">
                                            <i data-lucide="instagram" class="w-[18px] h-[18px]"></i>
                                        </div><input type="text" id="edit_ig"
                                            class="block w-full pl-10 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                                    </div>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-blue-600">
                                            <i data-lucide="facebook" class="w-[18px] h-[18px]"></i>
                                        </div><input type="text" id="edit_fb"
                                            class="block w-full pl-10 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                                    </div>
                                </div>
                            </div>
                            <div class="sm:col-span-2 pt-3 mt-1 border-t border-gray-100">
                                <label class="block text-[13px] font-bold text-gray-500 mb-3">Marketplace /
                                    E-Commerce</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#EE4D2D]">
                                            <i data-lucide="shopping-bag" class="w-[18px] h-[18px]"></i>
                                        </div><input type="text" id="edit_shopee" placeholder="Link Shopee"
                                            class="block w-full pl-10 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                                    </div>
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#41B549]">
                                            <i data-lucide="shopping-bag" class="w-[18px] h-[18px]"></i>
                                        </div><input type="text" id="edit_tokopedia" placeholder="Link Tokopedia"
                                            class="block w-full pl-10 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 outline-none transition-all text-gray-700">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="delete-modal-overlay"
        class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-[120] hidden flex items-center justify-center p-4 sm:p-6 transition-opacity duration-300 opacity-0">
        <div id="delete-modal-box"
            class="bg-white rounded-[2rem] shadow-2xl w-full max-w-[420px] flex flex-col items-center text-center p-8 transform scale-95 transition-all duration-300 opacity-0 relative">
            <div
                class="w-20 h-20 bg-[#FFB4B4] text-[#8C1A1A] rounded-full flex items-center justify-center mb-5 shadow-inner">
                <i data-lucide="alert-triangle" class="w-10 h-10"></i>
            </div>
            <h3 class="text-2xl font-extrabold text-gray-900 mb-3">Hapus Produk?</h3>
            <p class="text-[15px] text-gray-500 mb-8 leading-relaxed">Produk yang dihapus tidak dapat
                dikembalikan.<br>Lanjutkan?</p>
            <div class="flex gap-4 w-full justify-center">
                <button onclick="closeDeleteModal()"
                    class="px-7 py-3 rounded-full border-[2.5px] border-[#FF4D4D] text-[#FF4D4D] font-bold text-[15px] hover:bg-red-50 transition-colors">Batal</button>
                <button id="btn-confirm-delete"
                    class="px-7 py-3 rounded-full bg-[#FF4D4D] hover:bg-[#E63E3E] text-white font-bold text-[15px] transition-colors shadow-lg shadow-red-200">Ya,
                    Hapus</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let globalProduks = [];
        const currentUmkmId = {{ $umkm_id ?? 'null' }};

        document.addEventListener('DOMContentLoaded', function() {
            const grid = document.getElementById('product-grid');
            const btnAjukan = document.getElementById('btn-ajukan-katalog');

            if (currentUmkmId) {
                btnAjukan.classList.remove('hidden');
                loadKatalogProduk(currentUmkmId);
            } else {
                grid.innerHTML = `
                <div class="col-span-full flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-20 h-20 bg-blue-50 text-[#009FF9] rounded-full flex items-center justify-center mb-5">
                        <i data-lucide="store" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Pilih Usaha Anda</h3>
                    <p class="text-gray-500 max-w-md">Silakan pilih salah satu usaha dari menu dropdown profil di pojok kanan atas.</p>
                </div>`;
                lucide.createIcons();
            }
        });

        function loadKatalogProduk(id) {
            const grid = document.getElementById('product-grid');
            grid.innerHTML = `<div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-400">
                <i data-lucide="loader" class="w-8 h-8 animate-spin text-primary mb-3"></i>
                <p class="text-sm font-medium">Memuat katalog produk...</p>
            </div>`;
            lucide.createIcons();

            fetch(`/katalog-produk/data/${id}`)
                .then(response => response.json())
                .then(res => {
                    grid.innerHTML = '';
                    if (res.status === 'success' && res.data.produks.length > 0) {
                        globalProduks = res.data.produks;
                        globalProduks.forEach(produk => {
                            const formatHarga = new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                maximumFractionDigits: 0
                            }).format(produk.harga_satuan);

                            let statusBadge = '';
                            if (produk.status === 0) statusBadge =
                                `<span class="bg-[#9CA3AF] text-white text-[10px] font-bold px-3 py-1 rounded-full">Pending</span>`;
                            else if (produk.status === 1) statusBadge =
                                `<span class="bg-[#22C55E] text-white text-[10px] font-bold px-3 py-1 rounded-full">Published</span>`;
                            else if (produk.status === 3) statusBadge =
                                `<span class="bg-red-500 text-white text-[10px] font-bold px-3 py-1 rounded-full" title="${produk.catatan_admin || 'Ditolak'}">Ditolak</span>`;

                            if (produk.draft_data) statusBadge +=
                                `<span class="bg-blue-500 text-white text-[10px] font-bold px-3 py-1 rounded-full ml-1" title="Menunggu persetujuan admin untuk perubahan data">Draft</span>`;

                            let mainFoto = produk.foto_1 || produk.foto_2 || produk.foto_3;
                            let fotoHtml = mainFoto ?
                                `<img src="${baseUrl}${mainFoto}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(produk.nama_produk)}&background=random';">` :
                                `<span class="text-gray-400 font-medium text-xs">No Image</span>`;

                            const card = `
                            <div class="bg-white rounded-[1.5rem] p-5 border border-gray-100 shadow-sm flex flex-col sm:flex-row gap-5 relative hover:shadow-md transition-shadow">
                                <div class="w-full sm:w-28 h-40 sm:h-28 bg-[#D9D9D9] rounded-2xl flex items-center justify-center flex-shrink-0 overflow-hidden">${fotoHtml}</div>
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex flex-wrap gap-2 mb-2">
                                            <span class="bg-yellow-100/80 text-yellow-700 text-[10px] font-bold px-3 py-1 rounded-full capitalize">${produk.tipe_produk}</span>
                                            ${statusBadge}
                                        </div>
                                        <h4 class="font-bold text-gray-900 text-[15px] leading-snug mb-2 pr-2">${produk.nama_produk}</h4>
                                    </div>
                                    <div class="flex items-center justify-between mt-2">
                                        <p class="font-bold text-[#22C55E] text-[15px]">${formatHarga}</p>
                                        <div class="flex items-center gap-3">
                                            <button onclick="openDeleteModal(${produk.id})" class="text-gray-400 hover:text-red-500 p-1"><i data-lucide="trash-2" class="w-5 h-5"></i></button>
                                            <button onclick="openEditModal(${produk.id})" class="text-gray-400 hover:text-primary p-1"><i data-lucide="pencil" class="w-5 h-5"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                            grid.innerHTML += card;
                        });
                        lucide.createIcons();
                    } else {
                        grid.innerHTML =
                            `<div class="col-span-full flex flex-col items-center justify-center py-12 text-gray-500"><i data-lucide="package-x" class="w-8 h-8 mb-4"></i><p>Belum ada produk.</p></div>`;
                        lucide.createIcons();
                    }
                });
        }

        const katalogModalOverlay = document.getElementById('katalog-modal-overlay');
        const katalogModalBox = document.getElementById('katalog-modal-box');

        function openKatalogModal() {
            katalogModalOverlay.classList.remove('hidden');
            setTimeout(() => {
                katalogModalOverlay.classList.remove('opacity-0');
                katalogModalBox.classList.remove('opacity-0', 'scale-95');
                katalogModalBox.classList.add('opacity-100', 'scale-100');
            }, 10);
        }

        function closeKatalogModal() {
            katalogModalOverlay.classList.add('opacity-0');
            katalogModalBox.classList.remove('opacity-100', 'scale-100');
            katalogModalBox.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                katalogModalOverlay.classList.add('hidden');
                ['1', '2', '3'].forEach(n => {
                    const el = document.getElementById(`add_foto_${n}`);
                    if (el) el.value = '';
                    const container = document.getElementById(`add-foto-${n}-container`);
                    if (container) container.style.backgroundImage = 'none';
                });
            }, 300);
        }

        function validateImage(file) {
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            const maxSize = 2 * 1024 * 1024;
            if (!validTypes.includes(file.type)) {
                Swal.fire('Format Tidak Didukung!', 'Gunakan format JPG, JPEG, PNG, atau WEBP.', 'error');
                return false;
            }
            if (file.size > maxSize) {
                Swal.fire('Ukuran Terlalu Besar!', 'Maaf, ukuran maksimal foto adalah 2 MB.', 'error');
                return false;
            }
            return true;
        }

        ['1', '2', '3'].forEach(n => {
            const inp = document.getElementById(`add_foto_${n}`);
            if (inp) inp.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (!validateImage(file)) {
                        this.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => document.getElementById(`add-foto-${n}-container`).style
                        .backgroundImage = `url('${e.target.result}')`;
                    reader.readAsDataURL(file);
                }
            });
        });

        document.getElementById('btn_submit_tambah').addEventListener('click', function(e) {
            e.preventDefault();
            if (!currentUmkmId) return Swal.fire('Error', 'ID Usaha tidak valid.', 'error');

            const formData = new FormData();
            formData.append('umkm_id', currentUmkmId);
            formData.append('nama_produk', document.getElementById('add_nama_produk').value);
            formData.append('harga_satuan', document.getElementById('add_harga_satuan').value);
            formData.append('deskripsi', document.getElementById('add_deskripsi').value);
            formData.append('no_whatsapp', document.getElementById('add_whatsapp').value);
            formData.append('username_ig', document.getElementById('add_ig').value);
            formData.append('username_facebook', document.getElementById('add_fb').value);
            formData.append('link_shopee', document.getElementById('add_shopee').value);
            formData.append('link_tokopedia', document.getElementById('add_tokopedia').value);

            for (let i = 1; i <= 3; i++) {
                const file = document.getElementById(`add_foto_${i}`).files[0];
                if (file) formData.append(`foto_${i}`, file);
            }

            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Memproses...';
            btn.disabled = true;

            fetch('/katalog-produk/store', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            }).then(r => {
                if (r.status === 413) throw new Error("413");
                return r.json();
            }).then(res => {
                if (res.status === 'success' || res.id) {
                    Swal.fire('Berhasil', 'Produk berhasil diajukan.', 'success');
                    closeKatalogModal();
                    loadKatalogProduk(currentUmkmId);
                } else if (res.errors) {
                    let errs = Object.values(res.errors).flat().join('<br>');
                    Swal.fire({
                        title: 'Validasi Gagal',
                        html: errs,
                        icon: 'error'
                    });
                } else {
                    Swal.fire('Gagal', res.message || 'Terjadi kesalahan sistem.', 'error');
                }
            }).catch(e => {
                if (e.message === "413") Swal.fire('File Terlalu Besar!',
                    'Total ukuran file melebihi batas server (2MB).', 'error');
                else Swal.fire('Error', 'Gagal menghubungi server.', 'error');
            }).finally(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
        });

        const editModalOverlay = document.getElementById('edit-modal-overlay');
        const editModalBox = document.getElementById('edit-modal-box');
        let editProductId = null;
        let currentPhotoIndex = 1;
        let existingPhotos = {
            1: null,
            2: null,
            3: null
        };
        let newPhotos = {
            1: null,
            2: null,
            3: null
        };

        function openEditModal(id) {
            const produk = globalProduks.find(p => p.id === id);
            if (!produk) return;

            const displayData = produk.draft_data ? produk.draft_data : produk;
            editProductId = id;

            document.getElementById('edit_nama_produk').value = displayData.nama_produk || '';
            document.getElementById('edit_tipe_produk').value = produk.tipe_produk || '';
            document.getElementById('edit_harga_satuan').value = displayData.harga_satuan || '';
            document.getElementById('edit_deskripsi').value = displayData.deskripsi || '';
            document.getElementById('edit_whatsapp').value = displayData.no_whatsapp || '';
            document.getElementById('edit_ig').value = displayData.username_ig || '';
            document.getElementById('edit_fb').value = displayData.username_facebook || '';
            document.getElementById('edit_shopee').value = displayData.link_shopee || '';
            document.getElementById('edit_tokopedia').value = displayData.link_tokopedia || '';

            existingPhotos = {
                1: displayData.foto_1 ? baseUrl + displayData.foto_1 : null,
                2: displayData.foto_2 ? baseUrl + displayData.foto_2 : null,
                3: displayData.foto_3 ? baseUrl + displayData.foto_3 : null
            };
            newPhotos = {
                1: null,
                2: null,
                3: null
            };
            currentPhotoIndex = 1;
            renderPhotoSlide();

            editModalOverlay.classList.remove('hidden');
            setTimeout(() => {
                editModalOverlay.classList.remove('opacity-0');
                editModalBox.classList.remove('opacity-0', 'scale-95');
                editModalBox.classList.add('opacity-100', 'scale-100');
            }, 10);
        }

        function renderPhotoSlide() {
            document.getElementById('indicator_foto').innerText = currentPhotoIndex;
            document.getElementById('label-edit-foto').innerText = "Ubah Foto " + currentPhotoIndex;
            const container = document.getElementById('edit-foto-container');
            if (newPhotos[currentPhotoIndex]) {
                const reader = new FileReader();
                reader.onload = (e) => container.style.backgroundImage = `url('${e.target.result}')`;
                reader.readAsDataURL(newPhotos[currentPhotoIndex]);
            } else if (existingPhotos[currentPhotoIndex]) {
                container.style.backgroundImage = `url('${existingPhotos[currentPhotoIndex]}')`;
            } else {
                container.style.backgroundImage = `none`;
            }
        }

        document.getElementById('btn-prev-foto').addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            currentPhotoIndex = currentPhotoIndex > 1 ? currentPhotoIndex - 1 : 3;
            renderPhotoSlide();
        });
        document.getElementById('btn-next-foto').addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            currentPhotoIndex = currentPhotoIndex < 3 ? currentPhotoIndex + 1 : 1;
            renderPhotoSlide();
        });
        document.getElementById('edit_foto').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (!validateImage(file)) {
                    this.value = '';
                    return;
                }
                newPhotos[currentPhotoIndex] = file;
                renderPhotoSlide();
            }
        });

        function closeEditModal() {
            editModalOverlay.classList.add('opacity-0');
            editModalBox.classList.remove('opacity-100', 'scale-100');
            editModalBox.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                editModalOverlay.classList.add('hidden');
            }, 300);
        }

        document.getElementById('btn_submit_edit').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Perubahan akan diverifikasi oleh Admin terlebih dahulu.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#009FF9',
                confirmButtonText: 'Ya, Simpan'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('nama_produk', document.getElementById('edit_nama_produk').value);
                    formData.append('harga_satuan', document.getElementById('edit_harga_satuan').value);
                    formData.append('deskripsi', document.getElementById('edit_deskripsi').value);
                    formData.append('no_whatsapp', document.getElementById('edit_whatsapp').value);
                    formData.append('username_ig', document.getElementById('edit_ig').value);
                    formData.append('username_facebook', document.getElementById('edit_fb').value);
                    formData.append('link_shopee', document.getElementById('edit_shopee').value);
                    formData.append('link_tokopedia', document.getElementById('edit_tokopedia').value);

                    for (let i = 1; i <= 3; i++) {
                        if (newPhotos[i]) formData.append(`foto_${i}`, newPhotos[i]);
                    }

                    const btn = this;
                    btn.disabled = true;

                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    fetch(`/katalog-produk/update/${editProductId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
                            'Accept': 'application/json'
                        },
                        body: formData
                    }).then(r => {
                        if (r.status === 413) throw new Error("413");
                        return r.json();
                    }).then(res => {
                        if (res.status === 'success') {
                            Swal.fire('Berhasil', res.message, 'success');
                            closeEditModal();
                            loadKatalogProduk(currentUmkmId);
                        } else if (res.errors) {
                            let errs = Object.values(res.errors).flat().join('<br>');
                            Swal.fire({
                                title: 'Validasi Gagal',
                                html: errs,
                                icon: 'error'
                            });
                        } else {
                            Swal.fire('Gagal', res.message || 'Terjadi kesalahan.', 'error');
                        }
                    }).catch(e => {
                        if (e.message === "413") Swal.fire('File Terlalu Besar!',
                            'Ukuran foto melebihi batas server (2MB).', 'error');
                        else Swal.fire('Error', 'Gagal menghubungi server.', 'error');
                    }).finally(() => btn.disabled = false);
                }
            });
        });

        const deleteModalOverlay = document.getElementById('delete-modal-overlay');
        const deleteModalBox = document.getElementById('delete-modal-box');
        let productToDelete = null;

        function openDeleteModal(id) {
            productToDelete = id;
            deleteModalOverlay.classList.remove('hidden');
            setTimeout(() => {
                deleteModalOverlay.classList.remove('opacity-0');
                deleteModalBox.classList.remove('opacity-0', 'scale-95');
                deleteModalBox.classList.add('opacity-100', 'scale-100');
            }, 10);
        }

        function closeDeleteModal() {
            productToDelete = null;
            deleteModalOverlay.classList.add('opacity-0');
            deleteModalBox.classList.remove('opacity-100', 'scale-100');
            deleteModalBox.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                deleteModalOverlay.classList.add('hidden');
            }, 300);
        }

        document.getElementById('btn-confirm-delete').addEventListener('click', function() {
            const btn = this;
            btn.disabled = true;
            fetch(`/katalog-produk/delete/${productToDelete}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(res => {
                Swal.fire('Terhapus', 'Produk berhasil dihapus.', 'success');
                closeDeleteModal();
                loadKatalogProduk(currentUmkmId);
            }).finally(() => btn.disabled = false);
        });
    </script>
@endpush
