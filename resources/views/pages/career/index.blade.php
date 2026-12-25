@extends('layouts.app')

@section('title', 'Katalog Target Karier - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        context="Katalog Standar Profesi Industri"
        title="Pilih Target Karier"
        subtitle="Bandingkan standar kompetensi, rata-rata target level, dan kesiapan Anda saat ini sebelum menetapkan karier aktif."
    />

    <!-- Search Bar -->
    <form method="GET" action="{{ route('careers.index') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <label for="career-search" class="sr-only">Cari profil karier</label>
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                <x-ui.icon name="search" class="w-4 h-4" />
            </span>
            <input id="career-search" type="search" name="q" value="{{ $search }}" placeholder="Cari nama karier atau deskripsi peran..." class="form-input pl-10"/>
        </div>
        <button type="submit" class="btn-secondary shrink-0">Cari Karier</button>
        @if($search !== '')
            <a href="{{ route('careers.index') }}" class="btn-secondary shrink-0">Reset</a>
        @endif
    </form>

    @if($careers->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @foreach($careers as $careerItem)
                @php
                    $isActive = auth()->user()->target_career_id === $careerItem->id;
                    $readinessInfo = $readinessByCareer[$careerItem->id] ?? null;
                    $avgReq = $careerItem->competencies->avg(fn ($c) => (float) $c->pivot->required_level) ?? 0;
                @endphp
                <article class="surface-card p-6 flex flex-col justify-between gap-5 {{ $isActive ? 'ring-2 ring-blue-700 dark:ring-blue-400' : '' }}">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="num-tabular text-xs font-semibold text-slate-600 dark:text-slate-400">v{{ $careerItem->version }}.0</span>
                                    @if($isActive)
                                        <x-ui.status-badge status="memenuhi" label="Target Aktif Anda" />
                                    @endif
                                </div>
                                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ $careerItem->name }}</h2>
                            </div>
                            @if($readinessInfo)
                                <div class="text-right shrink-0">
                                    <span class="text-xs text-slate-600 dark:text-slate-400 block">Kesiapan</span>
                                    <span class="num-tabular text-lg font-bold text-blue-700 dark:text-blue-400">{{ number_format($readinessInfo['readiness_score'], 0) }}%</span>
                                </div>
                            @endif
                        </div>

                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $careerItem->description }}</p>

                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach($careerItem->competencies->take(4) as $comp)
                                <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-[var(--bg-elevated)] text-slate-700 dark:text-slate-300">
                                    {{ $comp->name }}
                                </span>
                            @endforeach
                            @if($careerItem->competencies_count > 4)
                                <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-[var(--bg-elevated)] text-slate-600 dark:text-slate-400">
                                    +{{ $careerItem->competencies_count - 4 }} lainnya
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-4 border-t border-[var(--border-subtle)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-slate-600 dark:text-slate-400 flex items-center gap-3">
                            <span><strong class="num-tabular text-slate-900 dark:text-slate-100">{{ $careerItem->competencies_count }}</strong> kompetensi</span>
                            <span>Rata-rata target <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ number_format($avgReq, 1) }}</strong></span>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('careers.show', $careerItem->slug) }}" class="btn-secondary text-xs">Rincian</a>
                            @if(auth()->user()->isStudent() && ! $isActive)
                                <form action="{{ route('careers.select', $careerItem->slug) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary text-xs">Jadikan Target</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <x-ui.empty-state
            icon="briefcase"
            title="Profil karier tidak ditemukan"
            description="Tidak ada profil karier terpublikasi yang cocok dengan kata kunci pencarian Anda."
            :actionHref="route('careers.index')"
            actionLabel="Tampilkan Semua Karier"
        />
    @endif
</div>
@endsection
