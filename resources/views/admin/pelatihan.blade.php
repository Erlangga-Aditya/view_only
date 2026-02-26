<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Pelatihan - Kab. Kediri</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1F935E',
                        bgcanvas: '#F8FAFC',
                        warning: '#FDC040',
                        info: '#4AA5FF',
                        tableheader: '#F3F3F3',
                        tabletext: '#606060'
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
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
    </style>
</head>

<body class="font-sans text-gray-800 antialiased bg-bgcanvas overflow-hidden">

    <div class="flex h-screen w-full">

        <!-- Mobile Sidebar Overlay -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden transition-opacity"
            onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-300 ease-in-out bg-primary shadow-xl">
            <!-- Sidebar Top: Logo (White Background) -->
            <div
                class="h-20 bg-white flex items-center px-6 shrink-0 shadow-sm rounded-br-2xl lg:rounded-none lg:shadow-md z-10">
                <div class="flex items-center cursor-pointer">
                    <div
                        class="w-10 h-10 bg-[#0B9556] rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg mr-3">
                        K
                    </div>
                    <span class="font-bold text-xl text-[#0B9556] tracking-wide">UMKM<span
                            class="text-warning">Kediri</span></span>
                </div>
            </div>

            <!-- Sidebar Bottom: Menu Items (Primary Background) -->
            <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
                <a href="#"
                    class="flex items-center px-4 py-3 text-white/80 hover:bg-white/10 hover:text-white rounded-xl font-medium transition-colors">
                    <i class="fas fa-chart-pie w-6 text-center mr-3 text-lg"></i>
                    Dashboard
                </a>
                <a href="#"
                    class="flex items-center px-4 py-3 text-white/80 hover:bg-white/10 hover:text-white rounded-xl font-medium transition-colors">
                    <i class="fas fa-box w-6 text-center mr-3 text-lg"></i>
                    Data UMKM
                </a>
                <a href="#"
                    class="flex items-center px-4 py-3 text-white/80 hover:bg-white/10 hover:text-white rounded-xl font-medium transition-colors">
                    <i class="fas fa-user-check w-6 text-center mr-3 text-lg"></i>
                    Verifikasi Akun
                </a>
                <a href="#"
                    class="flex items-center px-4 py-3 text-white/80 hover:bg-white/10 hover:text-white rounded-xl font-medium transition-colors">
                    <i class="fas fa-file-signature w-6 text-center mr-3 text-lg"></i>
                    Verifikasi Usaha
                </a>
                <a href="#"
                    class="flex items-center px-4 py-3 text-white/80 hover:bg-white/10 hover:text-white rounded-xl font-medium transition-colors">
                    <i class="fas fa-book-open w-6 text-center mr-3 text-lg"></i>
                    Katalog
                </a>
                <!-- Active Item -->
                <a href="#"
                    class="flex items-center px-4 py-3 bg-white/10 text-white rounded-xl font-medium transition-colors">
                    <i class="fas fa-chalkboard-teacher w-6 text-center mr-3 text-lg"></i>
                    Pelatihan
                </a>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col w-full h-full overflow-hidden relative">

            <!-- Header -->
            <header
                class="h-20 bg-bgcanvas/80 backdrop-blur-md border-b border-gray-200 flex items-center justify-between px-6 shrink-0 z-30">

                <!-- Kiri: Mobile Toggle & Title -->
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()"
                        class="lg:hidden text-gray-500 hover:text-primary focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <!-- Header Title -->
                    <h1 class="text-xl md:text-2xl font-bold text-black hidden sm:block">Manajemen Data Pelatihan</h1>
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
                <h1 class="text-2xl font-bold text-black mb-4 sm:hidden">Manajemen Data Pelatihan</h1>

                <!-- Filter Card (Search, Kategori, Level) -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
                    <div class="flex flex-col md:flex-row gap-4 w-full">

                        <!-- Search Pelatihan (50%) -->
                        <div class="w-full md:w-2/4 relative group">
                            <i
                                class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 group-focus-within:text-primary transition-colors"></i>
                            <input type="text" placeholder="Cari Pelatihan..."
                                class="w-full bg-gray-50 border border-gray-200 text-gray-700 rounded-xl py-2.5 pl-11 pr-4 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary focus:bg-white transition-all shadow-sm">
                        </div>

                        <!-- Modern Custom Dropdown Kategori (25%) -->
                        <div class="w-full md:w-1/4 relative" id="container-kategori">
                            <button type="button" onclick="toggleCustomDropdown('kategori')"
                                class="w-full bg-gray-50 hover:bg-white border border-gray-200 text-gray-700 rounded-xl py-2.5 px-4 flex justify-between items-center focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm">
                                <div class="flex items-center gap-2 truncate">
                                    <i class="fas fa-tags text-gray-400"></i>
                                    <span id="text-kategori" class="truncate font-medium">Semua Kategori</span>
                                </div>
                                <i id="icon-kategori"
                                    class="fas fa-chevron-down text-gray-400 text-sm transition-transform duration-300"></i>
                            </button>

                            <!-- Dropdown Menu Kategori -->
                            <div id="menu-kategori"
                                class="absolute z-40 w-full mt-2 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible transform scale-95 transition-all duration-200 origin-top">
                                <div class="p-1.5 space-y-0.5 custom-scrollbar overflow-y-auto max-h-60">
                                    <div onclick="selectOption('kategori', 'Semua Kategori')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                        <i class="fas fa-layer-group w-5 text-gray-400"></i> Semua Kategori
                                    </div>
                                    <div onclick="selectOption('kategori', 'Olahan')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                        <i class="fas fa-utensils w-5 text-gray-400"></i> Olahan
                                    </div>
                                    <div onclick="selectOption('kategori', 'Kerajinan')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                        <i class="fas fa-hammer w-5 text-gray-400"></i> Kerajinan
                                    </div>
                                    <div onclick="selectOption('kategori', 'Manajemen')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                        <i class="fas fa-chart-line w-5 text-gray-400"></i> Manajemen
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modern Custom Dropdown Level (25%) -->
                        <div class="w-full md:w-1/4 relative" id="container-level">
                            <button type="button" onclick="toggleCustomDropdown('level')"
                                class="w-full bg-gray-50 hover:bg-white border border-gray-200 text-gray-700 rounded-xl py-2.5 px-4 flex justify-between items-center focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all shadow-sm">
                                <div class="flex items-center gap-2 truncate">
                                    <i class="fas fa-signal text-gray-400"></i>
                                    <span id="text-level" class="truncate font-medium">Semua Level</span>
                                </div>
                                <i id="icon-level"
                                    class="fas fa-chevron-down text-gray-400 text-sm transition-transform duration-300"></i>
                            </button>

                            <!-- Dropdown Menu Level -->
                            <div id="menu-level"
                                class="absolute z-40 w-full mt-2 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible transform scale-95 transition-all duration-200 origin-top">
                                <div class="p-1.5 space-y-0.5">
                                    <div onclick="selectOption('level', 'Semua Level')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                        <div class="w-2 h-2 rounded-full bg-gray-400 mr-3"></div> Semua Level
                                    </div>
                                    <div onclick="selectOption('level', 'Dasar')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-info/20 hover:text-[#0073E6] rounded-lg cursor-pointer transition-colors flex items-center">
                                        <div class="w-2 h-2 rounded-full bg-info mr-3"></div> Dasar
                                    </div>
                                    <div onclick="selectOption('level', 'Menengah')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-warning/20 hover:text-[#AE6207] rounded-lg cursor-pointer transition-colors flex items-center">
                                        <div class="w-2 h-2 rounded-full bg-warning mr-3"></div> Menengah
                                    </div>
                                    <div onclick="selectOption('level', 'Lanjutan')"
                                        class="px-3 py-2 text-sm text-gray-700 hover:bg-primary/10 hover:text-primary rounded-lg cursor-pointer transition-colors flex items-center">
                                        <div class="w-2 h-2 rounded-full bg-primary mr-3"></div> Lanjutan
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
                                    <th class="py-4 px-6 uppercase tracking-wider">NAMA PELATIHAN/ PENYELENGGARA</th>
                                    <th class="py-4 px-6 uppercase tracking-wider">Kategori</th>
                                    <th class="py-4 px-6 uppercase tracking-wider">Lokasi</th>
                                    <th class="py-4 px-6 uppercase tracking-wider">Level</th>
                                    <th class="py-4 px-6 uppercase tracking-wider text-center">Aksi</th>
                                </tr>
                            </thead>

                            <!-- Table Body -->
                            <tbody class="divide-y divide-gray-100 bg-white">

                                <!-- Row 1 -->
                                <tr class="hover:bg-gray-50/50 transition duration-150">
                                    <!-- NAMA PELATIHAN / PENYELENGGARA -->
                                    <td class="py-4 px-6">
                                        <div class="text-black font-semibold text-base mb-0.5">Pelatihan Olahan Keripik
                                            Pisang</div>
                                        <div class="text-gray-500 text-sm">Dinas Koperasi Kab. Kediri</div>
                                    </td>

                                    <!-- KATEGORI -->
                                    <td class="py-4 px-6">
                                        <span
                                            class="inline-flex items-center bg-[#FEF9C3] text-[#AE6207] px-3 py-1 rounded-full text-xs font-semibold">
                                            Olahan
                                        </span>
                                    </td>

                                    <!-- LOKASI -->
                                    <td class="py-4 px-6">
                                        <span class="text-black/50 font-light text-sm">Gedung Serbaguna Pare</span>
                                    </td>

                                    <!-- LEVEL -->
                                    <td class="py-4 px-6">
                                        <span class="text-[#0B9556] font-semibold text-sm">Dasar</span>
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

                                <!-- Row 2 -->
                                <tr class="hover:bg-gray-50/50 transition duration-150">
                                    <td class="py-4 px-6">
                                        <div class="text-black font-semibold text-base mb-0.5">Strategi Pemasaran
                                            Digital</div>
                                        <div class="text-gray-500 text-sm">Bonggo Kreatif</div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span
                                            class="inline-flex items-center bg-[#DCFCE7] text-[#115E40] px-3 py-1 rounded-full text-xs font-semibold">
                                            Pemasaran
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-black/50 font-light text-sm">Balai Desa Ngasem</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-[#4AA5FF] font-semibold text-sm">Lanjutan</span>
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

        // --- LOGIKA CUSTOM DROPDOWN (KATEGORI & LEVEL) ---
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
</body>

</html>
