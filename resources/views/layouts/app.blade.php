<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal UMKM Kab. Kediri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#A4161A',
                            dark: '#660708',
                            light: '#BA181B',
                        },
                        secondary: '#F59E0B',
                        primary: '#15803D',
                        'brand-text': '#111111',
                        'para-text': '#3F3F46',
                        'hero-bg': '#E3C3A2',
                    },
                    boxShadow: {
                        'navbar': '0 4px 15px rgba(0,0,0,0.08)',
                        'btn-primary': '0 10px 20px rgba(164, 22, 26, 0.25)',
                        'btn-primary-hover': '0 14px 24px rgba(164, 22, 26, 0.35)',
                        'img-hero': '0 20px 35px rgba(0,0,0,0.12)',
                        'soft': '0 10px 30px rgba(0, 0, 0, 0.05)',
                        'float': '0 15px 40px rgba(0, 0, 0, 0.08)',
                    },
                    borderRadius: {
                        'xl': '12px',
                        '2xl': '16px',
                        '20px': '20px',
                        '3xl': '24px',
                        'pill': '999px',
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
            border-radius: 4px;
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

        .batik-bg {
            background-color: #FDF4E9;
        }

        .hero-section {
            position: relative;
            background: linear-gradient(to bottom, #F1E4D6 0%, #E6C6A6 100%);
        }

        .hero-section::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.25), transparent 60%);
            pointer-events: none;
        }

        /* TOGGLE COMPONENT STYLES (EXACT IMAGE MATCH) */
        .auth-toggle-container {
            display: flex;
            position: relative;
            width: 210px;
            height: 44px;
            background-color: #B11217;
            /* Sesuai gambar: background merah */
            border-radius: 999px;
            padding: 4px;
            /* Memberi jarak agar pill putih di dalam terlihat lonjong */
            cursor: pointer;
            user-select: none;
            overflow: hidden;
        }

        .auth-toggle-slider {
            position: absolute;
            top: 4px;
            left: 4px;
            width: calc(50% - 4px);
            height: calc(100% - 8px);
            background-color: #FFFFFF;
            /* Pill putih lonjong */
            border-radius: 999px;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1;
        }

        .auth-toggle-slider.masuk {
            transform: translateX(0%);
        }

        .auth-toggle-slider.daftar {
            transform: translateX(100%);
        }

        .auth-toggle-btn {
            flex: 1;
            height: 100%;
            background: transparent;
            border: none;
            outline: none !important;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: #FFFFFF;
            /* Teks saat di background merah jadi putih */
            position: relative;
            z-index: 2;
            cursor: pointer;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
        }

        .auth-toggle-btn.active {
            color: #000000;
            /* Teks saat di dalam pill putih jadi hitam/merah tua */
        }

        .auth-toggle-btn:not(.active):hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        #agenda-fullcalendar .fc {
            background: white;
            padding: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            font-size: 11px;
        }

        #agenda-fullcalendar .fc-toolbar-title {
            font-size: 14px !important;
            font-weight: 700;
            color: #A4161A;
        }

        #agenda-fullcalendar .fc-button {
            background: #A4161A !important;
            border: none !important;
            padding: 4px 8px !important;
            font-size: 10px !important;
            text-transform: capitalize !important;
        }

        #agenda-fullcalendar .fc-event {
            background: #A4161A !important;
            border: none !important;
            padding: 2px 4px !important;
            border-radius: 4px !important;
            font-size: 9px !important;
        }

        #agenda-fullcalendar .fc-col-header-cell {
            background: #f8fafc;
            padding: 8px 0 !important;
        }

        #agenda-fullcalendar .fc-daygrid-day-number {
            font-weight: 600;
            color: #475569;
            padding: 4px !important;
        }

        #agenda-fullcalendar .fc-day-today {
            background: #fff1f2 !important;
        }

        #agenda-fullcalendar .fc-scrollgrid {
            border-radius: 12px !important;
            overflow: hidden !important;
            border: 1px solid #e2e8f0 !important;
        }

        #agenda-fullcalendar .fc-daygrid-day-events {
            min-height: 0 !important;
            margin-top: 0;
        }

        #agenda-fullcalendar .fc-scroller {
            overflow: hidden !important;
        }

    </style>
</head>

<body class="font-sans bg-[#F8FAFC] text-gray-800 antialiased overflow-x-hidden">

@include('partials.navbar')
    <main>
        @yield('content')
    </main>
    @include('partials.footer')
    <script>
        // --- MOBILE NAVBAR LOGIC ---
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        function toggleMobileMenu() {
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                mobileMenuBtn.innerHTML = '<i class="fas fa-times text-2xl"></i>';
            } else {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars text-2xl"></i>';
            }
        }

        if(mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        }
    </script>
    @stack('scripts')
</body>
</html>
