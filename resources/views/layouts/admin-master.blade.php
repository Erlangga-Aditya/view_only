<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - UMKM Hub')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    },
                    colors: {
                        primary: '#1F935E',
                        bgcanvas: '#F8FAFC',
                        warning: '#FDC040',
                        info: '#4AA5FF',
                        tableheader: '#F5F8FC',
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

<body class="font-sans text-gray-800 antialiased bg-bgcanvas overflow-hidden">
    <div class="flex h-screen w-full">
        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden transition-opacity"
            onclick="toggleSidebar()"></div>

        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-300 ease-in-out bg-primary shadow-xl shrink-0">
            <div
                class="h-20 bg-white flex items-center px-6 shrink-0 shadow-sm rounded-br-2xl lg:rounded-none lg:shadow-md z-10">
                <div class="flex items-center cursor-pointer">
                    <div
                        class="w-10 h-10 bg-[#0B9556] rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg mr-3">
                        K</div>
                    <span class="font-bold text-xl text-[#0B9556] tracking-wide">UMKM<span
                            class="text-warning">Kediri</span></span>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto py-6 px-4 space-y-2 custom-scrollbar">
                <a href="{{ url('/admin/dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200 {{ request()->is('admin/dashboard') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-chart-pie w-6 text-center mr-3 text-lg"></i> Dashboard
                </a>
                <a href="/admin/umkm"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200 {{ request()->is('admin/data-umkm*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-box w-6 text-center mr-3 text-lg"></i> Data UMKM
                </a>
                <a href="{{ url('/admin/verifikasi-akun') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200 {{ request()->is('admin/verifikasi-akun*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-file-signature w-6 text-center mr-3 text-lg"></i> Verifikasi Akun
                </a>
                <a href="{{ url('/admin/verifikasi-usaha') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200 {{ request()->is('admin/verifikasi-usaha*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-file-signature w-6 text-center mr-3 text-lg"></i> Verifikasi Usaha
                </a>
                <a href="{{ url('/admin/katalog') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200 {{ request()->is('admin/katalog*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-book-open w-6 text-center mr-3 text-lg"></i> Katalog
                </a>
            </div>
        </aside>

        <main class="flex-1 flex flex-col w-full h-full overflow-hidden relative">

            <header
                class="h-20 bg-bgcanvas/80 backdrop-blur-md border-b border-gray-200 flex items-center justify-between px-6 shrink-0 z-30">
                <div class="flex items-center flex-1 gap-4">
                    <button onclick="toggleSidebar()"
                        class="lg:hidden text-gray-500 hover:text-primary focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <div class="hidden sm:block text-xl font-bold text-gray-800">
                        @yield('header_title')
                    </div>
                </div>

                <div class="flex items-center gap-5 ml-4">
                    <button class="relative text-gray-500 hover:text-primary transition">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 flex h-3 w-3">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                    </button>

                    <div class="relative">
                        <button onclick="toggleDropdown()" id="profileBtn"
                            class="w-10 h-10 bg-[#D9D9D9] rounded-full flex items-center justify-center hover:ring-2 hover:ring-primary/50 transition focus:outline-none shadow-sm">
                            <i class="fas fa-user text-gray-600"></i>
                        </button>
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
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                    <i class="fas fa-sign-out-alt mr-2 w-4 text-center"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar relative">
                @yield('content')
                <div class="h-10"></div>
            </div>
        </main>
    </div>

    @yield('modals')

    <script>
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        function toggleDropdown() {
            profileDropdown.classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });

        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            const isClosed = sidebar.classList.contains('-translate-x-full');
            if (isClosed) {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.remove('hidden');
                setTimeout(() => sidebarOverlay.classList.remove('opacity-0'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('opacity-0');
                setTimeout(() => sidebarOverlay.classList.add('hidden'), 300);
            }
        }
    </script>
    @stack('scripts')
</body>

</html>
