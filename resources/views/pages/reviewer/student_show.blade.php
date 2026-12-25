@extends('layouts.app')

@section('title', 'Progres Mahasiswa: ' . $student->name . ' - ICL ITATS')

@section('content')
<div class="space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
        <a href="{{ route('reviewer.index') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Portal Penilaian</a>
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $student->name }}</span>
    </nav>

    <x-ui.page-header
        :context="($student->program ?? 'ITATS') . ($student->semester ? ' | Semester ' . $student->semester : '')"
        :title="$student->name"
        :subtitle="$career ? 'Target karier: ' . $career->name . ' | Indeks kesiapan: ' . number_format($summary['readiness_score'], 1) . '%' : 'Belum memilih target karier.'"
    />

    @if($career && ! empty($gaps))
        <section class="surface-card p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Peta Kompetensi Saat Ini</h2>
            <div class="space-y-4">
                @foreach($gaps as $g)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $g['name'] }}</span>
                            <x-ui.status-badge :status="$g['status']" />
                        </div>
                        <x-ui.competency-bar :current="$g['current_level']" :verified="$g['verified_level']" :required="$g['required_level']" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="surface-card p-6 space-y-4">
        <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Seluruh Bukti Portofolio ({{ $evidence->count() }})</h2>
        @forelse($evidence as $ev)
            <div class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1 min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $ev->title }}</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $ev->competencies->pluck('name')->implode(', ') }}</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <x-ui.status-badge :status="$ev->validation_status" />
                    <a href="{{ route('reviewer.evidence.show', $ev->id) }}" class="btn-secondary text-xs min-h-9 px-3">Tinjau</a>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-600 dark:text-slate-400">Mahasiswa ini belum mengunggah bukti kemampuan.</p>
        @endforelse
    </section>
</div>
@endsection
