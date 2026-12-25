@extends('layouts.app')

@section('title', 'Detail Target Karier: ' . $career->name . ' - ICL ITATS')

@section('content')
<div class="space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
        <a href="{{ route('careers.index') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Katalog Karier</a>
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $career->name }}</span>
    </nav>

    <x-ui.page-header
        :context="'Kurikulum Versi ' . $career->version . '.0 | Status: ' . strtoupper($career->status)"
        :title="$career->name"
        :subtitle="$career->description"
    >
        <x-slot:actions>
            @if(auth()->user()->isStudent())
                @if($isActiveTarget)
                    <x-ui.status-badge status="memenuhi" label="Target Karier Aktif" />
                    <a href="{{ route('assessment.show') }}" class="btn-primary">Mulai Asesmen Mandiri</a>
                @else
                    <form action="{{ route('careers.select', $career->slug) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary">Jadikan Target Karier Aktif</button>
                    </form>
                @endif
            @elseif(auth()->user()->isAdmin())
                <a href="{{ route('admin.careers.mappings', $career->id) }}" class="btn-secondary">Atur Pemetaan Kompetensi</a>
                <a href="{{ route('admin.careers.assessments', $career->id) }}" class="btn-primary">Kelola Instrumen Asesmen</a>
            @endif
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="surface-card p-4">
            <span class="text-xs text-slate-600 dark:text-slate-400">Kompetensi Wajib</span>
            <p class="num-tabular text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $career->competencies->count() }}</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Standar terpetakan</span>
        </div>
        <div class="surface-card p-4">
            <span class="text-xs text-slate-600 dark:text-slate-400">Rata-rata Target Level</span>
            @php
                $avgReq = $career->competencies->avg(fn ($c) => (float) $c->pivot->required_level) ?? 0;
            @endphp
            <p class="num-tabular text-2xl font-bold text-blue-700 dark:text-blue-400 mt-1">{{ number_format($avgReq, 1) }} / 5.0</p>
            <span class="text-xs text-slate-600 dark:text-slate-400">Skala kualifikasi industri</span>
        </div>
        <div class="surface-card p-4">
            <span class="text-xs text-slate-600 dark:text-slate-400">Catatan Sumber</span>
            <p class="text-sm font-medium text-slate-900 dark:text-slate-100 mt-1">{{ $career->source_notes ?? 'Standar kurikulum internal ITATS.' }}</p>
        </div>
    </div>

    <section class="surface-card p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[var(--border-subtle)]">
            <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">Indikator Kompetensi & Bobot Penilaian</h2>
            <span class="num-tabular text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $career->competencies->count() }} indikator</span>
        </div>

        @if($career->competencies->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($career->competencies as $comp)
                    @php
                        $gapRow = collect($gaps)->firstWhere('competency_id', $comp->id);
                    @endphp
                    <div class="p-5 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <span class="text-xs font-semibold text-blue-700 dark:text-blue-400">{{ $comp->domain }} | Prioritas {{ strtoupper($comp->pivot->priority) }}</span>
                                <h3 class="text-base font-bold text-slate-900 dark:text-slate-50">
                                    <a href="{{ route('competency.detail', $comp->slug) }}" class="hover:underline">{{ $comp->name }}</a>
                                </h3>
                            </div>
                            <span class="num-tabular px-2.5 py-1 rounded-md bg-blue-50 dark:bg-blue-950/60 text-blue-800 dark:text-blue-200 text-xs font-semibold shrink-0">
                                Req {{ number_format((float) $comp->pivot->required_level, 1) }}
                            </span>
                        </div>

                        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $comp->description }}</p>

                        @if($gapRow)
                            <x-ui.competency-bar
                                :current="$gapRow['current_level']"
                                :verified="$gapRow['verified_level']"
                                :required="$gapRow['required_level']"
                            />
                        @endif

                        <div class="pt-2 border-t border-[var(--border-subtle)] flex items-center justify-between text-xs text-slate-600 dark:text-slate-400">
                            <span>Bobot: <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ number_format((float) $comp->pivot->weight, 1) }}x</strong></span>
                            @if(auth()->user()->isStudent())
                                <a href="{{ route('evidence.create', ['competency' => $comp->id]) }}" class="font-semibold text-blue-700 dark:text-blue-400 hover:underline">+ Unggah Bukti</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-ui.empty-state
                icon="book"
                title="Belum ada kompetensi terpetakan"
                description="Administrator perlu memetakan minimal empat kompetensi wajib ke profil karier ini."
            />
        @endif
    </section>
</div>
@endsection
