<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UMKM Hub')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif']
                    },
                    colors: {
                        'kediri-green': '#15803D',
                        'kediri-yellow': '#FDCF05',
                        primary: '#15803D',
                        secondary: '#DCFCE7',
                        background: '#F8FAFC',
                    }
                }
            }
        }
    </script>
    @stack('styles')
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
        }

        .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="bg-gray-50 font-sans text-gray-800 antialiased h-screen flex overflow-hidden relative"
    x-data="{ 
          sidebarOpen: false, 
          isMobile: window.innerWidth < 1024,
          isCollapsed: false,
          openDropdown: null,
          init() {
              this.isMobile = window.innerWidth < 1024;
              this.sidebarOpen = window.innerWidth >= 1024;
              
              window.addEventListener('resize', () => {
                  let wasMobile = this.isMobile;
                  this.isMobile = window.innerWidth < 1024;
                  if (this.isMobile && !wasMobile) {
                      this.sidebarOpen = false;
                  } else if (!this.isMobile && wasMobile) {
                      this.sidebarOpen = true;
                  }
              });
          },
          toggleDropdown(key) {
              this.openDropdown = this.openDropdown === key ? null : key;
          }
      }"
    x-init="init()">

    <!-- Sidebar Backdrop -->
    <div x-show="isMobile && sidebarOpen" @click="sidebarOpen = false"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/40 z-40 lg:hidden">
    </div>

    <!-- Sidebar -->
    <aside
        :class="{
            '-translate-x-full': isMobile && !sidebarOpen,
            'translate-x-0': isMobile && sidebarOpen,
            'w-72': !isCollapsed,
            'w-20': isCollapsed && !isMobile
        }"
        class="fixed lg:relative inset-y-0 left-0 z-50 flex flex-col bg-kediri-green text-white transition-all duration-300 shadow-xl lg:translate-x-0 border-r border-white/10 shrink-0">

        <!-- Logo Area -->
        <div class="h-20 flex items-center justify-center bg-white border-b border-gray-100 overflow-hidden px-4 shrink-0">
            <!-- Full Mode (3 Logos Sejajar) -->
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
            <!-- Mini Mode (Logo Tunggal Center) -->
            <div x-show="isCollapsed"
                class="flex items-center justify-center shrink-0 transition-opacity duration-300"
                x-transition:enter="transition-opacity ease-in duration-200">
                <img src="{{ asset('images/logo-kabupaten.png') }}" class="h-10 object-contain" alt="Logo Kab">
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto custom-scrollbar flex flex-col h-full">
            <!-- Usaha -->
            <div class="relative group">
                @if (request()->routeIs('user.dashboard'))
                <div class="absolute left-[-12px] top-1/2 -translate-y-1/2 h-8 w-1 bg-white rounded-r-full"></div>
                @endif
                <a href="{{ route('user.dashboard') }}"
                    class="flex items-center h-11 px-4 rounded-lg transition-all {{ request()->routeIs('user.dashboard') ? 'bg-white/20 text-white shadow-sm font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                    :class="isCollapsed ? 'justify-center' : 'gap-3'">
                    <i class="fas fa-store w-5 h-5 flex items-center justify-center"></i>
                    <span x-show="!isCollapsed" class="whitespace-nowrap">Usaha</span>
                </a>
            </div>

            <!-- Katalog -->
            <div class="relative group mt-1">
                @if (request()->routeIs('user.katalog'))
                <div class="absolute left-[-12px] top-1/2 -translate-y-1/2 h-8 w-1 bg-white rounded-r-full"></div>
                @endif
                <a href="{{ route('user.katalog') }}"
                    class="flex items-center h-11 px-4 rounded-lg transition-all {{ request()->routeIs('user.katalog') ? 'bg-white/20 text-white shadow-sm font-semibold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}"
                    :class="isCollapsed ? 'justify-center' : 'gap-3'">
                    <i class="fas fa-shopping-bag w-5 h-5 flex items-center justify-center"></i>
                    <span x-show="!isCollapsed" class="whitespace-nowrap">Katalog</span>
                </a>
            </div>

            <!-- Pelatihan -->
            <div class="relative group mt-1">
                <a href="#"
                    class="flex items-center h-11 px-4 rounded-lg transition-all text-white/80 hover:bg-white/10 hover:text-white"
                    :class="isCollapsed ? 'justify-center' : 'gap-3'">
                    <i class="fas fa-graduation-cap w-5 h-5 flex items-center justify-center"></i>
                    <span x-show="!isCollapsed" class="whitespace-nowrap">Pelatihan</span>
                </a>
            </div>

            <div class="flex-grow"></div>

            <!-- Logout -->
            <form action="{{ url('/logout') }}" method="POST" class="border-t border-white/10 pt-4">
                @csrf
                <button class="w-full flex items-center h-11 px-4 rounded-lg transition-all text-white/80 hover:bg-white/20 hover:text-white"
                    :class="isCollapsed ? 'justify-center' : 'gap-3'">
                    <i class="fas fa-sign-out-alt w-5 h-5 flex items-center justify-center"></i>
                    <span x-show="!isCollapsed" class="font-medium">Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden w-full">
        <!-- Exact Kedip Styles Header -->
        <header class="h-20 bg-white border-b border-gray-100 shadow-sm flex items-center justify-between px-4 md:px-8 shrink-0 z-30">
            <div class="flex items-center gap-4 w-full">
                <button @click="isMobile ? sidebarOpen = !sidebarOpen : isCollapsed = !isCollapsed"
                    class="p-2.5 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-kediri-green transition-all">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                </button>

                @if (request()->routeIs('user.dashboard'))
                <div class="hidden md:flex relative w-full max-w-md ml-2">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 text-sm"></i>
                    </div>
                    <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-100 rounded-full bg-gray-50/50 focus:outline-none focus:ring-1 focus:ring-kediri-green transition sm:text-sm" placeholder="Pencarian">
                </div>
                @else
                <h1 class="text-xl font-bold text-gray-800 ml-4">@yield('header_title')</h1>
                @endif
            </div>

            <!-- Notif & Profile Capsule -->
            <div class="flex items-center bg-white rounded-full px-2 py-1.5 shadow-[0_4px_12px_rgba(0,0,0,0.05)] border border-gray-50 gap-2 shrink-0 ml-4">
                <button class="w-10 h-10 rounded-full flex items-center justify-center text-gray-400 hover:bg-gray-50 hover:text-kediri-green transition relative">
                    <i class="fas fa-bell"></i>
                    <span class="absolute top-2.5 right-2.5 block h-2 w-2 rounded-full bg-red-500 ring-1 ring-white"></span>
                </button>

                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200 transition overflow-hidden">
                        <i class="fas fa-user-circle text-xl"></i>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        x-transition:enter="transition duration-100 ease-out"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">
                        <div class="px-5 py-3 border-b border-gray-50">
                            <p class="font-bold text-gray-800">User UMKM</p>
                            <p class="text-xs text-gray-400">user@kediri.go.id</p>
                        </div>
                        <a href="{{ url('/user/profile') }}" class="block px-5 py-2.5 text-sm text-gray-600 hover:bg-gray-50 hover:text-kediri-green transition">Profile Kamu</a>
                        <form action="{{ url('/logout') }}" method="POST">
                            @csrf
                            <button class="block w-full text-left px-5 py-2.5 text-sm text-red-500 hover:bg-red-50 transition">Keluar Halaman</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar bg-[#FDFDFD]">
            @yield('content')
        </div>
    </main>

    @yield('modals')
    @stack('scripts')
</body>

</html>