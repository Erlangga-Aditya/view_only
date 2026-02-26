@extends('layouts.master')

@section('title', 'Dashboard Usaha - UMKM Hub')
@section('header_title', 'Usaha Anda')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6 sm:mb-8">
        <div class="relative w-full sm:w-96">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
            </div>
            <input type="text" placeholder="Cari usaha.."
                class="block w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all shadow-sm">
        </div>

        <button onclick="openAddUsahaModal()"
            class="flex items-center justify-center gap-2 bg-primary hover:bg-blue-600 text-white px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm shadow-blue-200 w-full sm:w-auto">
            <i data-lucide="plus" class="w-5 h-5"></i>
            <span>Tambah Usaha Baru</span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        <div
            class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2 bg-blue-50 text-primary rounded-lg">
                    <i data-lucide="store" class="w-5 h-5"></i>
                </div>
                <h3 class="text-gray-500 font-medium text-sm">Total Usaha</h3>
            </div>
            <p class="text-3xl sm:text-4xl font-bold text-gray-800">12</p>
        </div>

        <div
            class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2 bg-green-50 text-green-600 rounded-lg">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
                <h3 class="text-gray-500 font-medium text-sm">Total Produk</h3>
            </div>
            <p class="text-3xl sm:text-4xl font-bold text-gray-800">348</p>
        </div>

        <div
            class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                    <i data-lucide="layout-grid" class="w-5 h-5"></i>
                </div>
                <h3 class="text-gray-500 font-medium text-sm">Total Katalog Tampil</h3>
            </div>
            <p class="text-3xl sm:text-4xl font-bold text-gray-800">45</p>
        </div>
    </div>
@endsection

