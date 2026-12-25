@extends('layouts.guest')

@section('title', '500 Kendala Server - ICL ITATS')

@section('content')
<div class="max-w-lg mx-auto px-4 py-16 sm:py-24">
    <div class="surface-card p-8 text-center space-y-5">
        <div class="w-14 h-14 mx-auto rounded-xl bg-red-100 dark:bg-red-950/60 text-red-800 dark:text-red-300 flex items-center justify-center">
            <x-ui.icon name="alert-circle" class="w-7 h-7" />
        </div>
        <div class="space-y-2">
            <p class="num-tabular text-xs font-semibold text-red-700 dark:text-red-300">Galat 500</p>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-50">Terjadi Kendala Teknis</h1>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                Server mengalami kendala saat memproses permintaan Anda. Muat ulang halaman atau laporkan melalui Kontak Dukungan.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row justify-center gap-3 pt-2">
            <a href="{{ url()->current() }}" class="btn-primary">Muat Ulang Halaman</a>
            <a href="{{ route('landing') }}" class="btn-secondary">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
