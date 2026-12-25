@extends('layouts.app')

@section('title', 'Profil Saya - ICL ITATS')

@section('content')
<div class="max-w-4xl space-y-6">
    <x-ui.page-header
        :context="'Role ' . ucfirst($user->role) . ' | ' . $user->email"
        :title="$user->name"
        subtitle="Kelola informasi akademik, program studi, dan ringkasan minat keahlian Anda."
    />

    <!-- Sub-tabs -->
    <div class="flex flex-wrap items-center gap-2 border-b border-[var(--border-subtle)] pb-3">
        <a href="{{ route('profile.show') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold bg-blue-700 text-white dark:bg-blue-400 dark:text-slate-950">Biodata Profil</a>
        <a href="{{ route('settings.account') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]">Akun & Kata Sandi</a>
        <a href="{{ route('settings.privacy') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]">Privasi & Izin AI</a>
    </div>

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" data-prevent-double-submit class="surface-card p-6 sm:p-8 space-y-5">
        @csrf

        <div class="space-y-1.5">
            <label for="name" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="form-input"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="program" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Program Studi</label>
                <input type="text" id="program" name="program" value="{{ old('program', $user->program) }}" placeholder="Contoh: Teknik Informatika" class="form-input"/>
            </div>

            <div class="space-y-1.5">
                <label for="semester" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Semester</label>
                <input type="number" id="semester" name="semester" min="1" max="14" value="{{ old('semester', $user->semester) }}" class="form-input"/>
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="bio" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Bio & Minat Keahlian</label>
            <textarea id="bio" name="bio" rows="3" placeholder="Tuliskan fokus proyek, minat bidang karier, atau topik tugas akhir Anda..." class="form-input min-h-[100px]">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div class="pt-3 border-t border-[var(--border-subtle)] flex justify-end">
            <button type="submit" class="btn-primary">Simpan Perubahan Profil</button>
        </div>
    </form>
</div>
@endsection
