<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'ICL ITATS Career Intelligence')</title>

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
        $authUser = auth()->user();
        $isDemoEnv = app()->environment(['local', 'testing', 'demo']) || config('app.debug');
        $navLinkBase = 'flex items-center gap-3 px-3 py-2.5 min-h-11 rounded-lg text-sm font-medium transition-colors';
        $navActive = 'bg-blue-700 text-white dark:bg-blue-400 dark:text-slate-950 font-semibold';
        $navInactive = 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/80';
    @endphp

    <!-- Sticky Header (single backdrop-blur element per R-10) -->
    <header class="sticky top-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-[var(--border-subtle)] no-print">
        <div class="max-w-[1440px] mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <button type="button" data-drawer-open="mobile-drawer" aria-expanded="false" aria-controls="mobile-drawer" aria-label="Buka menu navigasi" class="md:hidden inline-flex items-center gap-1.5 px-2.5 min-h-11 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold">
                    <x-ui.icon name="menu" class="w-5 h-5" />
                    <span>Menu</span>
                </button>

                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                    <img src="{{ asset('images/mark.png') }}" alt="Logo ICL ITATS" width="36" height="36" class="w-9 h-9 object-contain"/>
                    <div class="hidden sm:block leading-tight">
                        <span class="font-display font-bold text-slate-900 dark:text-white text-sm sm:text-base tracking-tight block">ICL ITATS</span>
                        <span class="text-xs text-slate-600 dark:text-slate-400 block">Career Intelligence</span>
                    </div>
                </a>

                @if($authUser->isStudent() && $currentCareer)
                    <a href="{{ route('careers.index') }}" class="hidden xl:inline-flex items-center gap-2 ml-3 px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 border border-[var(--border-subtle)] text-xs text-slate-700 dark:text-slate-200 hover:border-blue-600 dark:hover:border-blue-400 transition-colors" title="Ganti target karier aktif">
                        <x-ui.icon name="briefcase" class="w-4 h-4 text-blue-700 dark:text-blue-400" />
                        <span class="text-slate-500 dark:text-slate-400">Target:</span>
                        <strong class="font-semibold truncate max-w-[180px]">{{ $currentCareer->name }}</strong>
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if($isDemoEnv)
                    <div class="hidden lg:flex items-center bg-slate-100 dark:bg-slate-800 p-1 rounded-lg text-xs border border-[var(--border-subtle)]">
                        <span class="px-2 text-slate-600 dark:text-slate-400 font-medium">Demo:</span>
                        <a href="{{ route('login.quick', 'student') }}" class="px-2.5 py-1.5 rounded-md font-semibold transition-colors {{ $authUser->isStudent() ? 'bg-white dark:bg-slate-700 text-blue-700 dark:text-blue-300 shadow-2xs' : 'text-slate-700 dark:text-slate-300 hover:text-slate-950 dark:hover:text-white' }}">Mahasiswa</a>
                        <a href="{{ route('login.quick', 'reviewer') }}" class="px-2.5 py-1.5 rounded-md font-semibold transition-colors {{ $authUser->isReviewer() ? 'bg-white dark:bg-slate-700 text-teal-700 dark:text-teal-300 shadow-2xs' : 'text-slate-700 dark:text-slate-300 hover:text-slate-950 dark:hover:text-white' }}">Reviewer</a>
                        <a href="{{ route('login.quick', 'admin') }}" class="px-2.5 py-1.5 rounded-md font-semibold transition-colors {{ $authUser->isAdmin() ? 'bg-white dark:bg-slate-700 text-violet-700 dark:text-violet-300 shadow-2xs' : 'text-slate-700 dark:text-slate-300 hover:text-slate-950 dark:hover:text-white' }}">Admin</a>
                    </div>
                @endif

                <button type="button" data-theme-toggle aria-label="Ganti mode terang atau gelap" aria-pressed="false" class="inline-flex items-center justify-center w-11 h-11 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <x-ui.icon name="moon" class="w-5 h-5 dark:hidden" />
                    <x-ui.icon name="sun" class="w-5 h-5 hidden dark:block text-amber-300" />
                </button>

                <a href="{{ route('notifications.index') }}" aria-label="Pusat notifikasi ({{ $unreadNotificationCount }} belum dibaca)" class="relative inline-flex items-center justify-center w-11 h-11 rounded-lg text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <x-ui.icon name="bell" class="w-5 h-5" />
                    @if($unreadNotificationCount > 0)
                        <span class="num-tabular absolute top-1.5 right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-blue-700 dark:bg-blue-400 text-white dark:text-slate-950 text-[10px] font-bold flex items-center justify-center">
                            {{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <div class="flex items-center gap-2 pl-2 border-l border-[var(--border-subtle)]">
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 rounded-lg p-1 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <span class="w-9 h-9 rounded-lg bg-blue-700 dark:bg-blue-400 text-white dark:text-slate-950 font-display font-bold flex items-center justify-center text-sm shrink-0">
                            {{ strtoupper(substr($authUser->name, 0, 1)) }}
                        </span>
                        <div class="hidden sm:block leading-tight text-xs min-w-0">
                            <span class="font-semibold text-slate-900 dark:text-slate-100 truncate block max-w-[130px]">{{ $authUser->name }}</span>
                            <span class="text-slate-600 dark:text-slate-400 capitalize block">{{ $authUser->role }}</span>
                        </div>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" aria-label="Keluar dari akun" title="Keluar" class="inline-flex items-center justify-center w-11 h-11 rounded-lg text-slate-600 dark:text-slate-400 hover:text-red-700 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-950/50 transition-colors">
                            <x-ui.icon name="logout" class="w-5 h-5" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Role-Aware Mobile Drawer -->
    <div id="mobile-drawer" data-drawer class="hidden fixed inset-0 z-50 bg-slate-950/65 no-print" role="dialog" aria-modal="true" aria-label="Navigasi seluler">
        <div class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-[var(--bg-surface)] border-r border-[var(--border-subtle)] p-4 flex flex-col justify-between overflow-y-auto">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[var(--border-subtle)]">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/mark.png') }}" alt="Logo ICL ITATS" width="32" height="32" class="w-8 h-8 object-contain"/>
                        <span class="font-display font-bold text-sm text-slate-900 dark:text-white">ICL ITATS</span>
                    </div>
                    <button type="button" data-drawer-close aria-label="Tutup menu navigasi" class="inline-flex items-center justify-center w-11 h-11 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <x-ui.icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                @if($isDemoEnv)
                    <div class="p-3 rounded-lg bg-[var(--bg-elevated)] space-y-2">
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-400 block">Ganti Role Demo</span>
                        <div class="grid grid-cols-3 gap-1.5 text-center text-xs font-semibold">
                            <a href="{{ route('login.quick', 'student') }}" class="py-2 rounded-md bg-blue-100 text-blue-900 dark:bg-blue-950 dark:text-blue-200">Mahasiswa</a>
                            <a href="{{ route('login.quick', 'reviewer') }}" class="py-2 rounded-md bg-teal-100 text-teal-900 dark:bg-teal-950 dark:text-teal-200">Reviewer</a>
                            <a href="{{ route('login.quick', 'admin') }}" class="py-2 rounded-md bg-violet-100 text-violet-900 dark:bg-violet-950 dark:text-violet-200">Admin</a>
                        </div>
                    </div>
                @endif

                <nav class="space-y-1" aria-label="Menu utama seluler">
                    <a href="{{ route('dashboard') }}" class="{{ $navLinkBase }} {{ request()->routeIs('dashboard') ? $navActive : $navInactive }}">
                        <x-ui.icon name="dashboard" /><span>Dashboard</span>
                    </a>

                    @if($authUser->isStudent())
                        <a href="{{ route('careers.index') }}" class="{{ $navLinkBase }} {{ request()->routeIs('careers.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="briefcase" /><span>Target Karier</span>
                        </a>
                        <a href="{{ route('competency.map') }}" class="{{ $navLinkBase }} {{ request()->routeIs('competency.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="map" /><span>Peta Kompetensi</span>
                        </a>
                        <a href="{{ route('assessment.show') }}" class="{{ $navLinkBase }} {{ request()->routeIs('assessment.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="clipboard-check" /><span>Asesmen Mandiri</span>
                        </a>
                        <a href="{{ route('evidence.index') }}" class="{{ $navLinkBase }} {{ request()->routeIs('evidence.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="folder" /><span>Bukti Kemampuan</span>
                        </a>
                        <a href="{{ route('skill-gaps') }}" class="{{ $navLinkBase }} {{ request()->routeIs('skill-gaps') ? $navActive : $navInactive }}">
                            <x-ui.icon name="chart-bar" /><span>Analisis Skill Gap</span>
                        </a>
                        <a href="{{ route('development-plans.index') }}" class="{{ $navLinkBase }} {{ request()->routeIs('development-plans.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="list-checks" /><span>Rencana Pengembangan</span>
                        </a>
                        <a href="{{ route('reassessments.index') }}" class="{{ $navLinkBase }} {{ request()->routeIs('reassessments.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="history" /><span>Penilaian Ulang</span>
                        </a>
                    @elseif($authUser->isReviewer())
                        <a href="{{ route('reviewer.index') }}" class="{{ $navLinkBase }} {{ request()->routeIs('reviewer.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="shield-check" /><span>Verifikasi Bukti</span>
                        </a>
                        <a href="{{ route('careers.index') }}" class="{{ $navLinkBase }} {{ request()->routeIs('careers.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="briefcase" /><span>Katalog Karier</span>
                        </a>
                        <a href="{{ route('competency.map') }}" class="{{ $navLinkBase }} {{ request()->routeIs('competency.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="map" /><span>Peta Kompetensi</span>
                        </a>
                    @elseif($authUser->isAdmin())
                        <a href="{{ route('admin.careers') }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.careers*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="briefcase" /><span>Data Karier</span>
                        </a>
                        <a href="{{ route('admin.competencies') }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.competencies*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="book" /><span>Kurikulum Kompetensi</span>
                        </a>
                        <a href="{{ route('admin.analytics') }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.analytics*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="chart-bar" /><span>Analitik Institusi</span>
                        </a>
                        <a href="{{ route('admin.support-tickets') }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.support-tickets*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="ticket" /><span>Tiket Bantuan</span>
                        </a>
                    @endif

                    <div class="pt-3 mt-3 border-t border-[var(--border-subtle)] space-y-1">
                        <a href="{{ route('profile.show') }}" class="{{ $navLinkBase }} {{ request()->routeIs('profile.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="user" /><span>Profil Saya</span>
                        </a>
                        <a href="{{ route('settings.account') }}" class="{{ $navLinkBase }} {{ request()->routeIs('settings.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="settings" /><span>Pengaturan</span>
                        </a>
                    </div>
                </nav>
            </div>

            <div class="pt-4 border-t border-[var(--border-subtle)] text-xs text-slate-600 dark:text-slate-400">
                ICL ITATS 2026
            </div>
        </div>
    </div>

    <!-- Workspace Grid -->
    <div class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 py-6 flex flex-col md:flex-row gap-6">
        <!-- Role-Aware Collapsible Desktop Sidebar -->
        <aside id="app-sidebar" class="hidden md:block w-64 shrink-0 transition-[width] duration-200 no-print">
            <div class="surface-card p-3 space-y-4 sticky top-22">
                <div class="flex items-center justify-between px-2">
                    <span data-sidebar-label class="text-xs font-semibold text-slate-600 dark:text-slate-400">
                        @if($authUser->isStudent()) Ruang Mahasiswa
                        @elseif($authUser->isReviewer()) Portal Reviewer
                        @else Portal Admin
                        @endif
                    </span>
                    <button type="button" data-sidebar-toggle aria-expanded="true" aria-label="Ciutkan atau lebarkan bilah samping" class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <x-ui.icon name="chevron-left" class="w-4 h-4" />
                    </button>
                </div>

                <nav class="space-y-1" aria-label="Menu utama">
                    <a href="{{ route('dashboard') }}" title="Dashboard" aria-current="{{ request()->routeIs('dashboard') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('dashboard') ? $navActive : $navInactive }}">
                        <x-ui.icon name="dashboard" /><span data-sidebar-label class="truncate">Dashboard</span>
                    </a>

                    @if($authUser->isStudent())
                        <a href="{{ route('careers.index') }}" title="Target Karier" aria-current="{{ request()->routeIs('careers.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('careers.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="briefcase" /><span data-sidebar-label class="truncate">Target Karier</span>
                        </a>
                        <a href="{{ route('competency.map') }}" title="Peta Kompetensi" aria-current="{{ request()->routeIs('competency.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('competency.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="map" /><span data-sidebar-label class="truncate">Peta Kompetensi</span>
                        </a>
                        <a href="{{ route('assessment.show') }}" title="Asesmen Mandiri" aria-current="{{ request()->routeIs('assessment.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('assessment.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="clipboard-check" /><span data-sidebar-label class="truncate">Asesmen Mandiri</span>
                        </a>
                        <a href="{{ route('evidence.index') }}" title="Bukti Kemampuan" aria-current="{{ request()->routeIs('evidence.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('evidence.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="folder" /><span data-sidebar-label class="truncate">Bukti Kemampuan</span>
                        </a>
                        <a href="{{ route('skill-gaps') }}" title="Analisis Skill Gap" aria-current="{{ request()->routeIs('skill-gaps') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('skill-gaps') ? $navActive : $navInactive }}">
                            <x-ui.icon name="chart-bar" /><span data-sidebar-label class="truncate">Analisis Skill Gap</span>
                        </a>
                        <a href="{{ route('development-plans.index') }}" title="Rencana Pengembangan" aria-current="{{ request()->routeIs('development-plans.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('development-plans.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="list-checks" /><span data-sidebar-label class="truncate">Rencana Pengembangan</span>
                        </a>
                        <a href="{{ route('reassessments.index') }}" title="Penilaian Ulang" aria-current="{{ request()->routeIs('reassessments.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('reassessments.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="history" /><span data-sidebar-label class="truncate">Penilaian Ulang</span>
                        </a>
                    @elseif($authUser->isReviewer())
                        <a href="{{ route('reviewer.index') }}" title="Verifikasi Bukti" aria-current="{{ request()->routeIs('reviewer.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('reviewer.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="shield-check" /><span data-sidebar-label class="truncate">Verifikasi Bukti</span>
                        </a>
                        <a href="{{ route('careers.index') }}" title="Katalog Karier" aria-current="{{ request()->routeIs('careers.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('careers.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="briefcase" /><span data-sidebar-label class="truncate">Katalog Karier</span>
                        </a>
                        <a href="{{ route('competency.map') }}" title="Peta Kompetensi" aria-current="{{ request()->routeIs('competency.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('competency.*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="map" /><span data-sidebar-label class="truncate">Peta Kompetensi</span>
                        </a>
                    @elseif($authUser->isAdmin())
                        <a href="{{ route('admin.careers') }}" title="Data Karier" aria-current="{{ request()->routeIs('admin.careers*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.careers*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="briefcase" /><span data-sidebar-label class="truncate">Data Karier</span>
                        </a>
                        <a href="{{ route('admin.competencies') }}" title="Kurikulum Kompetensi" aria-current="{{ request()->routeIs('admin.competencies*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.competencies*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="book" /><span data-sidebar-label class="truncate">Kurikulum Kompetensi</span>
                        </a>
                        <a href="{{ route('admin.analytics') }}" title="Analitik Institusi" aria-current="{{ request()->routeIs('admin.analytics*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.analytics*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="chart-bar" /><span data-sidebar-label class="truncate">Analitik Institusi</span>
                        </a>
                        <a href="{{ route('admin.support-tickets') }}" title="Tiket Bantuan" aria-current="{{ request()->routeIs('admin.support-tickets*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('admin.support-tickets*') ? $navActive : $navInactive }}">
                            <x-ui.icon name="ticket" /><span data-sidebar-label class="truncate">Tiket Bantuan</span>
                        </a>
                    @endif
                </nav>

                <div class="pt-3 border-t border-[var(--border-subtle)] space-y-1">
                    <span data-sidebar-label class="px-3 pb-1 block text-xs font-semibold text-slate-500 dark:text-slate-400">Akun & Panduan</span>
                    <a href="{{ route('profile.show') }}" title="Profil Saya" aria-current="{{ request()->routeIs('profile.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('profile.*') ? $navActive : $navInactive }}">
                        <x-ui.icon name="user" /><span data-sidebar-label class="truncate">Profil Saya</span>
                    </a>
                    <a href="{{ route('settings.account') }}" title="Pengaturan" aria-current="{{ request()->routeIs('settings.*') ? 'page' : 'false' }}" class="{{ $navLinkBase }} {{ request()->routeIs('settings.*') ? $navActive : $navInactive }}">
                        <x-ui.icon name="settings" /><span data-sidebar-label class="truncate">Pengaturan</span>
                    </a>
                    <a href="{{ route('flow') }}" title="Alur Platform" class="{{ $navLinkBase }} {{ $navInactive }}">
                        <x-ui.icon name="git-branch" /><span data-sidebar-label class="truncate">Alur Platform</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main id="main-content" class="flex-1 min-w-0 space-y-6">
            @if(session('success'))
                <div role="status" class="flash-alert p-4 rounded-xl bg-teal-50 dark:bg-teal-950/50 border border-teal-200 dark:border-teal-800 text-teal-900 dark:text-teal-200 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 text-sm font-medium">
                        <x-ui.icon name="check-circle" class="w-5 h-5 text-teal-700 dark:text-teal-300" />
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" data-dismiss="alert" aria-label="Tutup pesan sukses" class="inline-flex items-center justify-center w-9 h-9 rounded-lg hover:bg-teal-100 dark:hover:bg-teal-900/60">
                        <x-ui.icon name="x" class="w-4 h-4" />
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div role="alert" class="flash-alert p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 text-sm font-medium">
                        <x-ui.icon name="alert-circle" class="w-5 h-5 text-red-700 dark:text-red-300" />
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" data-dismiss="alert" aria-label="Tutup pesan galat" class="inline-flex items-center justify-center w-9 h-9 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/60">
                        <x-ui.icon name="x" class="w-4 h-4" />
                    </button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
