@extends('layouts.app')

@section('title', 'Detail Kompetensi: ' . $competency->name . ' - ICL ITATS')

@section('content')
<div class="space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Dashboard</a>
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('competency.map') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Peta Kompetensi</a>
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $competency->name }}</span>
    </nav>

    <x-ui.page-header
        :context="'Domain ' . $competency->domain . ' | Kode: ' . $competency->slug"
        :title="$competency->name"
        :subtitle="$competency->description"
    >
        <x-slot:actions>
            <a href="{{ route('competency.map') }}" class="btn-secondary">Kembali ke Peta</a>
            @if(auth()->user()->isStudent())
                <a href="{{ route('evidence.create', ['competency' => $competency->id]) }}" class="btn-primary">Unggah Bukti</a>
            @endif
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 space-y-6">
            <!-- Careers requiring this competency -->
            <section class="surface-card p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[var(--border-subtle)]">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Profil Karier yang Membutuhkan</h2>
                    <span class="num-tabular text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $competency->careers->count() }} karier</span>
                </div>

                @if($competency->careers->isNotEmpty())
                    <div class="divide-y divide-[var(--border-subtle)]">
                        @foreach($competency->careers as $careerItem)
                            <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1 min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-slate-50">{{ $careerItem->name }}</h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-400">{{ $careerItem->description }}</p>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <span class="num-tabular text-xs font-semibold text-blue-700 dark:text-blue-400">
                                        Target {{ number_format((float) $careerItem->pivot->required_level, 1) }} / 5.0
                                    </span>
                                    <a href="{{ route('careers.show', $careerItem->slug) }}" class="btn-secondary text-xs">Lihat</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-600 dark:text-slate-400">Belum ada profil karier terpublikasi yang menautkan kompetensi ini.</p>
                @endif
            </section>

            <!-- Evidence supporting this competency (controller-loaded, zero Blade queries) -->
            <section class="surface-card p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-[var(--border-subtle)]">
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">
                        {{ auth()->user()->isStudent() ? 'Bukti Kemampuan Anda' : 'Sampel Bukti Mahasiswa Terkait' }}
                    </h2>
                    @if(auth()->user()->isStudent())
                        <a href="{{ route('evidence.create', ['competency' => $competency->id]) }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">+ Tambah Bukti</a>
                    @endif
                </div>

                @if($relatedEvidence->isNotEmpty())
                    <div class="space-y-3">
                        @foreach($relatedEvidence as $ev)
                            <div class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] space-y-2.5">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900 dark:text-slate-50">{{ $ev->title }}</h3>
                                        <p class="text-xs text-slate-600 dark:text-slate-400 uppercase">{{ $ev->type }}</p>
                                    </div>
                                    <x-ui.status-badge :status="$ev->validation_status" />
                                </div>
                                <p class="text-sm text-slate-600 dark:text-slate-300">{{ $ev->description }}</p>
                                <div class="flex flex-wrap items-center gap-4 text-xs font-semibold">
                                    @if($ev->source_url)
                                        <a href="{{ $ev->source_url }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                                            <x-ui.icon name="external-link" class="w-3.5 h-3.5" /><span>Tautan URL</span>
                                        </a>
                                    @endif
                                    @if($ev->storage_key)
                                        <a href="{{ route('evidence.download', $ev->id) }}" class="text-teal-700 dark:text-teal-300 hover:underline inline-flex items-center gap-1">
                                            <x-ui.icon name="download" class="w-3.5 h-3.5" /><span>Unduh Berkas</span>
                                        </a>
                                    @endif
                                </div>
                                @if($ev->reviewer_note)
                                    <div class="p-3 rounded-lg bg-[var(--bg-elevated)] text-xs text-slate-700 dark:text-slate-300">
                                        <strong>Catatan {{ $ev->reviewer?->name ?? 'Reviewer' }}:</strong> {{ $ev->reviewer_note }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-ui.empty-state
                        icon="upload"
                        title="Belum ada bukti untuk kompetensi ini"
                        description="Unggah sertifikat, repositori proyek, atau dokumen tugas agar skor kompetensi ini dapat naik dan diverifikasi reviewer."
                        :actionHref="auth()->user()->isStudent() ? route('evidence.create', ['competency' => $competency->id]) : null"
                        :actionLabel="auth()->user()->isStudent() ? 'Unggah Bukti Pertama' : null"
                    />
                @endif
            </section>
        </div>

        <aside class="lg:col-span-4 space-y-5">
            <div class="surface-card p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Panduan Pembuktian Kompetensi</h2>
                <ol class="space-y-3 text-sm text-slate-600 dark:text-slate-300 list-decimal list-inside">
                    <li>Kuasai konsep dasar dan praktik terbaik pada domain {{ $competency->domain }}.</li>
                    <li>Terapkan ke dalam proyek nyata atau studi kasus perkuliahan dengan repositori yang terdokumentasi.</li>
                    <li>Unggah tautan atau berkas pendukung dan jelaskan peran teknis Anda secara spesifik untuk review dosen.</li>
                </ol>
                @if(auth()->user()->isStudent())
                    <a href="{{ route('development-plans.index') }}" class="btn-secondary w-full">Susun Rencana Aksi</a>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
