@extends('layouts.admin-master')

@section('title', 'Verifikasi Usaha - Admin')
@section('header_title', 'Verifikasi Usaha')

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
                <p class="text-4xl font-bold text-black mb-1">{{ $stats['total_pending'] ?? 0 }}</p>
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
                <h3 class="text-black/40 text-xs font-bold tracking-wider uppercase">USAHA DISETUJUI</h3>
            </div>
            <div>
                <p class="text-4xl font-bold text-black mb-1">{{ $stats['total_verified'] ?? 0 }}</p>
                <p class="text-black/30 text-sm font-semibold">Telah aktif di katalog</p>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl py-6 pr-6 pl-8 shadow-sm border border-gray-100 relative overflow-hidden flex flex-col justify-between hover:shadow-md transition">
            <div class="absolute left-0 top-0 bottom-0 w-2.5 bg-[#FD4040] rounded-r-full"></div>
            <div class="flex items-center gap-4 mb-3">
                <div class="w-12 h-12 rounded-xl bg-[#FD4040]/20 flex items-center justify-center shrink-0">
                    <i class="fas fa-times text-[#FD4040] text-xl"></i>
                </div>
                <h3 class="text-black/40 text-xs font-bold tracking-wider uppercase">USAHA DITOLAK</h3>
            </div>
            <div>
                <p class="text-4xl font-bold text-black mb-1">{{ $stats['total_rejected'] ?? 0 }}</p>
                <p class="text-black/30 text-sm font-semibold">Riwayat penolakan</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <h2 class="text-lg font-bold text-black">Daftar Menunggu Review</h2>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">
                <thead class="bg-tableheader text-gray-700 font-semibold text-sm">
                    <tr>
                        <th class="py-4 px-6 tracking-wide font-semibold uppercase">DETAIL USAHA</th>
                        <th class="py-4 px-6 tracking-wide font-semibold uppercase">Data Dokumen</th>
                        <th class="py-4 px-6 tracking-wide font-semibold uppercase">Tanggal Daftar</th>
                        <th class="py-4 px-6 tracking-wide font-semibold text-center uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach ($VerifikasiUsaha as $item)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="py-4 px-6">
                                <div class="text-black font-semibold text-base mb-0.5">{{ $item['nama_usaha'] }}</div>
                                <div class="text-gray-500 text-sm">Pemilik : {{ $item['pemilik']['nama'] ?? 'Belum diisi' }}
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <button type="button" onclick="showDetailUsaha({{ json_encode($item) }})"
                                    class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-600 px-4 py-1.5 rounded-full text-xs font-bold hover:bg-emerald-100 transition border border-emerald-200">
                                    <i class="fas fa-file-invoice"></i> Lihat Detail Usaha
                                </button>
                            </td>
                            <td class="py-4 px-6 text-black/50 text-sm">{{ $item['formatted_date'] }}</td>
                            <td class="py-4 px-6 text-center">
                                <div
                                    class="inline-flex items-center bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                                    <button type="button"
                                        onclick="confirmAcceptUsaha('{{ $item['id'] }}', '{{ addslashes($item['nama_usaha']) }}')"
                                        class="px-4 py-1.5 text-[#0073E6] hover:bg-blue-50 font-medium text-sm border-r border-gray-200 transition focus:outline-none">
                                        Accept
                                    </button>
                                    <button type="button"
                                        onclick="handleRejectUsaha('{{ $item['id'] }}', '{{ addslashes($item['nama_usaha']) }}')"
                                        class="px-4 py-1.5 text-[#FD4040] hover:bg-red-50 font-medium text-sm transition focus:outline-none">
                                        Reject
                                    </button>

                                    <form id="accept-form-{{ $item['id'] }}"
                                        action="{{ url('/admin/verifikasi-usaha/' . $item['id']) }}" method="POST"
                                        class="hidden">
                                        @csrf <input type="hidden" name="action" value="approve">
                                    </form>
                                    <form id="reject-form-{{ $item['id'] }}"
                                        action="{{ url('/admin/verifikasi-usaha/' . $item['id']) }}" method="POST"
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
    <div id="usahaModal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 p-4">
        <div class="relative w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden transform scale-95 transition-transform duration-300"
            id="usahaBox">
            <div class="bg-emerald-600 px-6 py-4 flex justify-between items-center text-white">
                <h3 class="font-bold text-lg">Kelengkapan Dokumen Usaha</h3>
                <button onclick="closeUsahaModal()"
                    class="hover:bg-white/20 rounded-full w-8 h-8 flex items-center justify-center transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 max-h-[80vh] overflow-y-auto custom-scrollbar">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold mb-2">Foto Utama Usaha</p>
                            <img id="u-foto-utama" src=""
                                class="w-full h-40 object-cover rounded-2xl border cursor-pointer hover:opacity-80 transition"
                                onclick="zoomImg(this.src)">
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold mb-2">Foto NIB</p>
                            <img id="u-foto-nib" src=""
                                class="w-full h-40 object-cover rounded-2xl border cursor-pointer hover:opacity-80 transition"
                                onclick="zoomImg(this.src)">
                        </div>
                    </div>
                    <div class="space-y-4 text-sm">
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Nama Pemilik</p>
                            <p id="u-user" class="font-semibold text-base">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Nama Usaha</p>
                            <p id="u-nama" class="font-semibold text-base text-emerald-700">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">NIB</p>
                            <p id="u-nib" class="font-mono font-bold text-base">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">KBLI</p>
                            <p id="u-kbli" class="font-semibold text-base">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Bidang Usaha</p>
                            <p id="u-bidang" class="font-semibold text-base">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Nomor PIRT</p>
                            <p id="u-pirt" class="font-semibold text-base">-</p>
                        </div>
                    </div>
                    <div class="space-y-4 text-sm">
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Modal Usaha</p>
                            <p id="u-modal" class="font-semibold text-base">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Omset Bulanan</p>
                            <p id="u-omset" class="font-semibold text-base text-blue-600">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Tenaga Kerja</p>
                            <p id="u-tenaga" class="font-semibold text-base">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Wilayah (Kec/Desa)</p>
                            <p id="u-wilayah" class="font-semibold text-base">-</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px] uppercase font-bold">Alamat Lengkap</p>
                            <p id="u-alamat" class="font-semibold text-xs leading-relaxed">-</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end">
                <button onclick="closeUsahaModal()"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-xl font-bold hover:bg-gray-300 transition">Tutup</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const usahaModal = document.getElementById('usahaModal');
        const usahaBox = document.getElementById('usahaBox');
        const storageUrl = "{{ env('API_STORAGE', 'http://127.0.0.1:8000/storage/') }}";

        function showDetailUsaha(data) {
            const check = (val) => (val === null || val === "" || val === undefined) ? "Belum diisi" : val;

            document.getElementById('u-user').innerText = check(data.pemilik ? data.pemilik.nama : null);
            document.getElementById('u-nama').innerText = check(data.nama_usaha);
            document.getElementById('u-nib').innerText = check(data.nib);
            document.getElementById('u-kbli').innerText = check(data.kbli);
            document.getElementById('u-bidang').innerText = check(data.bidang_usaha);
            document.getElementById('u-pirt').innerText = check(data.nomor_pirt);

            const formatR = (n) => {
                if (n === null || n === undefined) return "Belum diisi";
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(n);
            };

            document.getElementById('u-modal').innerText = formatR(data.modal_usaha);
            document.getElementById('u-omset').innerText = formatR(data.omset_bulanan);
            document.getElementById('u-tenaga').innerText = (data.jumlah_tenaga_kerja || 0) + " Orang";

            if (data.wilayah_usaha) {
                document.getElementById('u-wilayah').innerText = check(data.wilayah_usaha.kecamatan) + " / " + check(data
                    .wilayah_usaha.desa);
                document.getElementById('u-alamat').innerText = check(data.wilayah_usaha.detail_alamat);
            } else {
                document.getElementById('u-wilayah').innerText = "Belum diisi";
                document.getElementById('u-alamat').innerText = "Belum diisi";
            }

            document.getElementById('u-foto-utama').src = data.foto_utama ? storageUrl + data.foto_utama :
                'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.nama_usaha) + '&background=random';
            document.getElementById('u-foto-nib').src = data.foto_nib ? storageUrl + data.foto_nib :
                'https://via.placeholder.com/300?text=Tanpa+NIB';

            usahaModal.classList.remove('hidden');
            setTimeout(() => {
                usahaModal.classList.remove('opacity-0', 'pointer-events-none');
                usahaBox.classList.replace('scale-95', 'scale-100');
            }, 10);
        }

        function closeUsahaModal() {
            usahaModal.classList.add('opacity-0', 'pointer-events-none');
            usahaBox.classList.replace('scale-100', 'scale-95');
            setTimeout(() => usahaModal.classList.add('hidden'), 300);
        }

        function zoomImg(url) {
            Swal.fire({
                imageUrl: url,
                imageAlt: 'Preview Dokumen',
                showConfirmButton: false,
                background: 'transparent'
            });
        }

        function confirmAcceptUsaha(id, nama) {
            Swal.fire({
                title: 'Verifikasi Usaha?',
                text: `Setujui pengajuan usaha: ${nama}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0B9556',
                confirmButtonText: 'Ya, Setujui',
                borderRadius: '1.25rem'
            }).then((r) => {
                if (r.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    document.getElementById('accept-form-' + id).submit();
                }
            });
        }

        function handleRejectUsaha(id, nama) {
            Swal.fire({
                title: 'Tolak Usaha?',
                text: `Alasan penolakan untuk ${nama}:`,
                icon: 'warning',
                input: 'textarea',
                inputPlaceholder: 'Tulis alasan penolakan di sini...',
                showCancelButton: true,
                confirmButtonColor: '#FD4040',
                confirmButtonText: 'Tolak Usaha',
                borderRadius: '1.25rem',
                inputValidator: (v) => {
                    if (!v) return 'Alasan wajib diisi!';
                    if (v.trim().length < 5) return 'Alasan terlalu singkat (minimal 5 karakter)!';
                }
            }).then((r) => {
                if (r.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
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
                borderRadius: '1.25rem'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{!! session('error') !!}",
                borderRadius: '1.25rem'
            });
        @endif

        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                text: "{!! $errors->first() !!}",
                borderRadius: '1.25rem'
            });
        @endif
    </script>
@endpush
