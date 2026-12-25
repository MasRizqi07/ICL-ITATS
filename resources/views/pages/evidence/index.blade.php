@extends('layouts.app')

@section('title', 'Bukti Kemampuan - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        context="Portofolio & Verifikasi Dosen"
        title="Bukti Kemampuan (Evidence)"
        subtitle="Kelola tautan repositori, sertifikat, dan dokumen proyek yang mendukung kompetensi target Anda."
    >
        <x-slot:actions>
            <a href="{{ route('evidence.create') }}" class="btn-primary">
                <x-ui.icon name="plus" class="w-4 h-4" />
                <span>Tambah Bukti Baru</span>
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <!-- Filter Tabs & Search -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter status bukti">
            @foreach([
                ['', 'Semua', $counts['all']],
                ['needs_revision', 'Perlu Revisi', $counts['needs_revision']],
                ['pending', 'Menunggu Review', $counts['pending']],
                ['verified', 'Terverifikasi', $counts['verified']],
            ] as [$val, $lbl, $cnt])
                <a href="{{ route('evidence.index', array_filter(['status' => $val, 'q' => $search])) }}"
                   class="px-3.5 py-2 min-h-11 inline-flex items-center gap-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $statusFilter === $val ? 'bg-blue-700 text-white border-blue-700 dark:bg-blue-400 dark:text-slate-950 dark:border-blue-400' : 'surface-card text-slate-700 dark:text-slate-300 hover:bg-[var(--bg-elevated)]' }}">
                    <span>{{ $lbl }}</span>
                    <span class="num-tabular opacity-80">({{ $cnt }})</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('evidence.index') }}" class="flex items-center gap-2">
            @if($statusFilter !== '')
                <input type="hidden" name="status" value="{{ $statusFilter }}"/>
            @endif
            <label for="evidence-search" class="sr-only">Cari bukti kemampuan</label>
            <input id="evidence-search" type="search" name="q" value="{{ $search }}" placeholder="Cari judul atau deskripsi..." class="form-input sm:w-64"/>
            <button type="submit" class="btn-secondary shrink-0">Cari</button>
        </form>
    </div>

    @if($evidence->isNotEmpty())
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @foreach($evidence as $item)
                <article class="surface-card p-5 sm:p-6 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <span class="text-xs font-semibold uppercase text-slate-600 dark:text-slate-400">{{ $item->type }}</span>
                                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $item->title }}</h2>
                            </div>
                            <x-ui.status-badge :status="$item->validation_status" />
                        </div>

                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $item->description }}</p>

                        <div class="flex flex-wrap gap-2">
                            @foreach($item->competencies as $comp)
                                <a href="{{ route('competency.detail', $comp->slug) }}" class="px-2.5 py-1 rounded-md text-xs font-medium bg-[var(--bg-elevated)] text-slate-700 dark:text-slate-300 hover:text-blue-700 dark:hover:text-blue-400">
                                    {{ $comp->name }}
                                </a>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold">
                            @if($item->source_url)
                                <a href="{{ $item->source_url }}" target="_blank" rel="noopener noreferrer" class="text-blue-700 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                                    <x-ui.icon name="external-link" class="w-4 h-4" />
                                    <span>Buka Tautan Bukti</span>
                                </a>
                            @endif
                            @if($item->storage_key)
                                <a href="{{ route('evidence.download', $item->id) }}" class="text-teal-700 dark:text-teal-300 hover:underline inline-flex items-center gap-1">
                                    <x-ui.icon name="download" class="w-4 h-4" />
                                    <span>Unduh Berkas</span>
                                </a>
                            @endif
                        </div>

                        @if($item->reviewer_note)
                            <div class="p-3.5 rounded-lg {{ $item->validation_status === 'needs_revision' ? 'bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200' : 'bg-[var(--bg-elevated)] text-slate-700 dark:text-slate-300' }} text-xs space-y-1">
                                <strong class="block">Catatan {{ $item->reviewer?->name ?? 'Dosen Reviewer' }}:</strong>
                                <p>{{ $item->reviewer_note }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-[var(--border-subtle)] flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 dark:text-slate-400">
                        <span>Diperoleh: {{ $item->obtained_at ? \Carbon\Carbon::parse($item->obtained_at)->format('d M Y') : '-' }}</span>

                        @if($item->validation_status !== 'verified')
                            <div class="flex items-center gap-3 font-semibold">
                                <a href="{{ route('evidence.edit', $item->id) }}" class="text-blue-700 dark:text-blue-400 hover:underline">
                                    {{ $item->validation_status === 'needs_revision' ? 'Perbaiki & Ajukan Ulang' : 'Edit' }}
                                </a>
                                <form action="{{ route('evidence.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus bukti ini dari portofolio Anda?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 dark:text-red-300 hover:underline">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $evidence->links() }}
        </div>
    @else
        <x-ui.empty-state
            icon="folder"
            :title="$statusFilter !== '' || $search !== '' ? 'Tidak ada bukti pada filter ini' : 'Belum ada bukti kemampuan'"
            :description="$statusFilter !== '' || $search !== '' ? 'Ubah filter status atau kata kunci untuk melihat bukti lainnya.' : 'Unggah proyek, sertifikat, atau portofolio pertama Anda agar dosen reviewer dapat memverifikasinya.'"
            :actionHref="$statusFilter !== '' || $search !== '' ? route('evidence.index') : route('evidence.create')"
            :actionLabel="$statusFilter !== '' || $search !== '' ? 'Reset Filter' : 'Tambah Bukti Pertama'"
        />
    @endif
</div>
@endsection
