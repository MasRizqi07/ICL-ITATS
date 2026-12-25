@extends('layouts.app')

@section('title', 'Pengaturan Akun & Kata Sandi - ICL ITATS')

@section('content')
<div class="max-w-4xl space-y-6">
    <x-ui.page-header
        context="Keamanan Akun"
        title="Pengaturan Akun & Kata Sandi"
        subtitle="Perbarui kata sandi akun Anda dan pantau status sesi aktif."
    />

    <div class="flex flex-wrap items-center gap-2 border-b border-[var(--border-subtle)] pb-3">
        <a href="{{ route('profile.show') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]">Biodata Profil</a>
        <a href="{{ route('settings.account') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold bg-blue-700 text-white dark:bg-blue-400 dark:text-slate-950">Akun & Kata Sandi</a>
        <a href="{{ route('settings.privacy') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]">Privasi & Izin AI</a>
    </div>

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="surface-card p-6 sm:p-8 space-y-6">
        <div class="space-y-1.5">
            <label for="account-email" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Alamat Email Terdaftar</label>
            <input id="account-email" type="email" value="{{ $user->email }}" disabled class="form-input"/>
        </div>

        <form action="{{ route('settings.password.update') }}" method="POST" data-prevent-double-submit class="pt-5 border-t border-[var(--border-subtle)] space-y-4">
            @csrf
            @method('PUT')

            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Ubah Kata Sandi</h2>

            <div class="space-y-1.5">
                <label for="current_password" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Kata Sandi Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password" class="form-input"/>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="password" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Kata Sandi Baru (minimal 8 karakter)</label>
                    <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password" class="form-input"/>
                </div>
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password" class="form-input"/>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
            </div>
        </form>
    </section>
</div>
@endsection
