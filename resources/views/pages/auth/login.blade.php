@extends('layouts.guest')

@section('title', 'Masuk Akun - ICL ITATS')

@section('content')
@php
    $isDemoEnv = app()->environment(['local', 'testing', 'demo']) || config('app.debug');
@endphp

<div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <!-- Context Panel -->
        <div class="lg:col-span-6 space-y-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo ICL ITATS" width="160" height="44" class="h-11 w-auto object-contain"/>
            </div>

            <div class="space-y-3">
                <h1 class="heading-hero font-extrabold text-slate-900 dark:text-slate-50">
                    Masuk ke ruang kerja karier Anda.
                </h1>
                <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-lg">
                    Gunakan akun institusi ITATS untuk mengakses peta kompetensi, asesmen mandiri, verifikasi bukti dosen, dan riwayat reassessment.
                </p>
            </div>

            <div class="surface-card p-5 space-y-2.5 text-sm text-slate-700 dark:text-slate-300">
                <p class="font-semibold text-slate-900 dark:text-slate-100">Prinsip Akses & Privasi Akun</p>
                <p>Hak akses Mahasiswa, Reviewer, dan Administrator dipisahkan di sisi server. Berkas bukti pribadi hanya dapat diunduh pemilik dan asesor berwenang.</p>
            </div>
        </div>

        <!-- Login Form Card -->
        <div class="lg:col-span-6">
            <div class="surface-card p-6 sm:p-8 max-w-md lg:ml-auto w-full space-y-6">
                <div class="space-y-1 pb-4 border-b border-[var(--border-subtle)]">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-slate-50">Autentikasi Pengguna</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Masukkan email terdaftar dan kata sandi Anda.</p>
                </div>

                @if($errors->any())
                    <div role="alert" class="p-3.5 rounded-lg bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm flex items-start gap-2.5">
                        <x-ui.icon name="alert-circle" class="w-5 h-5 shrink-0 mt-0.5" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" data-prevent-double-submit class="space-y-4">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Email Institusi</label>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', $isDemoEnv ? 'student@itats.ac.id' : '') }}" placeholder="nama@itats.ac.id" class="form-input"/>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <label for="password" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Kata Sandi</label>
                            <a href="{{ route('help') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Bantuan masuk</a>
                        </div>
                        <div class="relative">
                            <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi" class="form-input pr-12"/>
                            <button type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute inset-y-0 right-0 px-3 inline-flex items-center justify-center text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">
                                <x-ui.icon name="eye" class="w-5 h-5" />
                            </button>
                        </div>
                    </div>

                    <label for="remember" class="inline-flex items-center gap-2.5 text-sm text-slate-700 dark:text-slate-300 min-h-11">
                        <input id="remember" name="remember" type="checkbox" class="w-4 h-4 rounded border-slate-400 text-blue-700"/>
                        <span>Tetap masuk di perangkat ini</span>
                    </label>

                    <button type="submit" class="btn-primary w-full">
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                @if($isDemoEnv)
                    <div class="pt-5 border-t border-[var(--border-subtle)] space-y-3">
                        <p class="text-xs font-semibold text-slate-600 dark:text-slate-400">Masuk Cepat Akun Demo (Kata sandi: <code class="num-tabular">password</code>)</p>
                        <div class="grid grid-cols-3 gap-2">
                            <a href="{{ route('login.quick', 'student') }}" class="btn-secondary text-xs px-2">Mahasiswa</a>
                            <a href="{{ route('login.quick', 'reviewer') }}" class="btn-secondary text-xs px-2">Reviewer</a>
                            <a href="{{ route('login.quick', 'admin') }}" class="btn-secondary text-xs px-2">Admin</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
