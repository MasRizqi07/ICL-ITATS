@extends('layouts.app')

@section('title', 'Portal Penilaian Reviewer - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        :context="'Dosen Reviewer | ' . ($user->program ?? 'Teknik Informatika')"
        title="Portal Penilaian & Verifikasi Bukti"
        subtitle="Tinjau antrean portofolio mahasiswa secara objektif dan berikan umpan balik tertulis untuk setiap keputusan."
    >
        <x-slot:actions>
            <a href="{{ route('reviewer.index', ['tab' => 'history']) }}" class="btn-secondary">Riwayat Verifikasi</a>
            <a href="{{ route('reviewer.index') }}" class="btn-primary">Buka Antrean Lengkap</a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="surface-card p-5">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Antrean Menunggu Review</span>
            <p class="num-tabular text-2xl font-bold text-amber-800 dark:text-amber-300 mt-1">{{ $pendingEvidence->total() }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Perlu keputusan verifikasi</span>
        </div>
        <div class="surface-card p-5">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Total Terverifikasi</span>
            <p class="num-tabular text-2xl font-bold text-teal-700 dark:text-teal-300 mt-1">{{ $verifiedCount }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Bukti valid disetujui</span>
        </div>
        <div class="surface-card p-5">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400">Status Perlu Revisi</span>
            <p class="num-tabular text-2xl font-bold text-red-700 dark:text-red-300 mt-1">{{ $revisionCount ?? 0 }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Menunggu perbaikan mahasiswa</span>
        </div>
    </div>

    <section class="surface-card p-5 sm:p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[var(--border-subtle)]">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Antrean Bukti Menunggu Penilaian</h2>
            <span class="num-tabular text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $pendingEvidence->total() }} pengajuan</span>
        </div>

        @if($pendingEvidence->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse min-w-[680px]">
                    <thead>
                        <tr class="border-b border-[var(--border-subtle)] text-xs font-semibold text-slate-600 dark:text-slate-400">
                            <th class="py-3 pr-4">Mahasiswa</th>
                            <th class="py-3 px-3">Judul Bukti</th>
                            <th class="py-3 px-3">Jenis</th>
                            <th class="py-3 px-3">Kompetensi</th>
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-subtle)]">
                        @foreach($pendingEvidence as $ev)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <a href="{{ route('reviewer.students.show', $ev->user_id) }}" class="font-semibold text-slate-900 dark:text-slate-100 hover:text-blue-700 dark:hover:text-blue-400">
                                        {{ $ev->user->name }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-3 text-slate-800 dark:text-slate-200">{{ $ev->title }}</td>
                                <td class="py-3.5 px-3 text-xs uppercase text-slate-600 dark:text-slate-400">{{ $ev->type }}</td>
                                <td class="py-3.5 px-3 text-xs text-slate-600 dark:text-slate-400">{{ $ev->competencies->pluck('name')->implode(', ') }}</td>
                                <td class="py-3.5 px-3 text-xs num-tabular text-slate-600 dark:text-slate-400">{{ $ev->created_at->format('d M Y') }}</td>
                                <td class="py-3.5 pl-3 text-right">
                                    <a href="{{ route('reviewer.evidence.show', $ev->id) }}" class="btn-primary text-xs min-h-9 px-3">Tinjau</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pt-2">{{ $pendingEvidence->links() }}</div>
        @else
            <x-ui.empty-state
                icon="check-circle"
                title="Tidak ada antrean menunggu review"
                description="Semua bukti yang diajukan mahasiswa sudah ditinjau. Anda dapat memeriksa riwayat verifikasi sebelumnya."
                :actionHref="route('reviewer.index', ['tab' => 'history'])"
                actionLabel="Lihat Riwayat Verifikasi"
            />
        @endif
    </section>
</div>
@endsection
