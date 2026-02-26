@extends('layouts.admin-master')

@section('title', 'Verifikasi Akun - Admin')
@section('header_title', 'Verifikasi Akun')

@section('content')

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div
            class="bg-white rounded-2xl py-6 pr-6 pl-8 shadow-sm border border-gray-100 relative overflow-hidden flex flex-col justify-between hover:shadow-md transition">
            <div class="absolute left-0 top-0 bottom-0 w-2.5 bg-[#FDC040] rounded-r-full"></div>
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-xl bg-[#FFC855]/65 flex items-center justify-center shrink-0">
                    <i class="fas fa-clock text-[#C58500] text-xl"></i>
                </div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider uppercase">MENUNGGU REVIEW</h3>
            </div>
            <div>
                <p class="text-4xl font-bold text-black mb-1">{{ $stats['total_pending'] }}</p>
                <p class="text-black/30 text-sm font-semibold">Perlu tindakan segera</p>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl py-6 pr-6 pl-8 shadow-sm border border-gray-100 relative overflow-hidden flex flex-col justify-between hover:shadow-md transition">
            <div class="absolute left-0 top-0 bottom-0 w-2.5 bg-[#0B9556] rounded-r-full"></div>
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-xl bg-[#0B9556]/65 flex items-center justify-center shrink-0">
                    <div class="w-6 h-6 rounded-full bg-[#045932] flex items-center justify-center">
                        <i class="fas fa-check text-white text-[10px]"></i>
                    </div>
                </div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider uppercase">SETUJU</h3>
            </div>
            <div>
                <p class="text-4xl font-bold text-black mb-1">{{ $stats['total_verified'] }}</p>
                <p class="text-black/30 text-sm font-semibold">Total UMKM Terverifikasi</p>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl py-6 pr-6 pl-8 shadow-sm border border-gray-100 relative overflow-hidden flex flex-col justify-between hover:shadow-md transition">
            <div class="absolute left-0 top-0 bottom-0 w-2.5 bg-[#FD4040] rounded-r-full"></div>
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-xl bg-[#FD4040]/20 flex items-center justify-center shrink-0">
                    <i class="fas fa-times text-[#FD4040] text-xl"></i>
                </div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider uppercase">DITOLAK</h3>
            </div>
            <div>
                <p class="text-4xl font-bold text-black mb-1">{{ $stats['total_rejected'] }}</p>
                <p class="text-black/30 text-sm font-semibold">Riwayat Penolakan</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-black">Daftar Menunggu Review</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead class="bg-tableheader text-gray-700 font-semibold text-sm">
                    <tr>
                        <th class="py-4 px-6 tracking-wide font-semibold">Nama Lengkap</th>
                        <th class="py-4 px-6 tracking-wide font-semibold">Data User</th>
                        <th class="py-4 px-6 tracking-wide font-semibold">Tanggal Daftar</th>
                        <th class="py-4 px-6 tracking-wide font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach ($VerifikasiAkun as $item)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-6 font-semibold text-black">{{ $item['nama_lengkap'] }}</td>

                            <td class="py-4 px-6">
                                <button type="button" onclick="showDetail({{ json_encode($item) }})"
                                    class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 px-4 py-1.5 rounded-full text-xs font-bold hover:bg-blue-100 transition border border-blue-200">
                                    <i class="fas fa-eye"></i> Preview
                                </button>
                            </td>

                            <td class="py-4 px-6 text-black/50 text-sm">{{ $item['formatted_date'] }}</td>

                            <td class="py-4 px-6 text-center">
                                <div
                                    class="inline-flex items-center bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                                    <button type="button"
                                        onclick="confirmAccept('{{ $item['id'] }}', '{{ addslashes($item['nama_lengkap']) }}')"
                                        class="px-4 py-1.5 text-[#0073E6] hover:bg-blue-50 font-medium text-sm border-r border-gray-200 transition">
                                        Accept
                                    </button>
                                    <button type="button"
                                        onclick="handleReject('{{ $item['id'] }}', '{{ addslashes($item['nama_lengkap']) }}')"
                                        class="px-4 py-1.5 text-[#FD4040] hover:bg-red-50 font-medium text-sm transition">
                                        Reject
                                    </button>

                                    <form id="accept-form-{{ $item['id'] }}"
                                        action="{{ route('admin.verify.user', $item['id']) }}" method="POST"
                                        class="hidden">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                    </form>
                                    <form id="reject-form-{{ $item['id'] }}"
                                        action="{{ route('admin.verify.user', $item['id']) }}" method="POST"
                                        class="hidden">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <input type="hidden" name="catatan" id="catatan-{{ $item['id'] }}">
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modals')
    <div id="detailModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="relative w-[90%] max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300"
            id="detailBox">
            <div class="bg-primary px-6 py-4 flex justify-between items-center text-white">
                <h3 class="font-bold text-lg">Detail Data Pendaftar</h3>
                <button onclick="closeDetailModal()"
                    class="hover:bg-white/20 rounded-full w-8 h-8 flex items-center justify-center transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 max-h-[70vh] overflow-y-auto custom-scrollbar">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-6 text-sm">
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">NIK</p>
                        <p id="det-nik" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Nama Lengkap</p>
                        <p id="det-nama" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Tanggal Lahir</p>
                        <p id="det-tgl" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Jenis Kelamin</p>
                        <p id="det-jk" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Disabilitas</p>
                        <p id="det-disabilitas" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Email</p>
                        <p id="det-email" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">No. WA</p>
                        <p id="det-wa" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Kecamatan</p>
                        <p id="det-kec" class="font-semibold text-base">-</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Desa</p>
                        <p id="det-desa" class="font-semibold text-base">-</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-400 text-[10px] uppercase font-bold tracking-wider">Alamat Lengkap</p>
                        <p id="det-alamat" class="font-semibold text-base">-</p>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end">
                <button onclick="closeDetailModal()"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-xl font-bold hover:bg-gray-300 transition">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .swal-fast-pop-in {
            animation: swal-pop-in 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards !important;
        }

        .swal-fast-pop-out {
            animation: swal-pop-out 0.15s ease-in forwards !important;
        }

        @keyframes swal-pop-in {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes swal-pop-out {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            100% {
                transform: scale(0.8);
                opacity: 0;
            }
        }

        .swal2-confirm,
        .swal2-cancel {
            font-weight: 600 !important;
            padding: 0.6rem 1.5rem !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        const detailModal = document.getElementById('detailModal');
        const detailBox = document.getElementById('detailBox');

        function showDetail(data) {
            document.getElementById('det-nik').innerText = data.nik || '-';
            document.getElementById('det-nama').innerText = data.nama_lengkap || '-';
            document.getElementById('det-tgl').innerText = data.tanggal_lahir || '-';
            document.getElementById('det-jk').innerText = data.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
            document.getElementById('det-disabilitas').innerText = data.disabilitas ? 'Ya' : 'Tidak';
            document.getElementById('det-email').innerText = data.email || '-';
            document.getElementById('det-wa').innerText = data.no_wa || '-';

            if (data.wilayah_domisili) {
                document.getElementById('det-kec').innerText = data.wilayah_domisili.kecamatan || '-';
                document.getElementById('det-desa').innerText = data.wilayah_domisili.desa || '-';
                document.getElementById('det-alamat').innerText = data.wilayah_domisili.detail_alamat || '-';
            } else {
                document.getElementById('det-kec').innerText = '-';
                document.getElementById('det-desa').innerText = '-';
                document.getElementById('det-alamat').innerText = '-';
            }

            detailModal.classList.remove('hidden');
            setTimeout(() => {
                detailModal.classList.remove('opacity-0', 'pointer-events-none');
                detailBox.classList.remove('scale-95');
                detailBox.classList.add('scale-100');
            }, 10);
        }

        function closeDetailModal() {
            detailModal.classList.add('opacity-0', 'pointer-events-none');
            detailBox.classList.replace('scale-100', 'scale-95');
            setTimeout(() => detailModal.classList.add('hidden'), 300);
        }

        function confirmAccept(id, nama) {
            Swal.fire({
                title: 'Verifikasi Akun?',
                html: `Setujui pendaftaran <b>${nama}</b>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0B9556',
                cancelButtonColor: '#F3F4F6',
                cancelButtonText: '<span style="color: #4B5563;">Batal</span>',
                confirmButtonText: 'Ya, Setujui',
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl shadow-md shadow-green-200 hover:shadow-lg',
                    cancelButton: 'rounded-xl'
                },
                showClass: {
                    popup: 'swal-fast-pop-in'
                },
                hideClass: {
                    popup: 'swal-fast-pop-out'
                }
            }).then((r) => {
                if (r.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'rounded-3xl'
                        },
                        showClass: {
                            popup: 'swal-fast-pop-in'
                        },
                        hideClass: {
                            popup: 'swal-fast-pop-out'
                        },
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    document.getElementById('accept-form-' + id).submit();
                }
            });
        }

        function handleReject(id, nama) {
            Swal.fire({
                title: 'Tolak Akun?',
                html: `Berikan alasan penolakan untuk <b>${nama}</b>`,
                icon: 'warning',
                input: 'textarea',
                inputPlaceholder: 'Tulis alasan di sini...',
                showCancelButton: true,
                confirmButtonColor: '#FD4040',
                cancelButtonColor: '#F3F4F6',
                cancelButtonText: '<span style="color: #4B5563;">Batal</span>',
                confirmButtonText: 'Tolak Akun',
                customClass: {
                    popup: 'rounded-3xl',
                    input: 'rounded-xl border-gray-300 focus:ring-red-500 focus:border-red-500 text-sm mt-4',
                    confirmButton: 'rounded-xl shadow-md shadow-red-200 hover:shadow-lg',
                    cancelButton: 'rounded-xl'
                },
                showClass: {
                    popup: 'swal-fast-pop-in'
                },
                hideClass: {
                    popup: 'swal-fast-pop-out'
                },
                inputValidator: (v) => {
                    if (!v) return 'Alasan wajib diisi!'
                }
            }).then((r) => {
                if (r.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mengirim penolakan',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'rounded-3xl'
                        },
                        showClass: {
                            popup: 'swal-fast-pop-in'
                        },
                        hideClass: {
                            popup: 'swal-fast-pop-out'
                        },
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    document.getElementById('catatan-' + id).value = r.value;
                    document.getElementById('reject-form-' + id).submit();
                }
            });
        }

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false,
                customClass: {
                    popup: 'rounded-3xl'
                },
                showClass: {
                    popup: 'swal-fast-pop-in'
                },
                hideClass: {
                    popup: 'swal-fast-pop-out'
                }
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ $errors->first() }}",
                confirmButtonColor: '#0B9556',
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl'
                },
                showClass: {
                    popup: 'swal-fast-pop-in'
                },
                hideClass: {
                    popup: 'swal-fast-pop-out'
                }
            });
        @endif
    </script>
@endpush
