@extends('layouts.app')

@section('title', 'Dashboard Administrator - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        context="Tata Kelola Kurikulum & Institusi"
        title="Dashboard Administrator"
        subtitle="Kelola profil karier industri, kamus kompetensi, bobot penilaian, analitik kesiapan cohort, dan tiket bantuan."
    >
        <x-slot:actions>
            <a href="{{ route('admin.analytics') }}" class="btn-secondary">Analitik Institusi</a>
            <a href="{{ route('admin.careers') }}" class="btn-primary">Kelola Data Karier</a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.careers') }}" class="surface-card p-5 hover:border-blue-600 dark:hover:border-blue-400 transition-colors">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Total Profil Karier</span>
            <p class="num-tabular text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $careersCount }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">{{ $publishedCareersCount }} terpublikasi</span>
        </a>
        <div class="surface-card p-5">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Mahasiswa Terdaftar</span>
            <p class="num-tabular text-2xl font-bold text-blue-700 dark:text-blue-400 mt-1">{{ $studentsCount }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Akun aktif mahasiswa</span>
        </div>
        <a href="{{ route('admin.competencies') }}" class="surface-card p-5 hover:border-blue-600 dark:hover:border-blue-400 transition-colors">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Kamus Kompetensi</span>
            <p class="num-tabular text-2xl font-bold text-teal-700 dark:text-teal-300 mt-1">{{ $competenciesCount }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">{{ $evidenceCount }} total bukti mahasiswa</span>
        </a>
        <a href="{{ route('admin.support-tickets') }}" class="surface-card p-5 hover:border-blue-600 dark:hover:border-blue-400 transition-colors">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Tiket Bantuan Terbuka</span>
            <p class="num-tabular text-2xl font-bold {{ $openTicketsCount > 0 ? 'text-amber-800 dark:text-amber-300' : 'text-slate-900 dark:text-white' }} mt-1">{{ $openTicketsCount }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Perlu tindak lanjut</span>
        </a>
    </div>

    <section class="surface-card p-5 sm:p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[var(--border-subtle)]">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Daftar Profil Karier</h2>
            <a href="{{ route('admin.careers') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">Buka Manajemen Lengkap</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse min-w-[680px]">
                <thead>
                    <tr class="border-b border-[var(--border-subtle)] text-xs font-semibold text-slate-600 dark:text-slate-400">
                        <th class="py-3 pr-4">Profil Karier</th>
                        <th class="py-3 px-3">Kompetensi</th>
                        <th class="py-3 px-3">Versi</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 pl-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-subtle)]">
                    @foreach($careers as $career)
                        <tr>
                            <td class="py-3.5 pr-4">
                                <span class="font-semibold text-slate-900 dark:text-slate-100 block">{{ $career->name }}</span>
                                <span class="num-tabular text-xs text-slate-600 dark:text-slate-400">{{ $career->slug }}</span>
                            </td>
                            <td class="py-3.5 px-3 num-tabular font-semibold">{{ $career->competencies_count }}</td>
                            <td class="py-3.5 px-3 num-tabular">v{{ $career->version }}.0</td>
                            <td class="py-3.5 px-3"><x-ui.status-badge :status="$career->status" /></td>
                            <td class="py-3.5 pl-3 text-right space-x-3 text-xs font-semibold">
                                <a href="{{ route('admin.careers.mappings', $career->id) }}" class="text-blue-700 dark:text-blue-400 hover:underline">Pemetaan</a>
                                <a href="{{ route('admin.careers.assessments', $career->id) }}" class="text-teal-700 dark:text-teal-300 hover:underline">Asesmen</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