@section('modals')
    <div id="modal-overlay"
        class="fixed inset-0 z-[100] hidden bg-gray-900/60 backdrop-blur-sm transition-opacity duration-300 opacity-0 flex items-center justify-center p-2 sm:p-4 md:p-6">
        <div id="modal-box"
            class="w-full max-w-3xl max-h-[95vh] sm:max-h-[90vh] bg-transparent flex flex-col transform scale-95 transition-all duration-300 opacity-0 relative">
            <button onclick="closeAddUsahaModal()"
                class="absolute top-0 right-0 sm:top-2 sm:right-2 md:top-4 md:right-4 z-20 w-8 h-8 flex items-center justify-center bg-gray-800/50 hover:bg-gray-800/80 text-white rounded-full transition-colors translate-x-2 -translate-y-2 sm:translate-x-0 sm:translate-y-0">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-1 sm:p-2 md:p-6 space-y-4 sm:space-y-6">
                <div
                    class="bg-white rounded-[20px] overflow-hidden border border-gray-200/60 shadow-md relative mt-2 sm:mt-0">
                    <div class="h-20 sm:h-24 bg-gradient-to-r from-[#179EE0] to-[#25A9EA]"></div>
                    <div
                        class="px-4 sm:px-8 pb-4 sm:pb-6 flex flex-col sm:flex-row items-center sm:items-end gap-3 sm:gap-5 text-center sm:text-left">
                        <div
                            class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-full border-4 border-white -mt-10 sm:-mt-12 flex flex-col items-center justify-center text-gray-400 cursor-pointer hover:bg-gray-200 transition-colors z-10 relative shrink-0">
                            <span
                                class="text-[9px] sm:text-[10px] font-medium leading-tight text-center">Logo<br>Usaha</span>
                            <i data-lucide="plus" class="w-3 h-3 sm:w-4 sm:h-4 mt-0.5"></i>
                        </div>
                        <div class="pb-1">
                            <h2 class="text-xl sm:text-[22px] font-bold text-gray-800 leading-tight">User UMKM</h2>
                            <p class="text-gray-500 text-xs sm:text-sm">User@kediri.go.id</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[20px] p-5 sm:p-8 border border-gray-200/60 shadow-md">
                    <div class="flex items-center gap-3 sm:gap-4 mb-5 sm:mb-7">
                        <div class="p-2 sm:p-2.5 bg-gray-100 rounded-xl text-gray-600">
                            <i data-lucide="store" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-900">Informasi Usaha</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-5 sm:mb-6">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-500 mb-2">Nama Usaha /
                                Merek</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i data-lucide="briefcase" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <input type="text" placeholder="Contoh: Sambal Pecel Murni"
                                    class="block w-full pl-10 pr-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-500 mb-2">Bidang Usaha</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i data-lucide="tag" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <select
                                    class="block w-full pl-10 pr-10 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none font-semibold text-gray-800">
                                    <option>Pilih Bidang Usaha</option>
                                    <option>Kuliner</option>
                                    <option>Fashion</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center pointer-events-none">
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <label
                        class="flex items-start gap-3 bg-[#D4EFFF] border border-[#A1DEFF] rounded-xl p-3 sm:p-4 mb-5 sm:mb-6 cursor-pointer hover:bg-[#C2E8FF] transition-colors">
                        <input type="checkbox"
                            class="mt-0.5 sm:mt-1 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/50 cursor-pointer shrink-0">
                        <div>
                            <p class="text-xs sm:text-sm font-semibold text-[#0092E4]">Alamat usaha sama dengan alamat rumah
                            </p>
                            <p class="text-[10px] sm:text-xs text-[#52ACDE] mt-0.5">Centang kotak ini jika lokasi usaha Anda
                                berada di alamat yang sama dengan tempat tinggal.</p>
                        </div>
                    </label>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mb-5 sm:mb-6">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-500 mb-2">Alamat Usaha</label>
                            <div class="relative">
                                <div class="absolute top-3 sm:top-3.5 left-3.5 pointer-events-none">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <textarea placeholder="Masukkan detail alamat" rows="4"
                                    class="block w-full pl-10 pr-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none text-gray-700"></textarea>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4 sm:gap-6">
                            <div>
                                <label class="block text-[11px] sm:text-xs font-bold text-gray-500 mb-2">Kecamatan</label>
                                <div class="relative">
                                    <select
                                        class="block w-full px-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none font-semibold text-gray-800">
                                        <option>Pilih Kecamatan</option>
                                    </select>
                                    <div
                                        class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center pointer-events-none">
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] sm:text-xs font-bold text-gray-500 mb-2">Desa /
                                    Kelurahan</label>
                                <div class="relative">
                                    <select
                                        class="block w-full px-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none font-semibold text-gray-800">
                                        <option>Pilih Desa / Kelurahan</option>
                                    </select>
                                    <div
                                        class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center pointer-events-none">
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-500 mb-2">Deskripsi Lengkap</label>
                        <textarea placeholder="Masukkan deskripsi lengkap" rows="3"
                            class="block w-full px-4 py-2.5 sm:py-3 bg-white border-2 border-[#009FF9] rounded-xl text-sm outline-none transition-all resize-none text-gray-700 shadow-[0_0_0_3px_rgba(0,159,249,0.1)]"></textarea>
                    </div>
                </div>

                <div class="bg-white rounded-[20px] p-5 sm:p-8 border border-gray-200/60 shadow-md">
                    <div class="flex items-center gap-3 sm:gap-4 mb-5 sm:mb-7">
                        <div class="p-2 sm:p-2.5 bg-gray-100 rounded-xl text-gray-600 relative">
                            <i data-lucide="store" class="w-5 h-5 sm:w-6 h-6"></i>
                            <div class="absolute -bottom-1 -right-1 bg-white rounded-full">
                                <i data-lucide="plus" class="w-3 h-3 text-gray-800"></i>
                            </div>
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-900">Kelengkapan Berkas</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label
                                class="block text-[10px] sm:text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">Nomor
                                NIB</label>
                            <input type="text" placeholder="Masukkan 13 digit NIB"
                                class="block w-full px-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] sm:text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">Dokumen
                                NIB (.PDF/.JPG)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i data-lucide="upload" class="w-4 h-4 text-gray-400"></i>
                                </div>
                                <input type="file" id="upload-nib" class="hidden">
                                <label for="upload-nib"
                                    class="block w-full pl-10 pr-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-400 cursor-pointer hover:bg-gray-50 transition-colors truncate">
                                    Klik untuk upload file..
                                </label>
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] sm:text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">NOMOR
                                PIRT</label>
                            <input type="text" placeholder="Masukkan nomor PIRT"
                                class="block w-full px-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] sm:text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">KBLI</label>
                            <input type="text" placeholder="Masukkan nomor KBLI"
                                class="block w-full px-4 py-2.5 sm:py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white rounded-[20px] p-5 sm:p-6 border border-gray-200/60 shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full border-[1.5px] border-[#009FF9] text-[#009FF9] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span class="text-xs sm:text-sm text-gray-600">Pastikan data anda sudah <span
                                class="font-bold text-[#009FF9]">Valid</span></span>
                    </div>
                    <button
                        class="w-full sm:w-auto bg-[#009FF9] hover:bg-[#008AE6] text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-full font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-lg shadow-blue-200/50">
                        Daftarkan Usaha Anda
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@stack('scripts')
<script>
    const modalOverlay = document.getElementById('modal-overlay');
    const modalBox = document.getElementById('modal-box');

    function openAddUsahaModal() {
        modalOverlay.classList.remove('hidden');
        setTimeout(() => {
            modalOverlay.classList.remove('opacity-0');
            modalBox.classList.remove('opacity-0', 'scale-95');
            modalBox.classList.add('opacity-100', 'scale-100');
        }, 10);
    }

    function closeAddUsahaModal() {
        modalOverlay.classList.add('opacity-0');
        modalBox.classList.remove('opacity-100', 'scale-100');
        modalBox.classList.add('opacity-0', 'scale-95');

        setTimeout(() => {
            modalOverlay.classList.add('hidden');
        }, 300);
    }

    modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) closeAddUsahaModal();
    });
</script>
