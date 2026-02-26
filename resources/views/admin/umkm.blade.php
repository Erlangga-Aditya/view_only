@extends('sidebar.sidebar')

@section('title', 'Dashboard - Data Umkm')

@section('content')
    <main class="flex-1 flex flex-col w-full h-full overflow-hidden relative">

        <!-- Header -->
        <header
            class="h-20 bg-bgcanvas/80 backdrop-blur-md border-b border-gray-200 flex items-center justify-between px-6 shrink-0 z-30">

            <!-- Kiri: Mobile Toggle & Title -->
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-primary focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                <!-- Header Title -->
                <h1 class="text-xl md:text-2xl font-bold text-black hidden sm:block">Manajemen Data UMKM</h1>
            </div>

            <!-- Kanan: Notifikasi & Profile -->
            <div class="flex items-center gap-5 ml-4">
                <button class="relative text-gray-500 hover:text-primary transition">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                </button>

                <!-- Profile Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('profile')" id="profileBtn"
                        class="w-10 h-10 bg-[#D9D9D9] rounded-full flex items-center justify-center hover:ring-2 hover:ring-primary/50 transition focus:outline-none shadow-sm">
                        <i class="fas fa-user text-gray-600"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="profileDropdown"
                        class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg py-2 border border-gray-100 hidden z-50 transform origin-top-right transition-all">
                        <div class="px-4 py-2 border-b border-gray-100 mb-1">
                            <p class="text-sm font-semibold text-gray-800">Admin UMKM</p>
                            <p class="text-xs text-gray-500">admin@kediri.go.id</p>
                        </div>
                        <a href="#"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition">
                            <i class="fas fa-user-circle mr-2 w-4 text-center"></i> Lihat Profile
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                            <i class="fas fa-sign-out-alt mr-2 w-4 text-center"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <!-- Mobile Title (Visible only on very small screens where header title is hidden) -->
            <h1 class="text-2xl font-bold text-black mb-4 sm:hidden">Manajemen Data UMKM</h1>

            <!-- Filter Card (Search, Kecamatan, Status) -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
                <div class="flex flex-col md:flex-row gap-4 w-full">

                    <!-- Search UMKM (50%) -->
                    <div class="w-full md:w-2/4 relative group">
                        <i
                            class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors"></i>
                        <input type="text" placeholder="Cari UMKM..."
                            class="w-full bg-gray-50 border border-gray-200 text-gray-700 rounded-xl py-2.5 pl-11 pr-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary focus:bg-white transition-all shadow-sm">
                    </div>

                    <!-- Modern Custom Dropdown Kecamatan (25%) -->
                    <div class="w-full md:w-1/4 relative" id="container-kecamatan">
                        <button type="button" onclick="toggleCustomDropdown('kecamatan')"
                            class="w-full bg-gray-50 hover:bg-white border border-gray-200 text-gray-700 rounded-xl py-2.5 px-4 flex justify-between items-center focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm">
                            <div class="flex items-center gap-2 truncate">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                                <span id="text-kecamatan" class="truncate font-medium">Semua Kecamatan</span>
                            </div>
                            <i id="icon-kecamatan"
                                class="fas fa-chevron-down text-gray-400 text-sm transition-transform duration-300"></i>
                        </button>

                        <!-- Dropdown Menu Kecamatan -->
                        <div id="menu-kecamatan"
                            class="absolute z-40 w-full mt-2 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible transform scale-95 transition-all duration-200 origin-top">
                            <div class="p-1.5 space-y-0.5 custom-scrollbar overflow-y-auto max-h-60">
                                <div onclick="selectOption('kecamatan', 'Semua Kecamatan')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                    <i class="fas fa-layer-group w-5 text-gray-400"></i> Semua Kecamatan
                                </div>
                                <div onclick="selectOption('kecamatan', 'Pare')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                    <i class="fas fa-map-pin w-5 text-gray-400"></i> Pare
                                </div>
                                <div onclick="selectOption('kecamatan', 'Ngasem')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                    <i class="fas fa-map-pin w-5 text-gray-400"></i> Ngasem
                                </div>
                                <div onclick="selectOption('kecamatan', 'Badas')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                    <i class="fas fa-map-pin w-5 text-gray-400"></i> Badas
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modern Custom Dropdown Status (25%) -->
                    <div class="w-full md:w-1/4 relative" id="container-status">
                        <button type="button" onclick="toggleCustomDropdown('status')"
                            class="w-full bg-gray-50 hover:bg-white border border-gray-200 text-gray-700 rounded-xl py-2.5 px-4 flex justify-between items-center focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm">
                            <div class="flex items-center gap-2 truncate">
                                <i class="fas fa-filter text-gray-400"></i>
                                <span id="text-status" class="truncate font-medium">Semua Status</span>
                            </div>
                            <i id="icon-status"
                                class="fas fa-chevron-down text-gray-400 text-sm transition-transform duration-300"></i>
                        </button>

                        <!-- Dropdown Menu Status -->
                        <div id="menu-status"
                            class="absolute z-40 w-full mt-2 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible transform scale-95 transition-all duration-200 origin-top">
                            <div class="p-1.5 space-y-0.5">
                                <div onclick="selectOption('status', 'Semua Status')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                    <div class="w-2 h-2 rounded-full bg-gray-400 mr-3"></div> Semua Status
                                </div>
                                <div onclick="selectOption('status', 'Review')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-warning/20 hover:text-[#AE6207] rounded-lg cursor-pointer transition-colors flex items-center">
                                    <div class="w-2 h-2 rounded-full bg-warning mr-3"></div> Review
                                </div>
                                <div onclick="selectOption('status', 'Verified')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                    <div class="w-2 h-2 rounded-full bg-primary mr-3"></div> Verified
                                </div>
                                <div onclick="selectOption('status', 'Rejected')"
                                    class="px-3 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg cursor-pointer transition-colors flex items-center">
                                    <div class="w-2 h-2 rounded-full bg-red-500 mr-3"></div> Rejected
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Data Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse whitespace-nowrap min-w-[800px]">

                        <!-- Table Header -->
                        <thead class="bg-tableheader text-tabletext font-semibold text-sm">
                            <tr>
                                <th class="py-4 px-6 uppercase tracking-wider">NAMA USAHA/ PEMILIK</th>
                                <th class="py-4 px-6 uppercase tracking-wider">Kategori</th>
                                <th class="py-4 px-6 uppercase tracking-wider">Alamat</th>
                                <th class="py-4 px-6 uppercase tracking-wider">KBLI</th>
                                <th class="py-4 px-6 uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody class="divide-y divide-gray-100 bg-white">

                            <!-- Row 1 -->
                            <tr class="hover:bg-gray-50/50 transition duration-150">
                                <!-- NAMA USAHA / PEMILIK -->
                                <td class="py-4 px-6">
                                    <div class="text-black font-semibold text-base mb-0.5">Sambal Pecel Murni</div>
                                    <div class="text-gray-500 text-sm">Siti Aminah</div>
                                </td>

                                <!-- KATEGORI -->
                                <td class="py-4 px-6">
                                    <span
                                        class="inline-flex items-center bg-[#FEF9C3] text-[#AE6207] px-3 py-1 rounded-full text-xs font-semibold">
                                        Review
                                    </span>
                                </td>

                                <!-- ALAMAT -->
                                <td class="py-4 px-6">
                                    <span class="text-black/50 font-light text-sm">Jl. Pahlawan No. 45, Pare</span>
                                </td>

                                <!-- KBLI (Verified) -->
                                <td class="py-4 px-6">
                                    <span class="text-[#0B9556] font-semibold text-sm">Verified</span>
                                </td>

                                <!-- AKSI -->
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="inline-flex items-center bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                                        <button
                                            class="px-4 py-1.5 text-[#0073E6] hover:bg-gray-50 font-medium text-sm border-r border-gray-200 focus:outline-none transition">
                                            Edit
                                        </button>
                                        <button
                                            class="px-4 py-1.5 text-[#FD4040] hover:bg-gray-50 font-medium text-sm focus:outline-none transition">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Tambahan Dummy Row (Opsional, agar tabel tidak terlihat kosong) -->
                            <tr class="hover:bg-gray-50/50 transition duration-150">
                                <td class="py-4 px-6">
                                    <div class="text-black font-semibold text-base mb-0.5">Kerajinan Kayu Jati
                                    </div>
                                    <div class="text-gray-500 text-sm">Budi Santoso</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span
                                        class="inline-flex items-center bg-[#DCFCE7] text-[#115E40] px-3 py-1 rounded-full text-xs font-semibold">
                                        Kriya
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="text-black/50 font-light text-sm">Ds. Wonorejo, Ngasem</span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="text-[#0B9556] font-semibold text-sm">Verified</span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div
                                        class="inline-flex items-center bg-white border border-gray-200 shadow-sm rounded-lg overflow-hidden">
                                        <button
                                            class="px-4 py-1.5 text-[#0073E6] hover:bg-gray-50 font-medium text-sm border-r border-gray-200 focus:outline-none transition">
                                            Edit
                                        </button>
                                        <button
                                            class="px-4 py-1.5 text-[#FD4040] hover:bg-gray-50 font-medium text-sm focus:outline-none transition">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Spacer for bottom padding on mobile -->
            <div class="h-10"></div>
        </div>
    </main>
    </div>

    <!-- Script Logic for UI Interactivity -->
    <script>
        // --- LOGIKA DROPDOWN PROFILE ---
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        // State untuk melacak custom dropdown yang sedang terbuka
        let openDropdownId = null;

        function toggleDropdown(type) {
            if (type === 'profile') {
                profileDropdown.classList.toggle('hidden');
                // Tutup custom dropdown jika terbuka
                if (openDropdownId) closeCustomDropdown(openDropdownId);
            }
        }

        // --- LOGIKA CUSTOM DROPDOWN (KECAMATAN & STATUS) ---
        function toggleCustomDropdown(id) {
            const menu = document.getElementById(`menu-${id}`);
            const icon = document.getElementById(`icon-${id}`);

            // Tutup profil dropdown jika terbuka
            profileDropdown.classList.add('hidden');

            // Jika ada dropdown lain yang terbuka, tutup dulu
            if (openDropdownId && openDropdownId !== id) {
                closeCustomDropdown(openDropdownId);
            }

            // Toggle dropdown yang diklik
            if (menu.classList.contains('invisible')) {
                // Buka
                menu.classList.remove('invisible', 'opacity-0', 'scale-95');
                menu.classList.add('visible', 'opacity-100', 'scale-100');
                icon.classList.add('rotate-180');
                openDropdownId = id;
            } else {
                // Tutup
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
            // Ubah teks yang ditampilkan
            const textElement = document.getElementById(`text-${dropdownId}`);
            textElement.textContent = value;
            textElement.classList.remove('text-gray-400');
            textElement.classList.add('text-black');

            // Tutup menu
            closeCustomDropdown(dropdownId);

            // Di sini Anda bisa menambahkan logika filter untuk tabel berdasarkan value
        }

        // --- GLOBAL CLICK LISTENER ---
        // Menutup semua dropdown jika user mengklik area luar
        window.addEventListener('click', function(e) {
            // Cek untuk Profile Dropdown
            if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }

            // Cek untuk Custom Dropdowns
            if (openDropdownId) {
                const container = document.getElementById(`container-${openDropdownId}`);
                if (!container.contains(e.target)) {
                    closeCustomDropdown(openDropdownId);
                }
            }
        });

        // --- MOBILE SIDEBAR ---
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            const isClosed = sidebar.classList.contains('-translate-x-full');

            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.remove('hidden');
                setTimeout(() => {
                    sidebarOverlay.classList.remove('opacity-0');
                }, 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('opacity-0');
                setTimeout(() => {
                    sidebarOverlay.classList.add('hidden');
                }, 300);
            }
        }
    </script>
@endsection
