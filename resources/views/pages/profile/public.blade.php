@extends('layouts.guest')

@section('title', 'Portofolio Terverifikasi: ' . $student->name . ' - ICL ITATS')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-14 space-y-6">
    <div class="surface-card p-6 sm:p-8 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-[var(--border-subtle)]">
            <div class="space-y-1">
                <p class="text-xs font-semibold text-teal-700 dark:text-teal-300">Portofolio Kompetensi Terverifikasi ICL ITATS</p>
                <h1 class="heading-page font-extrabold text-slate-900 dark:text-slate-50">{{ $student->name }}</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    {{ $student->program ?? 'Institut Teknologi Adhi Tama Surabaya' }}
                    @if($career)
                        | Target Karier: <strong class="text-slate-900 dark:text-slate-100">{{ $career->name }}</strong>
                    @endif
                </p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs text-slate-600 dark:text-slate-400 block">Indeks Kesiapan</span>
                <span class="num-tabular text-2xl font-bold text-blue-700 dark:text-blue-400">{{ number_format($summary['readiness_score'], 1) }}%</span>
            </div>
        </div>

        @if($student->bio)
            <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $student->bio }}</p>
        @endif

        <section class="space-y-3">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Bukti Kemampuan Terverifikasi Dosen ({{ $verifiedEvidence->count() }})</h2>
            @forelse($verifiedEvidence as $ev)
                <div class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-slate-50">{{ $ev->title }}</h3>
                        <x-ui.status-badge status="verified" />
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-300">{{ $ev->description }}</p>
                    @if($ev->source_url)
                        <a href="{{ $ev->source_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                            <x-ui.icon name="external-link" class="w-3.5 h-3.5" /><span>Lihat Tautan Portofolio</span>
                        </a>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-600 dark:text-slate-400">Belum ada bukti berstatus terverifikasi untuk ditampilkan secara publik.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
