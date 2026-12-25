<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'ICL ITATS: Institutional Career Learning')</title>

    <script>
        (function() {
            const savedTheme = localStorage.getItem('color-theme');
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', savedTheme === 'dark' || (!savedTheme && systemDark));
        })();
    </script>

    <link rel="icon" type="image/png" href="{{ asset('images/mark.png') }}"/>
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-full flex flex-col bg-[var(--bg-canvas)] text-[var(--text-primary)] antialiased">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    @php
        $isDemoEnv = app()->environment(['local', 'testing', 'demo']) || config('app.debug');
    @endphp

    <header class="sticky top-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-[var(--border-subtle)]">
        <div class="max-w-[1200px] mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
                <button type="button" data-drawer-open="guest-mobile-drawer" aria-expanded="false" aria-controls="guest-mobile-drawer" aria-label="Buka menu navigasi" class="md:hidden inline-flex items-center gap-1 px-2 min-h-11 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold shrink-0">
                    <x-ui.icon name="menu" class="w-5 h-5" />
                    <span>Menu</span>
                </button>

                <a href="{{ route('landing') }}" class="flex items-center gap-2 min-w-0">
                    <img src="{{ asset('images/mark.png') }}" alt="Logo ICL ITATS" width="32" height="32" class="w-8 h-8 sm:w-9 sm:h-9 object-contain shrink-0"/>
                    <div class="leading-tight min-w-0">
                        <span class="font-display font-bold text-slate-900 dark:text-white text-sm sm:text-base tracking-tight block truncate">ICL ITATS</span>
                        <span class="text-xs text-slate-600 dark:text-slate-400 hidden sm:block">Career Intelligence Platform</span>
                    </div>
                </a>
            </div>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-700 dark:text-slate-300" aria-label="Navigasi publik">
                <a href="{{ route('landing') }}" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors {{ request()->routeIs('landing') ? 'text-blue-700 dark:text-blue-400 font-semibold' : '' }}">Beranda</a>
                <a href="{{ route('flow') }}" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors {{ request()->routeIs('flow') ? 'text-blue-700 dark:text-blue-400 font-semibold' : '' }}">Alur Platform</a>
                <a href="{{ route('about') }}" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors {{ request()->routeIs('about') ? 'text-blue-700 dark:text-blue-400 font-semibold' : '' }}">Tentang</a>
                <a href="{{ route('help') }}" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors {{ request()->routeIs('help') ? 'text-blue-700 dark:text-blue-400 font-semibold' : '' }}">Panduan</a>
                <a href="{{ route('support') }}" class="hover:text-blue-700 dark:hover:text-blue-400 transition-colors {{ request()->routeIs('support') ? 'text-blue-700 dark:text-blue-400 font-semibold' : '' }}">Dukungan</a>
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <button type="button" data-theme-toggle aria-label="Ganti mode terang atau gelap" aria-pressed="false" class="inline-flex items-center justify-center w-11 h-11 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0">
                    <x-ui.icon name="moon" class="w-5 h-5 dark:hidden" />
                    <x-ui.icon name="sun" class="w-5 h-5 hidden dark:block text-amber-300" />
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary px-3 sm:px-4 text-xs sm:text-sm whitespace-nowrap">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary hidden sm:inline-flex">Masuk</a>
                    @if($isDemoEnv)
                        <a href="{{ route('login.quick', 'student') }}" class="btn-primary px-3 sm:px-4 text-xs sm:text-sm whitespace-nowrap">Demo</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary sm:hidden px-3 text-xs whitespace-nowrap">Masuk</a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- Guest Mobile Drawer -->
    <div id="guest-mobile-drawer" data-drawer class="hidden fixed inset-0 z-50 bg-slate-950/65" role="dialog" aria-modal="true" aria-label="Menu navigasi publik">
        <div class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-[var(--bg-surface)] border-r border-[var(--border-subtle)] p-4 flex flex-col justify-between overflow-y-auto">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[var(--border-subtle)]">
                    <span class="font-display font-bold text-slate-900 dark:text-white">Menu ICL ITATS</span>
                    <button type="button" data-drawer-close aria-label="Tutup menu" class="inline-flex items-center justify-center w-11 h-11 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <x-ui.icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                <nav class="space-y-1 text-sm font-medium" aria-label="Tautan publik seluler">
                    <a href="{{ route('landing') }}" class="flex items-center min-h-11 px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Beranda</a>
                    <a href="{{ route('flow') }}" class="flex items-center min-h-11 px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Alur Platform</a>
                    <a href="{{ route('about') }}" class="flex items-center min-h-11 px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Tentang ICL ITATS</a>
                    <a href="{{ route('help') }}" class="flex items-center min-h-11 px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Panduan & FAQ</a>
                    <a href="{{ route('support') }}" class="flex items-center min-h-11 px-3 rounded-lg text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">Kontak Dukungan</a>
                </nav>
            </div>

            <div class="pt-4 border-t border-[var(--border-subtle)] space-y-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary w-full">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary w-full">Masuk Akun</a>
                    @if($isDemoEnv)
                        <a href="{{ route('login.quick', 'student') }}" class="btn-primary w-full">Coba Demo Mahasiswa</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-[var(--bg-surface)] border-t border-[var(--border-subtle)] py-8 mt-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-slate-600 dark:text-slate-400">
            <div class="space-y-1">
                <p class="font-display font-bold text-slate-900 dark:text-slate-100 text-sm">ICL ITATS</p>
                <p>Platform Career Intelligence Universitas untuk GEMASTIK XIX 2026 (Institut Teknologi Adhi Tama Surabaya).</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 font-medium">
                <a href="{{ route('flow') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Alur Platform</a>
                <a href="{{ route('about') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Tentang</a>
                <a href="{{ route('help') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Panduan</a>
                <a href="{{ route('support') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Dukungan</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
