@extends('layouts.app')

@section('title', 'Peta Kompetensi Karier - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        :context="$career ? 'Target Karier: ' . $career->name : 'Peta Kompetensi'"
        title="Peta Kompetensi Karier Target"
        subtitle="Bandingkan level terverifikasi, level provisional, dan garis target minimum pada setiap indikator kompetensi."
    >
        <x-slot:actions>
            @if(auth()->user()->isStudent())
                <a href="{{ route('assessment.show') }}" class="btn-secondary">Asesmen Mandiri</a>
                <a href="{{ route('skill-gaps') }}" class="btn-primary">Analisis Skill Gap</a>
            @endif
        </x-slot:actions>
    </x-ui.page-header>

    @if($career && ! empty($allGaps))
        <!-- Domain Filter Tabs -->
        <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter domain kompetensi">
            <a href="{{ route('competency.map') }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold border transition-colors {{ $domainFilter === '' ? 'bg-blue-700 text-white border-blue-700 dark:bg-blue-400 dark:text-slate-950 dark:border-blue-400' : 'surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]' }}">
                Semua Domain ({{ count($allGaps) }})
            </a>
            @foreach($domains as $dom)
                @php $domCount = collect($allGaps)->where('domain', $dom)->count(); @endphp
                <a href="{{ route('competency.map', ['domain' => $dom]) }}" class="px-3.5 py-2 min-h-11 inline-flex items-center rounded-lg text-xs font-semibold border transition-colors {{ $domainFilter === $dom ? 'bg-blue-700 text-white border-blue-700 dark:bg-blue-400 dark:text-slate-950 dark:border-blue-400' : 'surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]' }}">
                    {{ $dom }} ({{ $domCount }})
                </a>
            @endforeach
        </div>

        <!-- Detailed Competency Matrix -->
        <div class="space-y-4">
            @foreach($gaps as $item)
                <article class="surface-card p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-semibold text-blue-700 dark:text-blue-400">{{ $item['domain'] }}</span>
                                <span class="text-slate-500 dark:text-slate-400">|</span>
                                <span class="num-tabular text-slate-600 dark:text-slate-400">Bobot {{ number_format($item['weight'], 1) }}x</span>
                                @if($item['priority'] === 'high')
                                    <span class="px-2 py-0.5 rounded bg-red-50 text-red-800 dark:bg-red-950/60 dark:text-red-200 font-semibold">Prioritas Tinggi</span>
                                @endif
                            </div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-slate-50">
                                <a href="{{ route('competency.detail', $item['slug']) }}" class="hover:text-blue-700 dark:hover:text-blue-400 hover:underline">
                                    {{ $item['name'] }}
                                </a>
                            </h2>
                            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $item['explanation'] }}</p>
                        </div>

                        <div class="shrink-0">
                            <x-ui.status-badge :status="$item['status']" />
                        </div>
                    </div>

                    <x-ui.competency-bar
                        :current="$item['current_level']"
                        :verified="$item['verified_level']"
                        :required="$item['required_level']"
                    />

                    <div class="pt-3 border-t border-[var(--border-subtle)] flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="text-slate-600 dark:text-slate-400 flex flex-wrap gap-x-4 gap-y-1">
                            <span>Asesmen: <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ number_format($item['breakdown']['assessment_score'], 1) }}</strong></span>
                            <span>Terverifikasi: <strong class="num-tabular text-teal-700 dark:text-teal-300">+{{ number_format($item['breakdown']['verified_bonus'], 1) }}</strong> ({{ $item['verified_evidence_count'] }} bukti)</span>
                            <span>Provisi: <strong class="num-tabular text-amber-800 dark:text-amber-300">+{{ number_format($item['breakdown']['provisional_bonus'], 1) }}</strong> ({{ $item['pending_evidence_count'] }} bukti)</span>
                        </div>
                        <div class="flex items-center gap-4 font-semibold">
                            <a href="{{ route('competency.detail', $item['slug']) }}" class="text-slate-700 dark:text-slate-300 hover:text-blue-700 dark:hover:text-blue-400">Rincian</a>
                            @if(auth()->user()->isStudent())
                                <a href="{{ route('evidence.create', ['competency' => $item['competency_id']]) }}" class="text-blue-700 dark:text-blue-400 hover:underline">Unggah Bukti</a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <x-ui.empty-state
            icon="map"
            title="Peta kompetensi belum tersedia"
            description="Pilih target karier aktif terlebih dahulu agar peta indikator kompetensi dapat ditampilkan."
            :actionHref="route('careers.index')"
            actionLabel="Buka Katalog Karier"
        />
    @endif
</div>
@endsection
