@extends('layouts.guest')

@section('title', '404 Halaman Tidak Ditemukan - ICL ITATS')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center p-6">
    <div class="w-full max-w-lg text-center space-y-6 bg-white dark:bg-slate-900 p-8 sm:p-10 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-xl animate-fade-in-up">
        
        <div class="w-20 h-20 mx-auto rounded-3xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-md">
            <span class="material-symbols-outlined text-4xl">travel_explore</span>
        </div>

        <div class="space-y-2">
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300">
                Galat 404 • Not Found
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Halaman Tidak Ditemukan
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto leading-relaxed">
                Tautan yang Anda tuju mungkin sudah dipindahkan, diubah, atau tidak tersedia di dalam sistem ICL ITATS.
            </p>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition hover-lift flex items-center justify-center space-x-2">
                    <span class="material-symbols-outlined text-base">dashboard</span>
                    <span>Buka Dashboard</span>
                </a>
            @else
                <a href="{{ route('landing') }}" class="w-full sm:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition hover-lift flex items-center justify-center space-x-2">
                    <span class="material-symbols-outlined text-base">home</span>
                    <span>Kembali ke Beranda</span>
                </a>
            @endauth
            <a href="{{ route('help') }}" class="w-full sm:w-auto px-6 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition flex items-center justify-center space-x-2">
                <span class="material-symbols-outlined text-base">help</span>
                <span>Pusat Bantuan</span>
            </a>
        </div>
    </div>
</div>
@endsection

