<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BengkelKu - Solusi Otomotif Terpercaya')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        heading: ['"Plus Jakarta Sans"', '"Outfit"', 'sans-serif'],
                    },
                    colors: {
                        nordic: {
                            canvas: '#FFFFFF',
                            soft: '#F7F7F8',
                            charcoal: '#1E1F24',
                            terracotta: '#E76C55',
                            tint: '#FCEEEA',
                            onyx: '#191A1E',
                            ash: '#8A8D95',
                            stroke: '#ECECED',
                            peach: '#FDF2ED',
                            sage: '#EFF6F1',
                            lilac: '#F3F0F8',
                            blue: '#EDF4FB',
                        },
                        brand: {
                            50: '#FCEEEA',
                            100: '#FADCD6',
                            200: '#F5B9AD',
                            300: '#F09684',
                            400: '#ED826E',
                            500: '#E76C55',
                            600: '#D45740',
                            700: '#B2432F',
                            800: '#8F3525',
                            900: '#6E281C',
                        },
                        dark: {
                            bg: '#0c0e12',
                            card: '#14171f',
                            card2: '#1b202c',
                            border: '#242a38',
                            muted: '#6b7280',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        :root {
            --color-canvas-white: #FFFFFF;
            --color-card-soft-neutral: #F7F7F8;
            --color-charcoal-hero: #1E1F24;
            --color-terracotta-flame: #E76C55;
            --color-terracotta-tint: #FCEEEA;
            --color-onyx-primary: #191A1E;
            --color-ash-secondary: #8A8D95;
            --color-search-border: #ECECED;
        }

        body {
            background-color: var(--color-canvas-white);
            color: var(--color-onyx-primary);
            font-family: 'Plus Jakarta Sans', Inter, sans-serif;
            overflow-x: hidden;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F7F7F8;
        }
        ::-webkit-scrollbar-thumb {
            background: #DCDCE0;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #E76C55;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .gradient-brand {
            background: #E76C55;
        }
        .gradient-brand:hover {
            background: #D45740;
        }
        .studio-shadow {
            filter: drop-shadow(0 10px 14px rgba(25, 26, 30, 0.12));
        }
        .card-glow {
            transition: transform 0.25s ease, background-color 0.25s ease;
        }
        .card-glow:hover {
            background-color: #F2F2F4;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-nordic-canvas text-nordic-onyx min-h-screen flex flex-col selection:bg-nordic-terracotta selection:text-white antialiased">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none"></div>

    @yield('content')

    <!-- Global App JS Utilities -->
    <script>
        // API Base URL
        const API_URL = '/api';

        // Toast Notification System
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `pointer-events-auto transform transition-all duration-300 translate-y-2 opacity-0 flex items-center gap-3 px-4 py-3.5 rounded-2xl border shadow-lg text-sm font-medium bg-white ${
                type === 'success' 
                    ? 'border-emerald-200 text-nordic-onyx' 
                    : type === 'error'
                    ? 'border-rose-200 text-nordic-onyx'
                    : 'border-nordic-stroke text-nordic-onyx'
            }`;

            const icon = type === 'success'
                ? 'fa-check-circle text-emerald-600'
                : type === 'error'
                ? 'fa-circle-exclamation text-rose-500'
                : 'fa-info-circle text-nordic-terracotta';
            toast.innerHTML = `
                <i class="fa-solid ${icon} text-lg flex-shrink-0"></i>
                <div class="flex-1">${message}</div>
                <button onclick="this.parentElement.remove()" class="text-nordic-ash hover:text-nordic-onyx transition-colors ml-2">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            `;

            container.appendChild(toast);
            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            });

            setTimeout(() => {
                toast.classList.add('opacity-0', '-translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Currency Formatter
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(number);
        }

        // Date Formatter
        function formatDate(dateStr) {
            if (!dateStr) return '-';
            const date = new Date(dateStr);
            return new Intl.DateTimeFormat('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            }).format(date);
        }
    </script>
    @stack('scripts')
</body>
</html>
