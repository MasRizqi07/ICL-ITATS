@extends('layouts.guest')

@section('title', '404 Halaman Tidak Ditemukan - ICL ITATS')

@section('content')
<div class="max-w-lg mx-auto px-4 py-16 sm:py-24">
    <div class="surface-card p-8 text-center space-y-5">
        <div class="w-14 h-14 mx-auto rounded-xl bg-blue-100 dark:bg-blue-950/60 text-blue-800 dark:text-blue-300 flex items-center justify-center">
            <x-ui.icon name="search" class="w-7 h-7" />
        </div>
        <div class="space-y-2">
            <p class="num-tabular text-xs font-semibold text-blue-700 dark:text-blue-400">Galat 404</p>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-50">Halaman Tidak Ditemukan</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                Tautan yang Anda tuju tidak tersedia, sudah diarsipkan, atau bukan bagian dari profil yang dipublikasikan.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row justify-center gap-3 pt-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Buka Dashboard</a>
            @else
                <a href="{{ route('landing') }}" class="btn-primary">Kembali ke Beranda</a>
            @endauth
            <a href="{{ route('help') }}" class="btn-secondary">Panduan</a>
        </div>
    </div>
</div>
@endsection
