@extends('layouts.app')

@section('title', 'Analisis Skill Gap - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        :context="'Target Karier: ' . $career->name . ' | Rule Engine ' . \App\Services\ScoringService::RULE_VERSION"
        title="Analisis Skill Gap"
        subtitle="Selisih dihitung di sisi server berdasarkan skor asesmen mandiri, bonus bukti terverifikasi, bonus bukti provisional, dan bobot kompetensi."
    >
        <x-slot:actions>
            <a href="{{ route('evidence.create') }}" class="btn-secondary">Tambah Bukti</a>
            <a href="{{ route('development-plans.index') }}" class="btn-primary">Buka Rencana Pengembangan</a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="surface-card p-4">
            <span class="text-xs text-slate-600 dark:text-slate-400">Indeks Kesiapan</span>
            <p class="num-tabular text-2xl font-bold text-blue-700 dark:text-blue-400 mt-1">{{ number_format($summary['readiness_score'], 1) }}%</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Rata-rata tertimbang</span>
        </div>
        <div class="surface-card p-4">
            <span class="text-xs text-slate-600 dark:text-slate-400">Total Kompetensi</span>
            <p class="num-tabular text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $summary['total_competencies'] }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Indikator karier</span>
        </div>
        <div class="surface-card p-4">
            <span class="text-xs text-slate-600 dark:text-slate-400">Memenuhi / Terverifikasi</span>
            <p class="num-tabular text-2xl font-bold text-teal-700 dark:text-teal-300 mt-1">{{ $summary['met_count'] }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">{{ $summary['verified_count'] }} terverifikasi dosen</span>
        </div>
        <div class="surface-card p-4">
            <span class="text-xs text-slate-600 dark:text-slate-400">Perlu Ditingkatkan</span>
            <p class="num-tabular text-2xl font-bold text-amber-800 dark:text-amber-300 mt-1">{{ $summary['gap_count'] }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Prioritas rencana aksi</span>
        </div>
    </div>

    @if(! empty($gaps))
        <div class="space-y-4">
            @foreach($gaps as $gap)
                <article class="surface-card p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-semibold text-blue-700 dark:text-blue-400">{{ $gap['domain'] }}</span>
                                <span class="text-slate-400">|</span>
                                <span class="num-tabular text-slate-600 dark:text-slate-400">Prioritas {{ strtoupper($gap['priority']) }} | Bobot {{ number_format($gap['weight'], 1) }}x</span>
                            </div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-slate-50">
                                <a href="{{ route('competency.detail', $gap['slug']) }}" class="hover:underline">{{ $gap['name'] }}</a>
                            </h2>
                        </div>
                        <x-ui.status-badge :status="$gap['status']" />
                    </div>

                    <x-ui.competency-bar
                        :current="$gap['current_level']"
                        :verified="$gap['verified_level']"
                        :required="$gap['required_level']"
                    />

                    <!-- Transparent Score Breakdown (PRD FR-07, FR-08) -->
                    <div class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] space-y-2 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 font-semibold text-slate-900 dark:text-slate-100">
                            <span>Rincian Perhitungan Skor ({{ $gap['rule_version'] }})</span>
                            <span class="num-tabular text-slate-600 dark:text-slate-400">
                                {{ number_format($gap['breakdown']['assessment_score'], 1) }} (asesmen)
                                + {{ number_format($gap['breakdown']['verified_bonus'], 1) }} (terverifikasi)
                                + {{ number_format($gap['breakdown']['provisional_bonus'], 1) }} (provisi)
                                = {{ number_format($gap['current_level'], 1) }}
                            </span>
                        </div>
                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{{ $gap['explanation'] }}</p>
                    </div>

                    <div class="pt-2 border-t border-[var(--border-subtle)] flex flex-wrap items-center justify-between gap-3 text-xs font-semibold">
                        <a href="{{ route('evidence.create', ['competency' => $gap['competency_id']]) }}" class="text-slate-700 dark:text-slate-300 hover:text-blue-700 dark:hover:text-blue-400">
                            + Unggah Bukti Pendukung
                        </a>
                        <a href="{{ route('development-plans.index') }}" class="text-blue-700 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                            <span>Kelola Aktivitas Belajar</span>
                            <x-ui.icon name="arrow-right" class="w-3.5 h-3.5" />
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <x-ui.empty-state
            icon="chart-bar"
            title="Belum ada data kesenjangan"
            description="Selesaikan asesmen mandiri terlebih dahulu agar sistem dapat memetakan kesenjangan kompetensi Anda."
            :actionHref="route('assessment.show')"
            actionLabel="Mulai Asesmen Mandiri"
        />
    @endif
</div>
@endsection
