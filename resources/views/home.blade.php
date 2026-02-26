<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal UMKM Kab. Kediri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: '#15803D',
                        primary: '#15803D',
                        accent: '#FFBF47'
                    },
                    borderRadius: {
                        '4xl': '2rem',
                    }
                }
            }
        }
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .carousel-item {
            transition: opacity 1s ease-in-out;
        }

        /* Ensure recapcha doesn't break mobile layout */
        .recaptcha-wrapper {
            transform-origin: center;
        }

        @media (max-width: 400px) {
            .recaptcha-wrapper {
                transform: scale(0.85);
            }
        }
    </style>
</head>

<body class="font-sans bg-gray-50 text-gray-800 antialiased overflow-x-hidden">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-white shadow-md z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo (3 Logos Style) -->
                <div class="shrink-0 flex items-center gap-3">
                    <img src="{{ asset('images/logo-kabupaten.png') }}" class="h-10 object-contain" alt="Logo Kab">
                    <img src="{{ asset('images/logo-kediri-berbudaya.png') }}" class="h-8 object-contain hidden sm:block" alt="Logo Kediri">
                    <img src="{{ asset('images/logo-kementerian-umkm.png') }}" class="h-8 object-contain hidden sm:block" alt="Logo UMKM">
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8">
                    <a href="#" class="text-primary font-semibold border-b-2 border-primary pb-1">Beranda</a>
                    <a href="#" class="text-gray-500 hover:text-primary transition font-medium">UMKM</a>
                    <a href="#" class="text-gray-500 hover:text-primary transition font-medium">Katalog</a>
                    <a href="#" class="text-gray-500 hover:text-primary transition font-medium">Pelatihan</a>
                </div>

                <!-- Desktop Action Buttons -->
                <div class="hidden md:flex items-center">
                    <div class="bg-gray-100/50 rounded-full p-1.5 flex items-center shadow-inner border border-gray-100">
                        <button onclick="openModal('login')"
                            class="text-gray-600 px-6 py-2 font-bold rounded-full hover:bg-white hover:text-gray-900 hover:shadow-sm active:scale-95 transition-all duration-200">Masuk</button>
                        <button onclick="openModal('register')"
                            class="bg-primary text-white px-6 py-2 font-extrabold rounded-full shadow-md hover:shadow-xl hover:brightness-110 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 ml-1">Daftar</button>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex items-center md:hidden">
                    <button id="mobile-menu-btn"
                        class="text-primary focus:outline-none p-2 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu"
            class="hidden md:hidden bg-white border-t border-gray-100 shadow-xl absolute w-full left-0 top-20">
            <div class="px-4 pt-2 pb-6 space-y-2 flex flex-col">
                <a href="#" class="block px-3 py-3 text-primary font-semibold bg-green-50 rounded-lg">Beranda</a>
                <a href="#" class="block px-3 py-3 text-gray-600 font-medium hover:bg-gray-50 rounded-lg">UMKM</a>
                <a href="#"
                    class="block px-3 py-3 text-gray-600 font-medium hover:bg-gray-50 rounded-lg">Katalog</a>
                <a href="#"
                    class="block px-3 py-3 text-gray-600 font-medium hover:bg-gray-50 rounded-lg">Pelatihan</a>

                <div class="flex flex-col gap-3 pt-4 border-t border-gray-100 mt-2">
                    <button onclick="toggleMobileMenu(); openModal('login');"
                        class="w-full text-primary border-2 border-primary bg-white px-6 py-3 font-bold rounded-xl hover:bg-green-50 active:scale-[0.98] transition-all duration-200">Masuk</button>
                    <button onclick="toggleMobileMenu(); openModal('register');"
                        class="w-full bg-primary text-white px-6 py-3 font-bold rounded-xl shadow-md hover:bg-green-700 hover:shadow-lg active:scale-[0.98] transition-all duration-200">Daftar
                        Akun Baru</button>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="relative mt-20 h-[60vh] md:h-[80vh] bg-gray-900 overflow-hidden">
        <div class="carousel-item absolute inset-0 opacity-100 z-10" id="slide-1">
            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80"
                class="w-full h-full object-cover opacity-50 md:opacity-60">
            <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-6">
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-4 drop-shadow-md">Bangkitkan Ekonomi
                    Daerah</h1>
                <p class="text-base md:text-xl lg:text-2xl text-gray-200 max-w-2xl drop-shadow-md">Bersama memajukan
                    produk lokal Kabupaten Kediri.</p>
            </div>
        </div>
        <div class="carousel-item absolute inset-0 opacity-0 z-0" id="slide-2">
            <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80"
                class="w-full h-full object-cover opacity-50 md:opacity-60">
            <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-6">
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold text-white mb-4 drop-shadow-md">Katalog Produk
                    Unggulan</h1>
                <p class="text-base md:text-xl lg:text-2xl text-gray-200 max-w-2xl drop-shadow-md">Temukan berbagai
                    kerajinan dan kuliner khas langsung dari pengrajin.</p>
            </div>
        </div>
    </section>

    <!-- CONTENT PLACEHOLDER -->
    <div class="h-screen bg-gray-50 flex items-center justify-center">
        <p class="text-gray-400">Konten Beranda Lainnya...</p>
    </div>

    <!-- AUTH MODAL -->
    <div id="auth-modal"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 px-2 sm:px-4">

        <!-- Modal Container (Fixed height on mobile to allow scrolling) -->
        <div class="relative w-full max-w-5xl h-[90vh] md:h-[600px] bg-white rounded-2xl md:rounded-4xl shadow-2xl flex flex-col md:flex-row overflow-hidden transform scale-95 transition-transform duration-300"
            id="modal-box">

            <!-- Close Button -->
            <button onclick="closeModal()"
                class="absolute top-3 right-3 md:top-4 md:left-4 md:right-auto z-[60] text-gray-500 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 md:bg-white md:hover:bg-gray-100 rounded-full w-8 h-8 flex justify-center items-center shadow-sm transition">
                <i class="fas fa-times"></i>
            </button>

            <!-- LEFT/FORM AREA -->
            <div class="w-full md:w-[60%] h-full relative overflow-hidden bg-white flex-shrink-0 flex-grow">
                <!-- Track sliding -->
                <div id="left-track" class="flex w-[200%] h-full transition-transform duration-700 ease-in-out">

                    <!-- ================= LOGIN FORM ================= -->
                    <div
                        class="w-1/2 h-full p-6 sm:p-10 md:p-12 flex flex-col justify-center custom-scrollbar overflow-y-auto">
                        <div class="max-w-md w-full mx-auto pb-12 md:pb-0">
                            <h2 class="text-2xl md:text-3xl font-bold text-primary mt-4 md:mt-0">Masuk Ke Akun</h2>
                            <div class="w-12 md:w-16 h-1.5 bg-primary rounded-full mt-2 mb-6 md:mb-8"></div>

                            <form action="{{ url('/login') }}" method="POST">
                                @csrf
                                <div class="mb-4 md:mb-5">
                                    <label class="block text-xs md:text-sm font-semibold text-gray-700 mb-1">NIK</label>
                                    <input type="text" name="nik" placeholder="Masukkan NIK Anda"
                                        class="w-full px-4 py-2.5 md:py-3 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition bg-gray-50 text-sm">
                                </div>
                                <div class="mb-5 md:mb-6">
                                    <label
                                        class="block text-xs md:text-sm font-semibold text-gray-700 mb-1">Password</label>
                                    <input type="password" name="password" placeholder="Masukkan Password"
                                        class="w-full px-4 py-2.5 md:py-3 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition bg-gray-50 text-sm">
                                </div>

                                <div class="mb-6 flex justify-center recaptcha-wrapper">
                                    {!! NoCaptcha::display() !!}
                                </div>

                                <button type="submit"
                                    class="bg-primary hover:bg-green-700 text-white font-semibold px-12 py-3 rounded-full w-full shadow-md transition">
                                    Masuk
                                </button>
                            </form>

                            <!-- Mobile Switch Link (Only visible on small screens) -->
                            <div class="mt-6 text-center block md:hidden">
                                <p class="text-sm text-gray-600">Belum punya akun?
                                    <button onclick="switchModal('register')"
                                        class="text-primary font-bold hover:underline">Daftar Disini</button>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- ================= REGISTER FORM ================= -->
                    <div class="w-1/2 h-full p-6 sm:p-8 md:p-12 custom-scrollbar overflow-y-auto">
                        <div class="max-w-xl w-full mx-auto pb-16 md:pb-8">
                            <h2 class="text-2xl md:text-3xl font-bold text-primary mt-6 md:mt-0">Daftar Akun</h2>
                            <div class="w-12 md:w-16 h-1.5 bg-primary rounded-full mt-2 mb-6 md:mb-8"></div>

                            <form action="{{ url('/register') }}" method="POST">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">NIK</label>
                                        <input type="text" name="nik" value="{{ old('nik') }}"
                                            placeholder="16 Digit NIK"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama
                                            Lengkap</label>
                                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                                            placeholder="Sesuai KTP"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                                        <input type="email" name="email" value="{{ old('email') }}"
                                            placeholder="email@aktif.com"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">No. WA</label>
                                        <input type="text" name="no_wa" value="{{ old('no_wa') }}"
                                            placeholder="08xxxxxxxxxx"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                                        <input type="password" name="password" placeholder="••••••••"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Konfirmasi
                                            Password</label>
                                        <input type="password" name="password_confirmation" placeholder="••••••••"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kecamatan</label>
                                        <select name="kecamatan_id" id="kecamatan"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition appearance-none">
                                            <option value="">Pilih Kecamatan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Desa</label>
                                        <select name="desa_id" id="desa"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition appearance-none">
                                            <option value="">Pilih Desa</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Detail
                                            Alamat</label>
                                        <textarea rows="2" name="detail_alamat" placeholder="Nama Jalan, RT/RW, dsb."
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm bg-gray-50 outline-none transition resize-none">{{ old('detail_alamat') }}</textarea>
                                    </div>
                                </div>

                                <div class="mb-4 mt-2 p-3 md:p-4 bg-gray-50 rounded-xl border border-gray-200">
                                    <label
                                        class="flex items-center text-xs md:text-sm font-semibold text-gray-800 cursor-pointer">
                                        <input type="checkbox" name="is_usaha" value="1" id="check-punya-usaha"
                                            {{ old('is_usaha') ? 'checked' : '' }}
                                            class="mr-3 w-4 h-4 md:w-5 md:h-5 accent-primary">
                                        Saya sudah memiliki usaha
                                    </label>
                                </div>

                                <div id="usaha-fields"
                                    class="{{ old('is_usaha') ? '' : 'hidden' }} space-y-4 mb-6 p-4 border border-brand/30 bg-brand/5 rounded-xl">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama
                                            Usaha</label>
                                        <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}"
                                            placeholder="Contoh: Kopi Kediri"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm outline-none transition">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Bidang
                                            Usaha</label>
                                        <select name="bidang_id" id="bidang_id"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm outline-none transition appearance-none">
                                            <option value="">Pilih Bidang</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi
                                            Usaha</label>
                                        <textarea rows="2" name="deskripsi_usaha" placeholder="Jelaskan singkat tentang usaha Anda"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-1 focus:ring-primary focus:border-primary text-sm outline-none transition resize-none">{{ old('deskripsi_usaha') }}</textarea>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="bg-primary hover:bg-green-700 text-white font-semibold px-12 py-3 rounded-full w-full shadow-md transition">Daftar
                                    Sekarang</button>
                            </form>

                            <!-- Mobile Switch Link (Only visible on small screens) -->
                            <div class="mt-6 text-center block md:hidden">
                                <p class="text-sm text-gray-600">Sudah punya akun?
                                    <button onclick="switchModal('login')"
                                        class="text-primary font-bold hover:underline">Masuk Disini</button>
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT/GREETING AREA (Hidden on Mobile) -->
            <div class="hidden md:block w-[40%] h-full bg-accent relative overflow-hidden shadow-2xl z-20 shrink-0">
                <div id="right-track"
                    class="flex w-[200%] h-full transition-transform duration-700 ease-in-out relative z-10">
                    <div class="w-1/2 h-full flex flex-col justify-center items-center text-center p-12">
                        <div
                            class="mb-6 w-24 h-24 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-user-plus text-5xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-white mb-3">Hallo, Sobat!</h3>
                        <p class="text-white/90 mb-8 text-lg">Belum punya akun? Yuk gabung dan kembangkan usahamu.</p>
                        <button onclick="switchModal('register')"
                            class="bg-primary text-white hover:bg-green-700 font-bold px-12 py-3 rounded-full shadow-lg transition">Daftar
                            Sekarang</button>
                    </div>
                    <div class="w-1/2 h-full flex flex-col justify-center items-center text-center p-12">
                        <div
                            class="mb-6 w-24 h-24 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-sign-in-alt text-5xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-white mb-3">Sudah Terdaftar?</h3>
                        <p class="text-white/90 mb-8 text-lg">Masuk untuk mulai mengelola produk dan usaha Anda.</p>
                        <button onclick="switchModal('login')"
                            class="bg-primary text-white hover:bg-green-700 font-bold px-12 py-3 rounded-full shadow-lg transition">Masuk
                            Sekarang</button>
                    </div>
                </div>

                <!-- Decorative background elements -->
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl z-0"></div>
                <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-primary/20 rounded-full blur-3xl z-0"></div>
            </div>
        </div>
    </div>

    {!! NoCaptcha::renderJs() !!}

    <script>
        // --- MOBILE NAVBAR LOGIC ---
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        function toggleMobileMenu() {
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                // Optional: Change icon to X
                mobileMenuBtn.innerHTML = '<i class="fas fa-times text-2xl"></i>';
            } else {
                mobileMenu.classList.add('hidden');
                // Change back to bars
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars text-2xl"></i>';
            }
        }

        mobileMenuBtn.addEventListener('click', toggleMobileMenu);

        // --- CAROUSEL LOGIC ---
        let currentSlide = 1;
        const totalSlides = 2;
        setInterval(() => {
            document.getElementById(`slide-${currentSlide}`).classList.replace('opacity-100', 'opacity-0');
            document.getElementById(`slide-${currentSlide}`).classList.replace('z-10', 'z-0');

            currentSlide = currentSlide === totalSlides ? 1 : currentSlide + 1;

            document.getElementById(`slide-${currentSlide}`).classList.replace('opacity-0', 'opacity-100');
            document.getElementById(`slide-${currentSlide}`).classList.replace('z-0', 'z-10');
        }, 5000); // Ganti slide setiap 5 detik

        // --- MODAL LOGIC ---
        const authModal = document.getElementById('auth-modal');
        const modalBox = document.getElementById('modal-box');
        const leftTrack = document.getElementById('left-track');
        const rightTrack = document.getElementById('right-track');

        function openModal(state) {
            authModal.classList.remove('hidden');
            setTimeout(() => {
                authModal.classList.remove('opacity-0', 'pointer-events-none');
                modalBox.classList.remove('scale-95');
                modalBox.classList.add('scale-100');
            }, 10);
            switchModal(state);

            // Close mobile menu if open
            if (!mobileMenu.classList.contains('hidden')) {
                toggleMobileMenu();
            }
        }

        function closeModal() {
            authModal.classList.add('opacity-0', 'pointer-events-none');
            modalBox.classList.replace('scale-100', 'scale-95');
            setTimeout(() => authModal.classList.add('hidden'), 300);
        }

        function switchModal(state) {
            // Animasi pergeseran track form
            if (state === 'login') {
                leftTrack.style.transform = 'translateX(0)';
                if (rightTrack) rightTrack.style.transform = 'translateX(0)';
            } else {
                leftTrack.style.transform = 'translateX(-50%)';
                if (rightTrack) rightTrack.style.transform = 'translateX(-50%)';
            }
        }

        authModal.addEventListener('click', function(e) {
            if (e.target === authModal) {
                // Efek bounce ringan saat mengklik backdrop
                modalBox.classList.add('scale-[1.02]');
                setTimeout(() => modalBox.classList.remove('scale-[1.02]'), 200);
            }
        });

        // --- REGISTER FORM LOGIC ---
        const checkUsaha = document.getElementById('check-punya-usaha');
        const usahaFields = document.getElementById('usaha-fields');

        checkUsaha.addEventListener('change', function() {
            if (this.checked) {
                usahaFields.classList.remove('hidden');
            } else {
                usahaFields.classList.add('hidden');
            }
        });

        // --- API DATA FETCHING LOGIC ---
        document.addEventListener('DOMContentLoaded', function() {
            const kecamatanSelect = document.getElementById('kecamatan');
            const desaSelect = document.getElementById('desa');
            const bidangSelect = document.getElementById('bidang_id');

            // Setup Header agar Request Diterima
            const apiHeaders = {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };

            fetch('/fetch-kecamatan', {
                    headers: apiHeaders
                })
                .then(r => r.json()).then(res => {
                    const data = res.data || res;
                    data.forEach(item => {
                        let opt = document.createElement('option');
                        opt.value = item.id;
                        opt.innerHTML = item.nama_kecamatan;
                        if (item.id == "{{ old('kecamatan_id') }}") opt.selected = true;
                        kecamatanSelect.appendChild(opt);
                    });
                    if ("{{ old('kecamatan_id') }}") kecamatanSelect.dispatchEvent(new Event('change'));
                }).catch(err => console.error("Kecamatan Load Error: ", err));

            kecamatanSelect.addEventListener('change', function() {
                const id = this.value;
                desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
                if (id) {
                    fetch('/fetch-desa/' + id, {
                        headers: apiHeaders
                    }).then(r => r.json()).then(res => {
                        const data = res.data || res;
                        data.forEach(item => {
                            let opt = document.createElement('option');
                            opt.value = item.id;
                            opt.innerHTML = item.nama_desa;
                            if (item.id == "{{ old('desa_id') }}") opt.selected = true;
                            desaSelect.appendChild(opt);
                        });
                    }).catch(err => console.error("Desa Load Error: ", err));
                }
            });

            fetch('/get-bidang', {
                headers: apiHeaders
            }).then(r => r.json()).then(res => {
                const data = res.data || res;
                data.forEach(item => {
                    let opt = document.createElement('option');
                    opt.value = item.id;
                    opt.innerHTML = item.nama_bidang;
                    if (item.id == "{{ old('bidang_id') }}") opt.selected = true;
                    bidangSelect.appendChild(opt);
                });
            }).catch(err => console.error("Bidang Load Error: ", err));

            // Buka Modal Register jika ada error validasi
            @if($errors - > any())
            openModal('register');
            @endif
        });

        // --- ALERTS ---
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            customClass: {
                popup: 'rounded-3xl'
            }
        });
        @endif

        @if($errors - > any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal...',
            text: "{{ $errors->first() }}",
            confirmButtonColor: '#0B9556',
            customClass: {
                popup: 'rounded-3xl',
                confirmButton: 'rounded-xl'
            }
        });
        @endif
    </script>
</body>

</html>