@extends('layouts.guest')

@section('title', '403 Akses Ditolak - ICL ITATS')

@section('content')
<div class="max-w-lg mx-auto px-4 py-16 sm:py-24">
    <div class="surface-card p-8 text-center space-y-5">
        <div class="w-14 h-14 mx-auto rounded-xl bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 flex items-center justify-center">
            <x-ui.icon name="lock" class="w-7 h-7" />
        </div>
        <div class="space-y-2">
            <p class="num-tabular text-xs font-semibold text-amber-800 dark:text-amber-300">Galat 403</p>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-50">Akses Halaman Dibatasi</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki hak otorisasi untuk mengakses rute atau berkas ini.' }}
            </p>
        </div>
        <div class="flex flex-col sm:flex-row justify-center gap-3 pt-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-primary">Masuk ke Akun</a>
            @endauth
            <a href="{{ route('landing') }}" class="btn-secondary">Halaman Utama</a>
        </div>
    </div>
</div>
@endsection
