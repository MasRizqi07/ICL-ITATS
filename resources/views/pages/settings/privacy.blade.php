@extends('layouts.app')

@section('title', 'Privasi & Izin Data AI - ICL ITATS')

@section('content')
<div class="max-w-4xl space-y-6">
    <x-ui.page-header
        context="Kontrol Data Pribadi"
        title="Privasi Data & Persetujuan AI"
        subtitle="Atur visibilitas portofolio Anda bagi dosen reviewer, persetujuan konteks anonim AI, dan tautan portofolio publik."
    />

    <div class="flex flex-wrap items-center gap-2 border-b border-[var(--border-subtle)] pb-3">
        <a href="{{ route('profile.show') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]">Biodata Profil</a>
        <a href="{{ route('settings.account') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]">Akun & Kata Sandi</a>
        <a href="{{ route('settings.privacy') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold bg-blue-700 text-white dark:bg-blue-400 dark:text-slate-950">Privasi & Izin AI</a>
    </div>

    <form action="{{ route('settings.privacy.update') }}" method="POST" data-prevent-double-submit class="surface-card p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <label for="reviewer_visibility" class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] flex items-start justify-between gap-4">
            <div class="space-y-1">
                <strong class="text-sm font-bold text-slate-900 dark:text-slate-50 block">Visibilitas Portofolio ke Dosen Reviewer</strong>
                <span class="text-xs text-slate-600 dark:text-slate-400 block leading-relaxed">Izinkan dosen reviewer meninjau bukti kemampuan dan riwayat progres kompetensi Anda.</span>
            </div>
            <input id="reviewer_visibility" type="checkbox" name="reviewer_visibility" value="1" {{ $user->reviewer_visibility ? 'checked' : '' }} class="mt-1 w-5 h-5 rounded border-slate-400 text-blue-700 shrink-0"/>
        </label>

        <label for="ai_consent" class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] flex items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <strong class="text-sm font-bold text-slate-900 dark:text-slate-50">Transmisi Konteks Anonim ke Layanan AI</strong>
                    <x-ui.status-badge status="ai" label="Opsional" />
                </div>
                <span class="text-xs text-slate-600 dark:text-slate-400 block leading-relaxed">Jika diaktifkan, sistem hanya mengirim nama karier, kompetensi, dan selisih skor tanpa nama/email pribadi. Jika dimatikan, sistem memakai fallback deterministik lokal.</span>
            </div>
            <input id="ai_consent" type="checkbox" name="ai_consent" value="1" {{ $user->ai_consent ? 'checked' : '' }} class="mt-1 w-5 h-5 rounded border-slate-400 text-blue-700 shrink-0"/>
        </label>

        <label for="public_portfolio_enabled" class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] flex items-start justify-between gap-4">
            <div class="space-y-1">
                <strong class="text-sm font-bold text-slate-900 dark:text-slate-50 block">Aktifkan Tautan Portofolio Publik (Hanya Bukti Terverifikasi)</strong>
                <span class="text-xs text-slate-600 dark:text-slate-400 block leading-relaxed">Bagikan ringkasan kompetensi dan bukti terverifikasi Anda melalui tautan baca-saja.</span>
            </div>
            <input id="public_portfolio_enabled" type="checkbox" name="public_portfolio_enabled" value="1" {{ $user->public_portfolio_enabled ? 'checked' : '' }} class="mt-1 w-5 h-5 rounded border-slate-400 text-blue-700 shrink-0"/>
        </label>

        @if($user->public_portfolio_enabled && $user->public_portfolio_slug)
            <div class="p-4 rounded-xl bg-teal-50 dark:bg-teal-950/40 border border-teal-200 dark:border-teal-800 space-y-2">
                <label for="public-portfolio-url" class="block text-xs font-semibold text-teal-900 dark:text-teal-200">Tautan Portofolio Publik Aktif</label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input id="public-portfolio-url" type="text" readonly value="{{ route('portfolio.public', $user->public_portfolio_slug) }}" class="form-input num-tabular text-xs"/>
                    <button type="button" data-copy-target="public-portfolio-url" class="btn-secondary text-xs shrink-0">Salin Tautan</button>
                    <a href="{{ route('portfolio.public', $user->public_portfolio_slug) }}" target="_blank" rel="noopener noreferrer" class="btn-secondary text-xs shrink-0">Buka</a>
                </div>
            </div>
        @endif

        <div class="pt-3 border-t border-[var(--border-subtle)] flex justify-end">
            <button type="submit" class="btn-primary">Simpan Preferensi Privasi</button>
        </div>
    </form>
</div>
@endsection
