<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UMKM Hub')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    },
                    colors: {
                        primary: '#0193DE',
                        secondary: '#98DBFE',
                        background: '#F8FAFC',
                        textgray: '#B5B5B5',
                        modalbg: '#F3F6F9',
                        darkcard: '#1B2433'
                    }
                }
            }
        }
    </script>
    @stack('styles')
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 20px;
        }

        .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background-color: #94a3b8;
        }
    </style>
</head>

<body class="bg-background font-sans text-gray-800 antialiased h-screen flex overflow-hidden relative">

    <div id="sidebar-overlay"
        class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-20 hidden transition-opacity duration-300 opacity-0 md:hidden">
    </div>

    <aside id="sidebar"
        class="fixed md:static inset-y-0 left-0 w-64 bg-primary text-white flex flex-col h-full shadow-xl z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-300 flex-shrink-0">
        <div class="p-5 flex items-center justify-between">
            <div class="bg-white rounded-xl p-3 flex items-center gap-3 shadow-sm w-full">
                <div class="bg-primary text-white p-2 rounded-lg flex items-center justify-center">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <span class="text-primary font-bold text-lg leading-tight">UMKM<br>Hub</span>
            </div>
            <button id="close-sidebar" class="md:hidden text-white/80 hover:text-white p-2 ml-2">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto mt-2 custom-scrollbar pb-6 px-3">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('user.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('user.dashboard') ? 'bg-white/10 text-white font-medium' : 'text-blue-100 hover:bg-white/10 hover:text-white transition-colors' }} rounded-lg">
                        <i data-lucide="store" class="w-5 h-5"></i>
                        <span>Usaha</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
                        <i data-lucide="pie-chart" class="w-5 h-5"></i>
                        <span>Analitik Gabungan</span>
                    </a>
                </li>
            </ul>

            <div class="mt-8 mb-2 px-4">
                <p class="text-blue-200 text-xs font-semibold uppercase tracking-wider">Kelola UMKM</p>
            </div>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('user.katalog') }}"
                        class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('user.katalog') ? 'bg-white/10 text-white font-medium' : 'text-blue-100 hover:bg-white/10 hover:text-white transition-colors' }} rounded-lg">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                        <span>Katalog</span>
                    </a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
                        <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                        <span>Pelatihan</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden w-full">
        <header
            class="h-20 bg-white border-b border-gray-100 shadow-sm flex items-center justify-between px-4 sm:px-8 flex-shrink-0 z-10">
            <div class="flex items-center gap-4">
                <button id="mobile-menu-btn"
                    class="md:hidden p-2 -ml-2 text-gray-500 hover:bg-gray-100 rounded-lg transition-colors">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h1 class="text-lg sm:text-xl font-bold text-gray-800">@yield('header_title')</h1>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <button class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-full transition-colors">
                    <i data-lucide="bell" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    <span
                        class="absolute top-1.5 right-1.5 w-2 sm:w-2.5 h-2 sm:h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                </button>

                <div class="relative">
                    <button id="profile-btn"
                        class="flex items-center gap-2 p-1 pl-2 pr-2 sm:pr-3 hover:bg-gray-50 rounded-full border border-gray-200 transition-colors focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <div
                            class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xs sm:text-sm">
                            A</div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500 hidden sm:block"></i>
                    </button>

                    <div id="profile-dropdown"
                        class="hidden absolute right-0 top-full mt-3 w-[calc(100vw-2rem)] sm:w-72 max-w-[288px] bg-white rounded-[24px] shadow-[0_10px_40px_rgba(0,0,0,0.08)] border border-gray-100 z-50 transform opacity-0 transition-all duration-200 origin-top-right scale-95 p-5 pb-6">
                        <div
                            class="absolute -top-2.5 right-6 w-5 h-5 bg-white rotate-45 border-t border-l border-gray-100 rounded-tl-sm z-0">
                        </div>
                        <div class="relative z-10 bg-white">
                            <div class="mb-4">
                                <p class="font-bold text-gray-800 text-base">User UMKM</p>
                                <p class="text-gray-500 text-sm">User@kediri.go.id</p>
                            </div>
                            <hr class="border-gray-100 mb-4">
                            <a href="{{ url('/user/profile') }}"
                                class="flex items-center gap-3 text-gray-700 hover:text-primary mb-5 transition-colors group">
                                <i data-lucide="circle-user" class="w-6 h-6 text-gray-600 group-hover:text-primary"></i>
                                <span class="text-sm font-medium">Lihat Profile</span>
                            </a>
                            <div class="mb-5">
                                <p class="font-bold text-textgray text-xs mb-3">Usaha Saya</p>
                                <div id="dropdown-usaha-list"
                                    class="max-h-40 overflow-y-auto custom-scrollbar pr-2 mb-3 space-y-2">
                                    <div class="flex justify-center py-2"><i data-lucide="loader"
                                            class="w-5 h-5 animate-spin text-gray-400"></i></div>
                                </div>
                                <a href="{{ route('user.usaha') }}"
                                    class="flex items-center justify-between group cursor-pointer block pt-3 border-t border-gray-50">
                                    <p
                                        class="font-bold text-textgray text-sm group-hover:text-primary transition-colors">
                                        Tambahkan Usaha Baru</p>
                                    <button
                                        class="w-8 h-8 rounded-lg bg-secondary text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-colors flex-shrink-0 pointer-events-none">
                                        <i data-lucide="plus" class="w-5 h-5"></i>
                                    </button>
                                </a>
                            </div>
                            <hr class="border-gray-100 mb-4">
                            <form action="{{ url('/logout') }}" method="POST">
                                @csrf
                                <button
                                    class="flex items-center gap-3 w-full text-gray-700 hover:text-red-600 transition-colors group">
                                    <i data-lucide="log-out" class="w-6 h-6 text-gray-600 group-hover:text-red-600"></i>
                                    <span class="text-sm font-medium">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-4 sm:p-8 custom-scrollbar">
            @yield('content')
        </div>
    </main>

    @yield('modals')

    <script>
        lucide.createIcons();
        const baseUrl = "{{ env('API_STORAGE', 'http://127.0.0.1:8000/storage/') }}";

        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        function toggleSidebar(state) {
            if (state) {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.remove('hidden');
                setTimeout(() => sidebarOverlay.classList.remove('opacity-0', 'opacity-100'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.remove('opacity-100');
                sidebarOverlay.classList.add('opacity-0');
                setTimeout(() => sidebarOverlay.classList.add('hidden'), 300);
            }
        }
        document.getElementById('mobile-menu-btn').addEventListener('click', () => toggleSidebar(true));
        document.getElementById('close-sidebar').addEventListener('click', () => toggleSidebar(false));
        sidebarOverlay.addEventListener('click', () => toggleSidebar(false));

        const profileBtn = document.getElementById('profile-btn');
        const dropdown = document.getElementById('profile-dropdown');
        let isDropdownOpen = false;
        let isDropdownLoaded = false;

        function toggleDropdown(state) {
            isDropdownOpen = state !== undefined ? state : !isDropdownOpen;
            if (isDropdownOpen) {
                dropdown.classList.remove('hidden');
                setTimeout(() => {
                    dropdown.classList.remove('opacity-0', 'scale-95');
                    dropdown.classList.add('opacity-100', 'scale-100');
                }, 10);
                if (!isDropdownLoaded) loadDropdownUsaha();
            } else {
                dropdown.classList.remove('opacity-100', 'scale-100');
                dropdown.classList.add('opacity-0', 'scale-95');
                setTimeout(() => {
                    dropdown.classList.add('hidden');
                }, 200);
            }
        }
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleDropdown();
        });
        document.addEventListener('click', (e) => {
            if (isDropdownOpen && !dropdown.contains(e.target) && e.target !== profileBtn) toggleDropdown(false);
        });

        function loadDropdownUsaha() {
            const listContainer = document.getElementById('dropdown-usaha-list');
            fetch('/user/my-umkm-list').then(r => r.json()).then(res => {
                listContainer.innerHTML = '';
                if (res.status === 'success' && res.data && res.data.length > 0) {
                    res.data.forEach(usaha => {
                        let fotoHtml = usaha.foto_nib ?
                            `<img src="${baseUrl}${usaha.foto_nib}" class="w-full h-full object-cover rounded-lg">` :
                            `<span class="text-[9px] text-gray-600 font-medium">Foto</span>`;
                        let indicatorColor = usaha.status === 1 ? 'bg-[#22C55E]' : 'bg-[#FFC107]';
                        listContainer.innerHTML +=
                            `<a href="/katalog/${usaha.id}" class="flex items-center gap-3 cursor-pointer group hover:bg-gray-50 p-1.5 rounded-xl transition-colors"><div class="w-10 h-10 bg-[#D9D9D9] rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden border border-gray-100">${fotoHtml}</div><div class="flex-1 flex items-center justify-between gap-2 overflow-hidden"><div class="flex flex-col overflow-hidden"><p class="text-gray-800 text-sm font-semibold group-hover:text-primary transition-colors truncate">${usaha.nama_usaha}</p><p class="text-[10px] text-gray-400 truncate">${usaha.bidang ? usaha.bidang.nama_bidang : 'UMKM'}</p></div><div class="w-2.5 h-2.5 ${indicatorColor} rounded-full flex-shrink-0"></div></div></a>`;
                    });
                    isDropdownLoaded = true;
                } else {
                    listContainer.innerHTML =
                        `<div class="text-center py-3"><p class="text-xs text-gray-500">${res.message || 'Belum ada usaha.'}</p></div>`;
                }
            });
        }
    </script>
    @stack('scripts')
</body>

</html>
