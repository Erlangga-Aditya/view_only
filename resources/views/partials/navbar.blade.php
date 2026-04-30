    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-white shadow-navbar z-50 h-[72px] flex items-center">
        <div class="max-w-[1180px] mx-auto px-6 w-full h-full flex items-center">
            <div class="flex justify-between items-center w-full">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-2 md:gap-3">
                    <img src="{{ asset('images/logo-kabupaten.png') }}" class="h-8 md:h-10 object-contain" alt="Logo Kab">
                    <div class="h-5 md:h-6 w-px bg-gray-200 mx-0.5 md:mx-1"></div>
                    <img src="{{ asset('images/logo-kediri-berbudaya.png') }}" class="h-6 md:h-8 object-contain" alt="Logo Kediri">
                    <img src="{{ asset('images/logo-kementerian-umkm.png') }}" class="h-6 md:h-8 object-contain" alt="Logo UMKM">
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-8">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition-colors font-medium h-[72px] flex items-center text-[15px]">Beranda</a>
                    <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition-colors font-medium h-[72px] flex items-center text-[15px]">Katalog</a>
                    <a href="{{ route('pelatihan') }}" class="{{ request()->routeIs('pelatihan') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition-colors font-medium h-[72px] flex items-center text-[15px]">Pelatihan</a>
                    <a href="{{ route('berita') }}" class="{{ request()->routeIs('berita') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition-colors font-medium h-[72px] flex items-center text-[15px]">Berita & Info</a>
                    <a href="{{ route('data.umkm') }}" class="{{ request()->routeIs('data.umkm') ? 'text-brand' : 'text-gray-600 hover:text-brand' }} transition-colors font-medium h-[72px] flex items-center text-[15px]">Data UMKM</a>
                </div>

                <!-- Action Button (Static Capsule) -->
                <div class="hidden md:flex items-center">
                    <div class="auth-toggle-container">
                        <div class="auth-toggle-slider {{ request()->routeIs('login') ? 'masuk' : 'daftar' }}"></div>
                        <a href="{{ route('login') }}" class="auth-toggle-btn {{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a>
                        <a href="{{ route('register') }}" class="auth-toggle-btn {{ !request()->routeIs('login') ? 'active' : '' }}">Daftar</a>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex items-center md:hidden">
                    <button id="mobile-menu-btn"
                        class="text-brand focus:outline-none p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg absolute w-full left-0 top-[72px] overflow-hidden">
            <div class="px-6 py-4 space-y-3 flex flex-col">
                <a href="{{ route('home') }}" class="block px-4 py-3 {{ request()->routeIs('home') ? 'text-brand font-bold bg-brand/5' : 'text-gray-600 font-semibold hover:bg-gray-50' }} rounded-xl">Beranda</a>
                <a href="{{ route('katalog') }}" class="block px-4 py-3 {{ request()->routeIs('katalog') ? 'text-brand font-bold bg-brand/5' : 'text-gray-600 font-semibold hover:bg-gray-50' }} rounded-xl">Katalog</a>
                <a href="{{ route('pelatihan') }}" class="block px-4 py-3 {{ request()->routeIs('pelatihan') ? 'text-brand font-bold bg-brand/5' : 'text-gray-600 font-semibold hover:bg-gray-50' }} rounded-xl">Pelatihan</a>
                <a href="{{ route('berita') }}" class="block px-4 py-3 {{ request()->routeIs('berita') ? 'text-brand font-bold bg-brand/5' : 'text-gray-600 font-semibold hover:bg-gray-50' }} rounded-xl">Berita & Info</a>
                <a href="{{ route('data.umkm') }}" class="block px-4 py-3 {{ request()->routeIs('data.umkm') ? 'text-brand font-bold bg-brand/5' : 'text-gray-600 font-semibold hover:bg-gray-50' }} rounded-xl">Data UMKM</a>

                <div class="flex flex-col gap-3 pt-3 border-t border-gray-100">
                    <div class="flex gap-2">
                        <a href="{{ route('login') }}" class="flex-1 bg-brand text-white px-6 py-3 text-center font-bold rounded-xl hover:bg-brand-dark transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 border-2 border-brand text-brand bg-white px-6 py-3 text-center font-bold rounded-xl hover:bg-gray-50 transition-colors">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
