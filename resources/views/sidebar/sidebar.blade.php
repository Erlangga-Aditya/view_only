<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                        tableheader: '#F5F8FC',
                    }
                }
            }
        }
    </script>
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

                <a href="{{ url('/admin/dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200
        {{ request()->is('admin/dashboard') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-chart-pie w-6 text-center mr-3 text-lg"></i>
                    Dashboard
                </a>

                <a href="/admin/umkm"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200
        {{ request()->is('admin/data-umkm*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-box w-6 text-center mr-3 text-lg"></i>
                    Data UMKM
                </a>

                <a href="{{ url('/admin/verifikasi-akun') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200
        {{ request()->is('admin/verifikasi-akun*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-file-signature w-6 text-center mr-3 text-lg"></i>
                    Verifikasi Akun
                </a>
                <a href="{{ url('/admin/verifikasi-usaha') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200
        {{ request()->is('admin/verifikasi-usaha*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-file-signature w-6 text-center mr-3 text-lg"></i>
                    Verifikasi Usaha
                </a>

                <a href="{{ url('/admin/katalog') }}"
                    class="flex items-center px-4 py-3 rounded-xl font-medium transition-all duration-200
        {{ request()->is('admin/katalog*') ? 'bg-white/20 text-white shadow-md' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-book-open w-6 text-center mr-3 text-lg"></i>
                    Katalog
                </a>
            </div>
        </aside>

        @yield('content')

</body>

</html>
