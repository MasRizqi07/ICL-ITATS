@extends('layouts.app')

@section('title', 'Asesmen Mandiri Kompetensi - ICL ITATS')

@section('content')
<div class="max-w-4xl space-y-6">
    <x-ui.page-header
        :context="'Target Karier: ' . $career->name . ($assessment ? ' | Instrumen ' . $assessment->version : '')"
        :title="$assessment?->title ?? 'Asesmen Mandiri Kompetensi'"
        subtitle="Nilai tingkat penguasaan Anda secara jujur pada skala 1 sampai 5. Hasil ini membentuk skor awal sebelum dikombinasikan dengan bukti portofolio terverifikasi."
    />

    @if($assessment && $assessment->items->isNotEmpty())
        @if($errors->any())
            <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm flex items-start gap-2.5">
                <x-ui.icon name="alert-circle" class="w-5 h-5 shrink-0 mt-0.5" />
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Sticky Progress & Rubric Bar -->
        <div class="surface-card p-4 space-y-3 sticky top-18 z-20">
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-semibold">
                <span class="text-slate-700 dark:text-slate-200">Progres Pengisian Asesmen</span>
                <span id="assessment-progress-count" class="num-tabular text-blue-700 dark:text-blue-400">
                    0 dari {{ $assessment->items->count() }} butir terjawab
                </span>
            </div>
            <div class="h-2 w-full rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                <div id="assessment-progress-bar" class="h-full bg-blue-700 dark:bg-blue-400 rounded-full transition-all duration-200" style="width: 0%"></div>
            </div>
            <div class="grid grid-cols-5 gap-2 text-center text-[11px] text-slate-600 dark:text-slate-400 pt-1">
                <span><strong class="num-tabular text-slate-900 dark:text-slate-100">1</strong> Dasar</span>
                <span><strong class="num-tabular text-slate-900 dark:text-slate-100">2</strong> Berkembang</span>
                <span><strong class="num-tabular text-slate-900 dark:text-slate-100">3</strong> Kompeten</span>
                <span><strong class="num-tabular text-slate-900 dark:text-slate-100">4</strong> Mahir</span>
                <span><strong class="num-tabular text-slate-900 dark:text-slate-100">5</strong> Ahli</span>
            </div>
        </div>

        <form id="assessment-form" data-total-items="{{ $assessment->items->count() }}" data-prevent-double-submit action="{{ route('assessment.store') }}" method="POST" class="space-y-4">
            @csrf

            @foreach($assessment->items as $index => $item)
                @php
                    $selectedVal = (int) old("scores.{$item->competency_id}", $previousScores[$item->competency_id] ?? 3);
                @endphp
                <fieldset class="surface-card p-5 sm:p-6 space-y-4">
                    <legend class="sr-only">{{ $item->competency->name }}</legend>
                    <div class="flex items-start gap-3">
                        <span class="num-tabular w-8 h-8 rounded-lg bg-[var(--bg-elevated)] text-blue-700 dark:text-blue-400 font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>
                        <div class="space-y-1">
                            <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $item->competency->domain ?? 'Technical' }}</span>
                            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $item->competency->name }}</h2>
                            <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $item->prompt }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 pt-1">
                        @foreach([1 => 'Dasar', 2 => 'Berkembang', 3 => 'Kompeten', 4 => 'Mahir', 5 => 'Ahli'] as $score => $label)
                            <label class="min-h-14 p-3 rounded-lg border border-[var(--border-strong)] flex flex-col items-center justify-center text-center transition-colors hover:border-blue-700 dark:hover:border-blue-400 has-[:checked]:bg-blue-700 has-[:checked]:border-blue-700 has-[:checked]:text-white dark:has-[:checked]:bg-blue-400 dark:has-[:checked]:border-blue-400 dark:has-[:checked]:text-slate-950">
                                <input type="radio" name="scores[{{ $item->competency_id }}]" value="{{ $score }}" class="sr-only" {{ $selectedVal === $score ? 'checked' : '' }} required/>
                                <span class="num-tabular text-sm font-bold">{{ $score }}.0</span>
                                <span class="text-xs opacity-90">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-2">
                <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali ke Dashboard</a>
                <button type="submit" class="btn-primary">Simpan Asesmen & Terbitkan Snapshot</button>
            </div>
        </form>
    @else
        <x-ui.empty-state
            icon="clipboard-check"
            title="Instrumen asesmen belum tersedia untuk karier ini"
            description="Administrator belum menambahkan butir asesmen mandiri untuk karier {{ $career->name }}. Pilih karier lain atau hubungi administrator kurikulum."
            :actionHref="route('careers.index')"
            actionLabel="Pilih Karier Lain"
        />
    @endif
</div>
@endsection
