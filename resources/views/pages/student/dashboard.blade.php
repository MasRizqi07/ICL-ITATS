@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa - ICL ITATS')

@section('content')
@php
    $readiness = (float) ($projection?->readiness_score ?? $summary['readiness_score'] ?? 0);
    $dashCircumference = 2 * 3.14159 * 42;
    $dashOffset = $dashCircumference * (1 - min(100, max(0, $readiness)) / 100);
    $toneAccent = match ($nextAction['tone'] ?? 'blue') {
        'red' => 'border-l-4 border-l-red-700 dark:border-l-red-400',
        'amber' => 'border-l-4 border-l-amber-600 dark:border-l-amber-400',
        'teal' => 'border-l-4 border-l-teal-700 dark:border-l-teal-400',
        default => 'border-l-4 border-l-blue-700 dark:border-l-blue-400',
    };
@endphp

<div class="space-y-6">
    <x-ui.page-header
        :context="'Program Studi ' . ($user->program ?? 'Teknik Informatika') . ($user->semester ? ' | Semester ' . $user->semester : '')"
        :title="'Halo, ' . $user->name"
        :subtitle="$career ? 'Target karier aktif: ' . $career->name . ' (Rule ' . ($projection?->rule_version ?? 'v1.1') . ').' : 'Pilih target karier aktif untuk mulai memetakan kompetensi Anda.'"
    >
        <x-slot:actions>
            <a href="{{ route('evidence.create') }}" class="btn-secondary">
                <x-ui.icon name="upload" class="w-4 h-4" />
                <span>Tambah Bukti</span>
            </a>
            <a href="{{ route('assessment.show') }}" class="btn-primary">
                <x-ui.icon name="clipboard-check" class="w-4 h-4" />
                <span>Kerjakan Asesmen</span>
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Primary Decision Row: Next Best Action + Weighted Readiness Gauge -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <section class="lg:col-span-7 surface-card p-6 {{ $toneAccent }} flex flex-col justify-between gap-5">
            <div class="space-y-2">
                <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">Prioritas Aksi Berikutnya</span>
                <h2 class="text-xl font-bold text-slate-900 dark:text-slate-50">{{ $nextAction['label'] }}</h2>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $nextAction['reason'] }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ $nextAction['route'] }}" class="btn-primary">
                    <span>{{ $nextAction['cta'] }}</span>
                    <x-ui.icon name="arrow-right" class="w-4 h-4" />
                </a>
                @if($career)
                    <a href="{{ route('careers.index') }}" class="btn-secondary">Ganti Target Karier</a>
                @endif
            </div>
        </section>

        <section class="lg:col-span-5 surface-card p-6 flex items-center gap-5">
            <div class="relative w-24 h-24 shrink-0">
                <svg class="w-24 h-24 -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                    <circle cx="50" cy="50" r="42" stroke="currentColor" stroke-width="8" fill="none" class="text-slate-200 dark:text-slate-800" />
                    <circle cx="50" cy="50" r="42" stroke="currentColor" stroke-width="8" fill="none" stroke-linecap="round"
                        stroke-dasharray="{{ number_format($dashCircumference, 2, '.', '') }}"
                        stroke-dashoffset="{{ number_format($dashOffset, 2, '.', '') }}"
                        class="{{ $readiness >= 80 ? 'text-teal-700 dark:text-teal-400' : 'text-blue-700 dark:text-blue-400' }}" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="num-tabular text-lg font-bold text-slate-900 dark:text-white">{{ number_format($readiness, 0) }}%</span>
                </div>
            </div>

            <div class="space-y-2 min-w-0">
                <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">Indeks Kesiapan Berbobot</h2>
                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                    Rata-rata tertimbang <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ number_format($summary['weighted_current_avg'], 2) }}</strong> dari target <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ number_format($summary['weighted_required_avg'], 2) }}</strong>.
                </p>
                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600 dark:text-slate-400">
                    <span>Memenuhi: <strong class="num-tabular text-teal-700 dark:text-teal-300">{{ $summary['met_count'] }}/{{ $summary['total_competencies'] }}</strong></span>
                    <span>Snapshot: <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ $reassessmentCount }}x</strong></span>
                </div>
            </div>
        </section>
    </div>

    <!-- Compact Evidence & Plan Status Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('evidence.index', ['status' => 'verified']) }}" class="surface-card p-4 hover:border-blue-600 dark:hover:border-blue-400 transition-colors">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400 block">Bukti Terverifikasi</span>
            <span class="num-tabular text-2xl font-bold text-teal-700 dark:text-teal-300 mt-1 block">{{ $verifiedEvidence }}</span>
            <span class="text-xs text-slate-600 dark:text-slate-400">{{ $pendingEvidence }} menunggu review</span>
        </a>

        <a href="{{ route('evidence.index', ['status' => 'needs_revision']) }}" class="surface-card p-4 hover:border-blue-600 dark:hover:border-blue-400 transition-colors">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400 block">Perlu Revisi Dosen</span>
            <span class="num-tabular text-2xl font-bold {{ $needsRevisionEvidence > 0 ? 'text-red-700 dark:text-red-300' : 'text-slate-900 dark:text-white' }} mt-1 block">{{ $needsRevisionEvidence }}</span>
            <span class="text-xs text-slate-600 dark:text-slate-400">Segera tindak lanjuti</span>
        </a>

        <a href="{{ route('development-plans.index') }}" class="surface-card p-4 hover:border-blue-600 dark:hover:border-blue-400 transition-colors">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400 block">Rencana Pengembangan</span>
            <span class="num-tabular text-2xl font-bold text-slate-900 dark:text-white mt-1 block">
                {{ $plan ? $plan->activities->where('status', 'completed')->count() : 0 }}/{{ $plan ? $plan->activities->count() : 0 }}
            </span>
            <span class="text-xs text-slate-600 dark:text-slate-400">Aktivitas selesai</span>
        </a>

        <a href="{{ route('reassessments.index') }}" class="surface-card p-4 hover:border-blue-600 dark:hover:border-blue-400 transition-colors">
            <span class="text-xs font-medium text-slate-600 dark:text-slate-400 block">Delta Snapshot Terakhir</span>
            @php $delta = (float) ($projection?->latest_delta ?? 0); @endphp
            <span class="num-tabular text-2xl font-bold {{ $delta > 0 ? 'text-teal-700 dark:text-teal-300' : 'text-slate-900 dark:text-white' }} mt-1 block">
                {{ $delta > 0 ? '+' : '' }}{{ number_format($delta, 2) }}
            </span>
            <span class="text-xs text-slate-600 dark:text-slate-400">
                {{ $latestReassessment ? $latestReassessment->rule_version . ' | ' . $latestReassessment->completed_at?->format('d M Y') : 'Belum ada snapshot' }}
            </span>
        </a>
    </div>

    <!-- Competency Matrix Preview -->
    <section class="surface-card p-5 sm:p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">Matriks Kompetensi Karier Target</h2>
                <p class="text-xs text-slate-600 dark:text-slate-400">Diurutkan berdasarkan prioritas dan bobot selisih terbesar.</p>
            </div>
            <div class="flex items-center gap-3 text-xs font-semibold">
                <a href="{{ route('competency.map') }}" class="text-blue-700 dark:text-blue-400 hover:underline">Peta Lengkap</a>
                <a href="{{ route('skill-gaps') }}" class="text-blue-700 dark:text-blue-400 hover:underline">Rincian Gap</a>
            </div>
        </div>

        @if(! empty($gaps))
            <div class="divide-y divide-[var(--border-subtle)]">
                @foreach($gaps as $gap)
                    <div class="py-4 first:pt-0 last:pb-0 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                        <div class="lg:col-span-4 space-y-1 min-w-0">
                            <a href="{{ route('competency.detail', $gap['slug']) }}" class="font-semibold text-sm text-slate-900 dark:text-slate-50 hover:text-blue-700 dark:hover:text-blue-400 block truncate">
                                {{ $gap['name'] }}
                            </a>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
                                <span>{{ $gap['domain'] }}</span>
                                <span class="num-tabular">Bobot {{ number_format($gap['weight'], 1) }}x</span>
                                <span>{{ $gap['evidence_count'] }} bukti</span>
                            </div>
                        </div>

                        <div class="lg:col-span-5">
                            <x-ui.competency-bar
                                :current="$gap['current_level']"
                                :verified="$gap['verified_level']"
                                :required="$gap['required_level']"
                            />
                        </div>

                        <div class="lg:col-span-3 flex items-center lg:justify-end justify-between gap-2">
                            <x-ui.status-badge :status="$gap['status']" />
                            <a href="{{ route('evidence.create', ['competency' => $gap['competency_id']]) }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline whitespace-nowrap">
                                + Bukti
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-ui.empty-state
                icon="briefcase"
                title="Belum ada peta kompetensi"
                description="Pilih target karier terpublikasi agar sistem menampilkan standar kompetensi dan analisis skill gap Anda."
                :actionHref="route('careers.index')"
                actionLabel="Pilih Target Karier"
            />
        @endif
    </section>

    <!-- Dynamic AI Support Summary (Never Hardcoded!) -->
    <section class="ai-surface p-5 sm:p-6 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <x-ui.icon name="cpu" class="w-5 h-5 text-violet-700 dark:text-violet-300" />
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Ringkasan AI Support Layer</h2>
            </div>
            <x-ui.status-badge status="ai" label="Dibantu AI (Non-Otoritatif)" />
        </div>

        @if($latestAiGeneration)
            <p class="text-sm text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-line">
                {{ data_get($latestAiGeneration->input_reference, 'structured.summary') ?? \Illuminate\Support\Str::limit($latestAiGeneration->output_text, 260) }}
            </p>
            <p class="text-xs text-slate-600 dark:text-slate-400">
                Sumber: <span class="num-tabular">{{ $latestAiGeneration->provider }} ({{ $latestAiGeneration->model }})</span> | Status review: <strong>{{ $latestAiGeneration->status }}</strong>
            </p>
        @elseif(! empty($summary['top_gap']))
            <p class="text-sm text-slate-700 dark:text-slate-200 leading-relaxed">
                Kesenjangan prioritas saat ini berada pada kompetensi <strong>{{ $summary['top_gap']['name'] }}</strong> (selisih <span class="num-tabular font-semibold">{{ number_format($summary['top_gap']['gap'], 1) }}</span> tingkat). Buat draf rencana aksi berbantuan AI di halaman Rencana Pengembangan.
            </p>
        @else
            <p class="text-sm text-slate-700 dark:text-slate-200 leading-relaxed">
                Seluruh kompetensi target telah memenuhi level minimum. Anda tetap dapat meminta saran pengayaan lanjutan di menu Rencana Pengembangan.
            </p>
        @endif

        <div class="pt-1">
            <a href="{{ route('development-plans.index') }}" class="btn-secondary text-xs">
                <span>Buka Panel Saran AI di Rencana Pengembangan</span>
                <x-ui.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </section>
</div>
@endsection
