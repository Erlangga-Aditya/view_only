@extends('layouts.master')

@section('title', 'Tambah Usaha Baru - UMKM Hub')
@section('header_title', 'Tambah Usaha Baru')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6 pb-8">

        <a href="{{ route('user.dashboard') }}"
            class="inline-flex items-center gap-2 text-gray-500 hover:text-primary transition-colors font-medium text-sm mb-2 group">
            <i data-lucide="arrow-left" class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform"></i>
            Kembali ke Dashboard
        </a>

        <div class="bg-white rounded-[20px] overflow-hidden border border-gray-200/60 shadow-sm relative">
            <div class="h-24 sm:h-32 bg-gradient-to-r from-[#179EE0] to-[#25A9EA]"></div>

            <div
                class="px-5 sm:px-8 pb-6 sm:pb-8 flex flex-col sm:flex-row items-center sm:items-end gap-4 sm:gap-6 text-center sm:text-left">
                <div
                    class="w-24 h-24 sm:w-32 sm:h-32 bg-gray-100 rounded-full border-4 border-white -mt-12 sm:-mt-16 flex flex-col items-center justify-center text-gray-400 cursor-pointer hover:bg-gray-200 transition-colors z-10 relative flex-shrink-0 shadow-sm">
                    <span class="text-[10px] sm:text-[11px] font-medium leading-tight text-center">Logo Usaha</span>
                    <i data-lucide="plus" class="w-5 h-5 mt-1"></i>
                </div>

                <div class="pb-1 sm:pb-2">
                    <h2 class="text-xl sm:text-[24px] font-bold text-gray-800 leading-tight">User UMKM</h2>
                    <p class="text-gray-500 text-sm mt-1">User@kediri.go.id</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[20px] p-5 sm:p-8 border border-gray-200/60 shadow-sm">
            <div class="flex items-center gap-3 sm:gap-4 mb-6 sm:mb-8 border-b border-gray-100 pb-5">
                <div class="p-2 sm:p-3 bg-gray-50 rounded-xl text-gray-600 border border-gray-100">
                    <i data-lucide="store" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Informasi Usaha</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 mb-5 sm:mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Nama Usaha / Merek</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="briefcase" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="text" id="nama_usaha" placeholder="Contoh: Sambal Pecel Murni Pedas"
                            class="block w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700 hover:border-gray-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Bidang Usaha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="tag" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <select id="bidang_id"
                            class="block w-full pl-11 pr-10 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none font-semibold text-gray-800 hover:border-gray-300">
                            <option value="">Pilih Bidang Usaha</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <label
                class="flex items-start gap-3 bg-[#D4EFFF] border border-[#A1DEFF] rounded-xl p-4 sm:p-5 mb-5 sm:mb-6 cursor-pointer hover:bg-[#C2E8FF] transition-colors">
                <input type="checkbox"
                    class="mt-1 flex-shrink-0 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/50 cursor-pointer">
                <div>
                    <p class="text-sm font-semibold text-[#0092E4] leading-tight sm:leading-normal">Alamat usaha sama dengan
                        alamat rumah</p>
                    <p class="text-xs sm:text-[13px] text-[#52ACDE] mt-1.5">Centang kotak ini jika lokasi usaha Anda berada
                        di alamat yang sama dengan tempat tinggal.</p>
                </div>
            </label>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 mb-5 sm:mb-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Alamat Usaha</label>
                    <div class="relative h-full">
                        <div class="absolute top-4 left-4 pointer-events-none">
                            <i data-lucide="map-pin" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <textarea id="alamat_usaha" placeholder="Masukkan detail alamat lengkap" rows="5"
                            class="block w-full h-full min-h-[120px] pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none text-gray-700 hover:border-gray-300"></textarea>
                    </div>
                </div>
                <div class="flex flex-col gap-5 sm:gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-2">Kecamatan</label>
                        <div class="relative">
                            <select id="kecamatan_id"
                                class="block w-full px-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none font-semibold text-gray-800 hover:border-gray-300">
                                <option value="">Pilih Kecamatan</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 mb-2">Desa / Kelurahan</label>
                        <div class="relative">
                            <select id="desa_id"
                                class="block w-full px-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none font-semibold text-gray-800 hover:border-gray-300">
                                <option value="">Pilih Desa / Kelurahan</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2">Deskripsi Lengkap</label>
                <textarea id="deskripsi_usaha" placeholder="Masukkan deskripsi lengkap mengenai produk atau usaha anda" rows="4"
                    class="block w-full px-4 py-3.5 bg-white border-2 border-[#009FF9] rounded-xl text-sm outline-none transition-all resize-none text-gray-700 shadow-[0_0_0_3px_rgba(0,159,249,0.1)]"></textarea>
            </div>
        </div>

        <div class="bg-white rounded-[20px] p-5 sm:p-8 border border-gray-200/60 shadow-md">
            <div class="flex items-center gap-3 sm:gap-4 mb-6 sm:mb-8 border-b border-gray-100 pb-5">
                <div class="p-2 sm:p-3 bg-gray-50 rounded-xl text-gray-600 border border-gray-100 relative">
                    <i data-lucide="store" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    <div class="absolute -bottom-1.5 -right-1.5 bg-white rounded-full p-0.5">
                        <i data-lucide="plus" class="w-3.5 h-3.5 text-gray-800"></i>
                    </div>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-gray-900">Dokumen Perizinan</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">Nomor Induk Berusaha
                        (NIB)</label>
                    <input type="text" id="nib" placeholder="Masukkan 13 digit NIB"
                        class="block w-full px-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700 hover:border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">Dokumen NIB
                        (.PDF/.JPG)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="upload" class="w-4 h-4 text-gray-400"></i>
                        </div>
                        <input type="file" id="upload-nib" class="hidden" accept=".pdf,.jpg,.jpeg,.png">
                        <label for="upload-nib" id="label-upload-nib"
                            class="block w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm text-gray-400 cursor-pointer hover:bg-gray-100 transition-colors truncate hover:border-gray-300">
                            Klik untuk upload file..
                        </label>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">NOMOR PIRT</label>
                    <input type="text" id="pirt" placeholder="Masukkan nomor PIRT"
                        class="block w-full px-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700 hover:border-gray-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2 uppercase tracking-wider">KBLI</label>
                    <input type="text" id="kbli" placeholder="Masukkan nomor KBLI"
                        class="block w-full px-4 py-3.5 bg-gray-50/50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700 hover:border-gray-300">
                </div>
            </div>
        </div>

        <div
            class="bg-white rounded-[20px] p-5 sm:p-6 border border-gray-200/60 shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div
                    class="w-6 h-6 sm:w-8 sm:h-8 rounded-full border-[1.5px] border-[#009FF9] text-[#009FF9] flex items-center justify-center flex-shrink-0">
                    <i data-lucide="check" class="w-3 h-3 sm:w-4 sm:h-4"></i>
                </div>
                <span class="text-xs sm:text-sm text-gray-600">Pastikan data anda sudah <span
                        class="font-bold text-[#009FF9]">Valid</span></span>
            </div>
            <button id="btn_submit_usaha"
                class="w-full sm:w-auto bg-[#009FF9] hover:bg-[#008AE6] text-white px-6 sm:px-10 py-3.5 sm:py-4 rounded-full font-bold text-sm sm:text-base flex items-center justify-center gap-2 transition-all shadow-lg shadow-blue-200/50 group">
                <span>Daftarkan Usaha Anda</span>
                <i data-lucide="chevron-right"
                    class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"></i>
            </button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('upload-nib').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Klik untuk upload file..';
            document.getElementById('label-upload-nib').textContent = fileName;
            document.getElementById('label-upload-nib').classList.remove('text-gray-400');
            document.getElementById('label-upload-nib').classList.add('text-gray-700');
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Ambil Data Bidang Usaha
            fetch('/get-bidang')
                .then(response => response.json())
                .then(res => {
                    const selectBidang = document.getElementById('bidang_id');
                    const dataBidang = res.data || res;
                    dataBidang.forEach(item => {
                        selectBidang.innerHTML +=
                            `<option value="${item.id}">${item.nama_bidang}</option>`;
                    });
                })
                .catch(error => console.error(error));

            // Ambil Data Kecamatan
            fetch('/fetch-kecamatan')
                .then(response => response.json())
                .then(res => {
                    const selectKecamatan = document.getElementById('kecamatan_id');
                    const dataKecamatan = res.data || res;
                    dataKecamatan.forEach(item => {
                        selectKecamatan.innerHTML +=
                            `<option value="${item.id}">${item.nama_kecamatan}</option>`;
                    });
                })
                .catch(error => console.error(error));

            // Event Change Kecamatan untuk mengambil Desa
            document.getElementById('kecamatan_id').addEventListener('change', function() {
                const kecamatanId = this.value;
                const selectDesa = document.getElementById('desa_id');

                selectDesa.innerHTML = '<option value="">Pilih Desa / Kelurahan</option>';

                if (kecamatanId && kecamatanId !== '') {
                    fetch(`/fetch-desa/${kecamatanId}`)
                        .then(response => response.json())
                        .then(res => {
                            const dataDesa = res.data || res;
                            dataDesa.forEach(item => {
                                selectDesa.innerHTML +=
                                    `<option value="${item.id}">${item.nama_desa}</option>`;
                            });
                        })
                        .catch(error => console.error(error));
                }
            });

            // Submit Data
            document.getElementById('btn_submit_usaha').addEventListener('click', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Konfirmasi Pendaftaran',
                    text: "Apakah Anda yakin semua data usaha sudah benar?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#009FF9',
                    cancelButtonColor: '#B5B5B5',
                    confirmButtonText: 'Ya, Daftarkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const formData = new FormData();
                        formData.append('nama_usaha', document.getElementById('nama_usaha').value);
                        formData.append('bidang_id', document.getElementById('bidang_id').value);
                        formData.append('alamat_usaha', document.getElementById('alamat_usaha')
                            .value);
                        formData.append('kecamatan_id', document.getElementById('kecamatan_id')
                            .value);
                        formData.append('desa_id', document.getElementById('desa_id').value);
                        formData.append('deskripsi_usaha', document.getElementById(
                            'deskripsi_usaha').value);
                        formData.append('nib', document.getElementById('nib').value);
                        formData.append('pirt', document.getElementById('pirt').value);
                        formData.append('kbli', document.getElementById('kbli').value);

                        const fileInput = document.getElementById('upload-nib');
                        if (fileInput.files.length > 0) {
                            formData.append('foto_nib', fileInput.files[0]);
                        }

                        const btnSubmit = document.getElementById('btn_submit_usaha');
                        const originalBtnContent = btnSubmit.innerHTML;
                        btnSubmit.innerHTML =
                            '<i data-lucide="loader" class="w-5 h-5 animate-spin"></i> <span>Memproses...</span>';
                        btnSubmit.disabled = true;
                        lucide.createIcons();

                        const csrfToken = document.querySelector('meta[name="csrf-token"]')
                            .getAttribute('content');

                        fetch('/tambah-usaha', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: formData
                            })
                            .then(response => response.json().then(data => ({
                                status: response.status,
                                body: data
                            })))
                            .then(result => {
                                if (result.status === 201 || result.status === 200) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Pendaftaran Berhasil!',
                                        text: 'Data usaha Anda telah tersimpan di sistem.',
                                        confirmButtonColor: '#009FF9'
                                    }).then(() => {
                                        window.location.href = '/user/dashboard';
                                    });
                                } else if (result.status === 422) {
                                    let errorMessages = '';
                                    for (const [field, messages] of Object.entries(result.body
                                            .errors)) {
                                        errorMessages += `${messages[0]}<br>`;
                                    }
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Data Tidak Valid',
                                        html: errorMessages ||
                                            'Pastikan semua data wajib sudah terisi.',
                                        confirmButtonColor: '#009FF9'
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Pendaftaran Gagal',
                                        text: 'Terjadi kesalahan pada server: ' + (
                                            result.body.message || ''),
                                        confirmButtonColor: '#009FF9'
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Koneksi Terputus',
                                    text: 'Gagal terhubung ke server. Periksa koneksi internet Anda.',
                                    confirmButtonColor: '#009FF9'
                                });
                            })
                            .finally(() => {
                                btnSubmit.innerHTML = originalBtnContent;
                                btnSubmit.disabled = false;
                                lucide.createIcons();
                            });
                    }
                });
            });
        });
    </script>
@endpush
