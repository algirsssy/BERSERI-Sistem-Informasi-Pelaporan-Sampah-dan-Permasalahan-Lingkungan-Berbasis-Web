<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1A5C38">
    <title>@yield('title', 'BERSERI') — BERSERI</title>
    <style>
        :root {
            --berseri-deep: #1A5C38;
            --berseri-deeper: #12462A;
            --berseri-leaf: #4B9D68;
            --berseri-mint: #E7F1EA;
            --berseri-offwhite: #F4F8F5;
            --berseri-ink: #183529;
        }

        html { scroll-behavior: smooth; }
        body { color: var(--berseri-ink); background: var(--berseri-offwhite); }
        .hero-orb {
            position: absolute;
            border-radius: 9999px;
            background: rgba(255, 255, 255, .055);
            pointer-events: none;
        }
        .berseri-map-marker span {
            display: block;
            width: 22px;
            height: 22px;
            border: 3px solid #fff;
            border-radius: 9999px;
            box-shadow: 0 2px 8px rgb(15 23 42 / .35);
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        berseri: {
                            50: '#F4F8F5',
                            100: '#E7F1EA',
                            200: '#CFE3D5',
                            300: '#A6CDB3',
                            400: '#77B18B',
                            500: '#4B9D68',
                            600: '#32804E',
                            700: '#246840',
                            800: '#1A5C38',
                            900: '#12462A',
                            950: '#0B2D1B',
                        },
                    },
                },
            },
        };
    </script>
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-berseri-50 text-berseri-950 antialiased">
<header class="sticky top-0 z-50 border-b border-white/10 bg-berseri-800 text-white shadow-[0_8px_24px_-18px_rgba(0,0,0,.7)]">
    <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="BERSERI, beranda">
            @if (file_exists(public_path('images/berseri-wordmark.png')))
                <img src="{{ asset('images/berseri-wordmark.png') }}" alt="" class="h-6 w-auto max-w-28 object-contain">
                <span class="text-base font-black tracking-tight">BERSERI</span>
            @else
                <span class="font-[ui-rounded,system-ui,sans-serif] text-2xl font-black tracking-[-.08em]">BERSERI</span>
            @endif
        </a>

        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 text-white transition hover:bg-white/10 md:hidden"
                aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="primary-menu" data-mobile-menu-button>
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/>
            </svg>
        </button>

        <div id="primary-menu" class="hidden w-full flex-col gap-2 pb-2 text-sm font-semibold md:flex md:w-auto md:flex-row md:items-center md:gap-1 md:pb-0" data-mobile-menu>
            <a href="{{ route('home') }}" @class(['rounded-full px-4 py-2 transition hover:bg-white/10', 'bg-white/10' => request()->routeIs('home')])>Beranda</a>
            <a href="{{ route('laporan.cek') }}" @class(['rounded-full px-4 py-2 transition hover:bg-white/10', 'bg-white/10' => request()->routeIs('laporan.cek')])>Cek Status</a>
            <a href="{{ route('lokasi.index') }}" @class(['rounded-full px-4 py-2 transition hover:bg-white/10', 'bg-white/10' => request()->routeIs('lokasi.*')])>Peta Lokasi</a>
            <a href="{{ route('home') }}#edukasi" class="rounded-full px-4 py-2 transition hover:bg-white/10">Edukasi</a>
        </div>

        <div class="hidden items-center gap-3 md:flex">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="rounded-full px-4 py-2 text-sm font-semibold transition hover:bg-white/10">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-full bg-white px-5 py-2.5 text-sm font-bold text-berseri-800 transition hover:bg-berseri-100">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full bg-white px-5 py-2.5 text-sm font-bold text-berseri-800 shadow-sm transition hover:bg-berseri-100">Masuk</a>
            @endauth
        </div>

        <div class="hidden w-full gap-2 md:hidden" data-mobile-auth>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="flex-1 rounded-full border border-white/25 px-4 py-2 text-center font-semibold">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button class="w-full rounded-full bg-white px-4 py-2 font-bold text-berseri-800">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="w-full rounded-full bg-white px-4 py-2 text-center font-bold text-berseri-800">Masuk</a>
            @endauth
        </div>
    </nav>
</header>

<main class="w-full flex-1">
    @if (session('success'))
        <div class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-berseri-200 bg-white px-5 py-4 text-berseri-800 shadow-sm" role="status">{{ session('success') }}</div>
        </div>
    @endif
    @if (request()->routeIs('home'))
        @yield('content')
    @else
        <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    @endif
</main>

<footer class="border-t border-berseri-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-7 text-sm text-berseri-700 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <div>
            <p class="font-extrabold tracking-wide text-berseri-800">BERSERI</p>
            <p class="mt-1">Laporkan Sampah, Rawat Lingkungan Bersama</p>
        </div>
        <p>Sistem Informasi Pelaporan Sampah dan Permasalahan Lingkungan Berbasis Web</p>
    </div>
</footer>

<script>
    const menuButton = document.querySelector('[data-mobile-menu-button]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    const mobileAuth = document.querySelector('[data-mobile-auth]');

    menuButton?.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isExpanded));
        menuButton.setAttribute('aria-label', isExpanded ? 'Buka menu navigasi' : 'Tutup menu navigasi');
        mobileMenu.classList.toggle('hidden', isExpanded);
        mobileMenu.classList.toggle('flex', !isExpanded);
        mobileAuth.classList.toggle('hidden', isExpanded);
        mobileAuth.classList.toggle('flex', !isExpanded);
    });

    mobileMenu?.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('flex');
            mobileAuth.classList.add('hidden');
            mobileAuth.classList.remove('flex');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Buka menu navigasi');
        });
    });
</script>
@stack('scripts')
</body>
</html>
