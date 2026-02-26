@extends('layouts.master')

@section('title', 'Pengaturan Profile - UMKM Hub')
@section('header_title', 'Pengaturan Profile')

@section('content')
    <div class="fixed bottom-6 right-6 z-[100] flex flex-col gap-3 pointer-events-none">
        @if (session('success'))
            <div id="flash-success"
                class="bg-[#0B9556] text-white px-6 py-4 rounded-xl flex items-center gap-3 shadow-2xl transition-opacity duration-500 pointer-events-auto">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <p class="font-medium text-sm">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div id="flash-error"
                class="bg-[#FD4040] text-white px-6 py-4 rounded-xl flex items-center gap-3 shadow-2xl transition-opacity duration-500 pointer-events-auto">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                <p class="font-medium text-sm">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-6 pb-8">
        <div class="w-full lg:w-[350px] flex flex-col gap-6 flex-shrink-0">
            <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="h-[120px] w-full relative bg-[#0193DE]">
                    <img src="https://images.unsplash.com/photo-1557683311-eac922347aa1?auto=format&fit=crop&q=80&w=1000"
                        alt="Banner Background" class="w-full h-full object-cover">
                </div>

                <div class="px-6 pb-8 relative flex flex-col items-start text-left">
                    <div class="relative -mt-[52px] mb-3 pl-2">
                        <div
                            class="w-[104px] h-[104px] rounded-full border-[5px] border-white shadow-sm overflow-hidden bg-gray-100 relative">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=200&h=200"
                                alt="Avatar Profile" class="w-full h-full object-cover">
                        </div>
                        <button
                            class="absolute bottom-0 right-0 w-8 h-8 bg-[#0193DE] text-white rounded-full flex items-center justify-center border-[2.5px] border-white hover:bg-blue-600 transition-colors z-10 shadow-sm translate-x-1 translate-y-1">
                            <i data-lucide="camera" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <div class="pl-2">
                        <h2 class="text-[22px] font-extrabold text-gray-900 mt-1">
                            {{ $ProfileData['nama_lengkap'] ?? 'Bahlil' }}
                        </h2>
                        <span
                            class="mt-2 bg-[#E1F2FB] text-[#0193DE] font-semibold text-xs px-4 py-1.5 rounded-full inline-block">
                            @switch($ProfileData['status'] ?? 0)
                                @case(0)
                                    Pending
                                @break

                                @case(1)
                                    Verified
                                @break

                                @case(2)
                                    Verifikasi Ulang
                                @break

                                @case(3)
                                    Rejected
                                @break

                                @default
                                    Tidak Diketahui
                            @endswitch
                        </span>
                    </div>

                    <div class="w-full h-px bg-gray-100 my-6"></div>

                    <div class="w-full flex flex-col gap-4 text-left px-2">
                        <div class="flex items-center gap-4 text-sm text-gray-700">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-50 text-[#0193DE] flex items-center justify-center flex-shrink-0">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <span class="truncate font-medium">{{ $ProfileData['email'] ?? '-' }}</span>
                        </div>
                        <div class="flex items-center gap-4 text-sm text-gray-700">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-50 text-[#0193DE] flex items-center justify-center flex-shrink-0">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <span class="font-medium">{{ $ProfileData['no_wa'] ?? '-' }}</span>
                        </div>
                        <div class="flex items-start gap-4 text-sm text-gray-700">
                            <div
                                class="w-8 h-8 rounded-full bg-blue-50 text-[#0193DE] flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                            </div>
                            <span class="leading-relaxed font-medium">{{ $ProfileData['detail_alamat'] ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-darkcard text-white rounded-[1.5rem] p-6 relative overflow-hidden shadow-lg">
                <div class="absolute -bottom-6 -right-6 text-white/5 pointer-events-none">
                    <i data-lucide="shield-check" class="w-32 h-32"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-1">Status Akun</h3>
                    <p class="text-[13px] text-gray-400 font-medium">Profile Anda Sudah Lengkap 80%</p>
                    <div class="w-full bg-gray-700/50 rounded-full h-2.5 mt-5 mb-4 overflow-hidden">
                        <div class="bg-[#0193DE] h-2.5 rounded-full w-[80%] relative shadow-[0_0_10px_rgba(1,147,222,0.5)]">
                        </div>
                    </div>
                    <a href="#"
                        class="text-[#0193DE] hover:text-blue-400 text-sm font-semibold transition-colors">Lengkapi
                        Sekarang</a>
                </div>
            </div>
        </div>

        <div class="flex-1 bg-white rounded-[1.5rem] shadow-sm border border-gray-100 p-6 sm:p-8">
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <i data-lucide="user-pen" class="w-6 h-6 text-[#0193DE]"></i>
                    <h2 class="text-xl sm:text-[22px] font-extrabold text-gray-900">Edit Data Diri</h2>
                </div>
                <p class="text-[13px] text-gray-500 font-medium">Pastikan informasi kontak Anda selalu <span
                        class="italic">"up-to-date"</span> untuk menerima notifikasi terbaru.</p>
            </div>

            <form action="{{ route('user.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">NIK</label>
                        <input type="text" name="nik" placeholder="Masukkan NIK Anda"
                            value="{{ $ProfileData['nik'] ?? '' }}"
                            class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" placeholder="Masukkan Nama Anda"
                            value="{{ $ProfileData['nama_lengkap'] ?? '' }}"
                            class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">WhatsApp</label>
                        <input type="text" name="no_wa" placeholder="Masukkan Nomor WhatsApp"
                            value="{{ $ProfileData['no_wa'] ?? '' }}"
                            class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">Email</label>
                        <input type="email" name="email" placeholder="Masukkan Email"
                            value="{{ $ProfileData['email'] ?? '' }}"
                            class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">Jenis Kelamin</label>
                        <div class="relative">
                            <select id="jenis_kelamin" name="jenis_kelamin"
                                class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none text-gray-700 cursor-pointer">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L"
                                    {{ ($ProfileData['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P"
                                    {{ ($ProfileData['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">Disabilitas</label>
                        <div class="relative">
                            <select id="disabilitas" name="disabilitas"
                                class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none text-gray-700 cursor-pointer">
                                <option value="0"
                                    {{ ($ProfileData['disabilitas'] ?? false) == false ? 'selected' : '' }}>Tidak</option>
                                <option value="1"
                                    {{ ($ProfileData['disabilitas'] ?? false) == true ? 'selected' : '' }}>Ya</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">Tanggal Lahir</label>
                        <div class="relative">
                            <input type="date" name="tanggal_lahir" value="{{ $ProfileData['tanggal_lahir'] ?? '' }}"
                                class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all text-gray-700">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-2">Kecamatan</label>
                        <div class="relative">
                            <select id="kecamatan_id" name="kecamatan_id"
                                class="block w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none text-gray-700 cursor-pointer">
                                <option value="">Pilih Kecamatan</option>
                                @foreach ($kecamatans as $kec)
                                    <option value="{{ $kec['id'] }}"
                                        {{ ($ProfileData['kecamatan_id'] ?? '') == $kec['id'] ? 'selected' : '' }}>
                                        {{ $kec['nama_kecamatan'] }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                            </div>
                        </div>
                    </div>

                    <div class="md:row-span-2 flex flex-col">
                        <label class="block text-xs font-bold text-gray-600 mb-2">Detail Alamat</label>
                        <textarea rows="6" name="detail_alamat"
                            class="block w-full flex-1 px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none text-gray-700">{{ $ProfileData['detail_alamat'] ?? '' }}</textarea>
                    </div>

                    <div class="flex flex-col justify-between h-full gap-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-2">Desa / Kelurahan</label>
                            <div class="relative">
                                <select id="desa_id" name="desa_id" disabled
                                    class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none text-gray-700 cursor-pointer">
                                    <option value="">Pilih Desa / kelurahan</option>
                                    @foreach ($desas as $desa)
                                        <option value="{{ $desa['id'] }}"
                                            {{ ($ProfileData['desa_id'] ?? '') == $desa['id'] ? 'selected' : '' }}>
                                            {{ $desa['nama_desa'] }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 mt-auto pt-4 md:pt-0">
                            <button type="button"
                                class="px-6 py-2.5 rounded-lg bg-gray-100 text-gray-600 font-bold text-sm hover:bg-gray-200 transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                class="flex-1 px-6 py-2.5 rounded-lg bg-[#0193DE] hover:bg-blue-600 text-white font-bold text-sm transition-colors shadow-md shadow-blue-200">
                                @if (($ProfileData['status'] ?? 0) == 0)
                                    Simpan Perubahan
                                @elseif(($ProfileData['status'] ?? 0) == 1)
                                    Update Data
                                @elseif(($ProfileData['status'] ?? 0) == 2)
                                    Ajukan Verifikasi Ulang
                                @else
                                    Simpan
                                @endif
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            ['flash-success', 'flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    setTimeout(() => {
                        el.classList.add('opacity-0');
                        setTimeout(() => el.remove(), 500);
                    }, 3500);
                }
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const selectKecamatan = document.getElementById('kecamatan_id');
            const selectDesa = document.getElementById('desa_id');
            const currentDesaId = "{{ $ProfileData['desa_id'] ?? '' }}";

            function fetchDesaList(kecamatanId, selectedDesaId = null) {
                selectDesa.disabled = false;
                selectDesa.classList.remove('bg-gray-50');
                selectDesa.classList.add('bg-white');
                selectDesa.innerHTML = '<option value="">Memuat data desa...</option>';

                fetch(`/fetch-desa/${kecamatanId}`)
                    .then(response => {
                        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
                        return response.json();
                    })
                    .then(result => {
                        selectDesa.innerHTML = '<option value="">Pilih Desa / kelurahan</option>';

                        if (result.status === 'success' && result.data.length > 0) {
                            result.data.forEach(desa => {
                                const option = document.createElement('option');
                                option.value = desa.id;
                                option.textContent = desa.nama_desa;
                                selectDesa.appendChild(option);
                            });

                            if (selectedDesaId) {
                                selectDesa.value = selectedDesaId;
                            }
                        } else {
                            selectDesa.innerHTML = '<option value="">Tidak ada desa ditemukan</option>';
                        }
                    })
                    .catch(error => {
                        console.error('Gagal mengambil data desa:', error);
                        selectDesa.innerHTML = '<option value="">Gagal memuat Data Desa</option>';
                    });
            }

            const initialKecamatanId = selectKecamatan.value;
            if (initialKecamatanId) {
                fetchDesaList(initialKecamatanId, currentDesaId);
            }

            selectKecamatan.addEventListener('change', function() {
                const selectedKecId = this.value;

                if (!selectedKecId) {
                    selectDesa.innerHTML = '<option value="">Pilih Desa / kelurahan</option>';
                    selectDesa.disabled = true;
                    selectDesa.classList.add('bg-gray-50');
                    selectDesa.classList.remove('bg-white');
                    return;
                }

                fetchDesaList(selectedKecId);
            });
        });
    </script>
@endpush
