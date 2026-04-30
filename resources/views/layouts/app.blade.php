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
        }

        .auth-toggle-btn.active {
            color: #000000;
            /* Teks saat di dalam pill putih jadi hitam/merah tua */
        }

        .auth-toggle-btn:not(.active):hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        #agenda-fullcalendar .fc {
            --fc-border-color: transparent;
            --fc-button-bg-color: transparent;
            --fc-button-border-color: transparent;
            --fc-button-hover-bg-color: transparent;
            --fc-button-hover-border-color: transparent;
            --fc-today-bg-color: transparent;
            --fc-page-bg-color: transparent;
            font-size: 0.82rem;
            background: transparent;
        }

        #agenda-fullcalendar .fc-toolbar.fc-header-toolbar {
            margin-bottom: 0.35rem;
            display: grid;
            grid-template-columns: 24px 1fr 24px;
            align-items: center;
            column-gap: 0.75rem;
        }

        #agenda-fullcalendar .fc-toolbar-chunk:first-child {
            justify-self: start;
        }

        #agenda-fullcalendar .fc-toolbar-chunk:nth-child(2) {
            justify-self: center;
        }

        #agenda-fullcalendar .fc-toolbar-chunk:last-child {
            justify-self: end;
        }

        #agenda-fullcalendar .fc-toolbar-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #1f2937;
            letter-spacing: 0.01em;
        }

        #agenda-fullcalendar .fc-button {
            border-radius: 0 !important;
            text-transform: none;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.1rem;
            min-height: 1.65rem;
            min-width: 1.65rem;
            line-height: 1;
            box-shadow: none !important;
            color: #1f2937 !important;
            border: none !important;
            background: transparent !important;
        }

        #agenda-fullcalendar .fc-button .fc-icon {
            font-size: 1.15rem;
            color: #1f2937;
        }

        #agenda-fullcalendar .fc-button:hover,
        #agenda-fullcalendar .fc-button:focus,
        #agenda-fullcalendar .fc-button:active {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        #agenda-fullcalendar .fc-col-header-cell-cushion {
            font-size: 0.66rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #6b7280;
            padding: 0.26rem 0;
        }

        #agenda-fullcalendar .fc-scrollgrid,
        #agenda-fullcalendar .fc-scrollgrid-section > * {
            border: none !important;
        }

        #agenda-fullcalendar .fc-daygrid-day-frame {
            min-height: 2.1rem;
            padding: 0.02rem 0;
        }

        #agenda-fullcalendar .fc-daygrid-day-number {
            font-size: 0.79rem;
            font-weight: 500;
            color: #4b5563;
            padding: 0.16rem 0.32rem;
            position: relative;
            z-index: 1;
        }

        #agenda-fullcalendar .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
            background: transparent;
            color: #4b5563;
            border-radius: 999px;
            width: auto;
            height: auto;
            display: inline;
            align-items: initial;
            justify-content: initial;
        }

        #agenda-fullcalendar .fc-daygrid-day-number.agenda-date-selected {
            color: #ffffff;
            width: 2rem;
            height: 2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        #agenda-fullcalendar .fc-daygrid-day-number.agenda-date-selected::before {
            content: "";
            position: absolute;
            width: 2rem;
            height: 2rem;
            border-radius: 999px;
            background: #f97316;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
        }

        #agenda-fullcalendar .fc-h-event {
            background-color: #B11217;
            border-color: #B11217;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 1px 6px;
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
