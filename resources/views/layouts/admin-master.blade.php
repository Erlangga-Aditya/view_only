<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin - UMKM Hub')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts (Using Tailwind CDN and Alpine.js for ease of swap as requested) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                        'kediri-green': '#15803D',
                        'kediri-yellow': '#FFBF47',
                        'kediri-bg': '#F0F9F4',
                        'primary': '#15803D',
                    }
                }
            }
        }
    </script>

    @stack('styles')
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50">
    <div x-data="{ 
            sidebarOpen: false, 
            isMobile: window.innerWidth < 1024,
            isCollapsed: false,
            openDropdown: null,
            init() {
                this.isMobile = window.innerWidth < 1024;
                this.sidebarOpen = window.innerWidth >= 1024;
                this.isCollapsed = false;

                // Auto-open dropdowns based on current route
                if ('{{ request()->is('admin/data-umkm*') || request()->is('admin/verifikasi-*') }}') {
                    this.openDropdown = 'dataMaster';
                }

                window.addEventListener('resize', () => {
                    let wasMobile = this.isMobile;
                    this.isMobile = window.innerWidth < 1024;
                    
                    if (this.isMobile && !wasMobile) {
                        this.sidebarOpen = false;
                        this.isCollapsed = false;
                    } else if (!this.isMobile && wasMobile) {
                        this.sidebarOpen = true;
                    }
                });
            },
            toggleDropdown(key) {
                if (this.isCollapsed && !this.isMobile) {
                    this.isCollapsed = false;
                    this.openDropdown = key;
                } else {
                    this.openDropdown = this.openDropdown === key ? null : key;
                }
            }
        }"
        x-init="init()"
        class="flex h-screen overflow-hidden relative font-sans">

        <!-- Mobile Backdrop -->
        <div x-show="isMobile && sidebarOpen"
            @click="sidebarOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-black/40 z-40 lg:hidden">
        </div>

        <!-- Sidebar (Adapted from Kedip) -->
        <aside
            :class="{
                '-translate-x-full': isMobile && !sidebarOpen,
                'translate-x-0': isMobile && sidebarOpen,
                'w-72': !isCollapsed,
                'w-20': isCollapsed && !isMobile
            }"
            class="fixed lg:relative inset-y-0 left-0 z-50 flex flex-col bg-kediri-green text-white/90 transition-all duration-300 ease-in-out shadow-xl lg:translate-x-0 border-r border-white/10 shrink-0">

            <!-- Logo Area -->
            <div class="h-20 flex items-center justify-center bg-white border-b border-gray-100 overflow-hidden px-4 shrink-0">
                <!-- Full Mode -->
                <div x-show="!isCollapsed"
                    class="flex items-center gap-3 whitespace-nowrap transition-opacity duration-300"
                    x-transition:enter="transition-opacity ease-in duration-200">
                    <div class="flex items-center shrink-0">
                        <img src="{{ asset('images/logo-kabupaten.png') }}" class="h-9 object-contain" alt="Logo Kab">
                    </div>
                    <div class="flex items-center shrink-0">
                        <img src="{{ asset('images/logo-kediri-berbudaya.png') }}" class="h-7 object-contain" alt="Logo Kediri">
                    </div>
                    <div class="flex items-center shrink-0">
                        <img src="{{ asset('images/logo-kementerian-umkm.png') }}" class="h-7 object-contain" alt="Logo UMKM">
                    </div>
                </div>
                <!-- Mini Mode -->
                <div x-show="isCollapsed"
                    class="flex items-center justify-center shrink-0 transition-opacity duration-300"
                    x-transition:enter="transition-opacity ease-in duration-200">
                    <img src="{{ asset('images/logo-kabupaten.png') }}" class="h-10 object-contain" alt="Logo Kab">
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto custom-scrollbar flex flex-col h-full">

                <!-- Dashboard -->
                <div class="relative group">
                    @if (request()->routeIs('admin.dashboard'))
                    <div class="absolute left-[-12px] top-1/2 -translate-y-1/2 h-8 w-1 bg-white rounded-r-full"></div>
                    @endif
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center h-11 px-4 rounded-lg transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white shadow-sm' : 'hover:bg-white/10 text-white/80' }}"
                        :class="isCollapsed ? 'justify-center' : 'gap-3'">
                        <i class="fas fa-chart-pie w-5 h-5 flex items-center justify-center"></i>
                        <span x-show="!isCollapsed" class="font-semibold whitespace-nowrap">Dashboard</span>
                    </a>
                </div>

                <!-- Data Master Dropdown -->
                <div x-data="{ id: 'dataMaster' }" class="space-y-1 relative group">
                    @if (request()->routeIs('admin.umkm') || request()->routeIs('admin.verifikasi-*'))
                    <div class="absolute left-[-12px] top-[22px] -translate-y-1/2 h-8 w-1 bg-white rounded-r-full"></div>
                    @endif
                    <button @click="toggleDropdown('dataMaster')"
                        class="w-full flex items-center h-11 px-4 rounded-lg transition-all {{ request()->routeIs('admin.umkm') || request()->routeIs('admin.verifikasi-*') ? 'bg-white/10 text-white' : 'hover:bg-white/10 text-white/80' }}"
                        :class="isCollapsed ? 'justify-center' : 'gap-3'">
                        <i class="fas fa-database w-5 h-5 flex items-center justify-center"></i>
                        <span x-show="!isCollapsed" class="font-semibold flex-1 text-left">Data Master</span>
                        <i x-show="!isCollapsed" class="fas fa-chevron-down text-xs transition-transform duration-200" :class="openDropdown === 'dataMaster' ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- Submenu Data Master -->
                    <div x-show="openDropdown === 'dataMaster' && !isCollapsed"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="pl-11 space-y-1">
                        <a href="{{ route('admin.umkm') }}" class="flex items-center h-10 px-4 rounded-lg hover:bg-white/10 transition-colors text-sm font-medium {{ request()->routeIs('admin.umkm') ? 'text-white font-bold underline decoration-2 underline-offset-4' : 'text-white/60 hover:text-white' }}">Data UMKM</a>
                        <a href="{{ route('admin.verifikasi-akun') }}" class="flex items-center h-10 px-4 rounded-lg hover:bg-white/10 transition-colors text-sm font-medium {{ request()->routeIs('admin.verifikasi-akun') ? 'text-white font-bold underline decoration-2 underline-offset-4' : 'text-white/60 hover:text-white' }}">Verifikasi Akun</a>
                        <a href="{{ route('admin.verifikasi-usaha') }}" class="flex items-center h-10 px-4 rounded-lg hover:bg-white/10 transition-colors text-sm font-medium {{ request()->routeIs('admin.verifikasi-usaha') ? 'text-white font-bold underline decoration-2 underline-offset-4' : 'text-white/60 hover:text-white' }}">Verifikasi Usaha</a>
                    </div>
                </div>

                <!-- Katalog -->
                <div class="relative group">
                    @if (request()->routeIs('admin.katalog'))
                    <div class="absolute left-[-12px] top-1/2 -translate-y-1/2 h-8 w-1 bg-white rounded-r-full"></div>
                    @endif
                    <a href="{{ route('admin.katalog') }}"
                        class="flex items-center h-11 px-4 rounded-lg transition-all {{ request()->routeIs('admin.katalog') ? 'bg-white/20 text-white shadow-sm' : 'hover:bg-white/10 text-white/80' }}"
                        :class="isCollapsed ? 'justify-center' : 'gap-3'">
                        <i class="fas fa-shopping-bag w-5 h-5 flex items-center justify-center"></i>
                        <span x-show="!isCollapsed" class="font-semibold whitespace-nowrap">Katalog</span>
                    </a>
                </div>

                <!-- Pelatihan Dropdown -->
                <div x-data="{ id: 'pelatihan' }" class="space-y-1 relative group">
                    <button @click="toggleDropdown('pelatihan')"
                        class="w-full flex items-center h-11 px-4 rounded-lg transition-all hover:bg-white/10 text-white/80"
                        :class="isCollapsed ? 'justify-center' : 'gap-3'">
                        <i class="fas fa-graduation-cap w-5 h-5 flex items-center justify-center"></i>
                        <span x-show="!isCollapsed" class="font-semibold flex-1 text-left">Pelatihan</span>
                        <i x-show="!isCollapsed" class="fas fa-chevron-down text-xs transition-transform duration-200" :class="openDropdown === 'pelatihan' ? 'rotate-180' : ''"></i>
                    </button>

                    <!-- Submenu Pelatihan -->
                    <div x-show="openDropdown === 'pelatihan' && !isCollapsed"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="pl-11 space-y-1">
                        <a href="#" class="flex items-center h-10 px-4 rounded-lg hover:bg-white/10 transition-colors text-sm font-medium text-white/60 hover:text-white">Kategori Pelatihan</a>
                    </div>
                </div>

                <!-- Spacer -->
                <div class="flex-grow"></div>

                <!-- Bottom Section (Logout) -->
                <div class="pt-4 mt-4 border-t border-white/20">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center h-11 px-4 rounded-lg transition-all group relative text-white/90 hover:bg-white/20"
                            :class="isCollapsed ? 'justify-center' : 'gap-3'">
                            <i class="fas fa-sign-out-alt w-5 h-5 flex items-center justify-center"></i>
                            <span x-show="!isCollapsed" class="font-medium whitespace-nowrap">Keluar</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col overflow-hidden relative transition-all duration-300 w-full">

            <!-- Top Header (Exact Kedip Style) -->
            <header class="h-20 flex items-center justify-between bg-white px-4 md:px-8 shadow-sm z-10 sticky top-0 border-b border-gray-100 shrink-0">

                <div class="flex items-center gap-4 w-full">
                    <!-- Toggle Button -->
                    <button @click="isMobile ? sidebarOpen = !sidebarOpen : isCollapsed = !isCollapsed"
                        class="p-2.5 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-kediri-green focus:outline-none transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                    </button>

                    <!-- Header Content: Search Bar for Dashboard, Title for Others -->
                    @if (request()->routeIs('admin.dashboard'))
                    <!-- Search Bar (Pill Shape) -->
                    <div class="hidden md:block relative w-full max-w-md ml-2">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-full leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-kediri-green focus:border-kediri-green sm:text-sm transition duration-150 ease-in-out" placeholder="Pencarian">
                    </div>
                    @else
                    <!-- Page Title (Default for other pages) -->
                    <div class="hidden sm:block text-xl font-bold text-gray-800 ml-4">
                        @yield('header_title', 'Admin Panel')
                    </div>
                    @endif
                </div>

                <!-- Right Menu (Notif & Profile Capsule) -->
                <div class="flex items-center bg-white rounded-full px-2 py-1.5 shadow-[0_4px_12px_rgba(0,0,0,0.05)] border border-gray-50 gap-2 shrink-0 ml-4">
                    <!-- Notification Bell -->
                    <button class="w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-50 hover:text-kediri-green transition relative">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-2.5 right-2.5 block h-2 w-2 rounded-full bg-red-500 ring-1 ring-white"></span>
                    </button>

                    <!-- User Profile Dropdown -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200 transition overflow-hidden">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900">Admin UMKM</p>
                                <p class="text-xs text-gray-500 truncate">admin@kediri.go.id</p>
                            </div>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-8 custom-scrollbar">
                @yield('content')
            </main>

        </div>
    </div>

    @yield('modals')


    @stack('scripts')
</body>

</html>