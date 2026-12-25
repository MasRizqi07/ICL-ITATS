@extends('layouts.app')

@section('title', 'Portal Penilaian & Riwayat Reviewer - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        :context="'Portal Reviewer | ' . ($user->program ?? 'Teknik Informatika')"
        title="Portal Penilaian Bukti Mahasiswa"
        subtitle="Kelola antrean bukti masuk dan telusuri riwayat keputusan verifikasi Anda."
    />

    <!-- Tabs & Search -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Tab antrean reviewer">
            <a href="{{ route('reviewer.index', array_filter(['tab' => 'pending', 'q' => $search])) }}"
               class="px-4 py-2 min-h-11 inline-flex items-center gap-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $tab === 'pending' ? 'bg-blue-700 text-white border-blue-700 dark:bg-blue-400 dark:text-slate-950 dark:border-blue-400' : 'surface-card text-slate-700 dark:text-slate-300' }}">
                <span>Menunggu Review</span>
                <span class="num-tabular">({{ $pendingCount }})</span>
            </a>
            <a href="{{ route('reviewer.index', array_filter(['tab' => 'history', 'q' => $search])) }}"
               class="px-4 py-2 min-h-11 inline-flex items-center gap-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $tab === 'history' ? 'bg-blue-700 text-white border-blue-700 dark:bg-blue-400 dark:text-slate-950 dark:border-blue-400' : 'surface-card text-slate-700 dark:text-slate-300' }}">
                <span>Riwayat Verifikasi</span>
                <span class="num-tabular">({{ $verifiedCount + $revisionCount }})</span>
            </a>
        </div>

        <form method="GET" action="{{ route('reviewer.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="tab" value="{{ $tab }}"/>
            @if($tab === 'history')
                <label for="rev-status-filter" class="sr-only">Filter status riwayat</label>
                <select id="rev-status-filter" name="status" class="form-input sm:w-44 text-xs">
                    <option value="">Semua Keputusan</option>
                    <option value="verified" {{ $statusFilter === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="needs_revision" {{ $statusFilter === 'needs_revision' ? 'selected' : '' }}>Perlu Revisi</option>
                </select>
            @endif
            <label for="rev-search" class="sr-only">Cari bukti atau mahasiswa</label>
            <input id="rev-search" type="search" name="q" value="{{ $search }}" placeholder="Cari nama mahasiswa atau judul bukti..." class="form-input sm:w-64 text-xs"/>
            <button type="submit" class="btn-secondary text-xs">Filter</button>
        </form>
    </div>

    @php $rows = $tab === 'history' ? $reviewedEvidence : $pendingEvidence; @endphp

    <section class="surface-card p-5 sm:p-6 space-y-4">
        @if($rows->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse min-w-[720px]">
                    <thead>
                        <tr class="border-b border-[var(--border-subtle)] text-xs font-semibold text-slate-600 dark:text-slate-400">
                            <th class="py-3 pr-4">Mahasiswa</th>
                            <th class="py-3 px-3">Judul Bukti</th>
                            <th class="py-3 px-3">Kompetensi</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-subtle)]">
                        @foreach($rows as $ev)
                            <tr>
                                <td class="py-3.5 pr-4">
                                    <a href="{{ route('reviewer.students.show', $ev->user_id) }}" class="font-semibold text-slate-900 dark:text-slate-100 hover:text-blue-700 dark:hover:text-blue-400">
                                        {{ $ev->user->name }}
                                    </a>
                                    <span class="block text-xs text-slate-600 dark:text-slate-400">{{ $ev->user->program ?? 'ITATS' }}</span>
                                </td>
                                <td class="py-3.5 px-3">
                                    <span class="font-medium text-slate-900 dark:text-slate-100 block">{{ $ev->title }}</span>
                                    <span class="text-xs uppercase text-slate-600 dark:text-slate-400">{{ $ev->type }}</span>
                                </td>
                                <td class="py-3.5 px-3 text-xs text-slate-600 dark:text-slate-400">{{ $ev->competencies->pluck('name')->implode(', ') }}</td>
                                <td class="py-3.5 px-3"><x-ui.status-badge :status="$ev->validation_status" /></td>
                                <td class="py-3.5 px-3 text-xs num-tabular text-slate-600 dark:text-slate-400">{{ $ev->updated_at->format('d M Y') }}</td>
                                <td class="py-3.5 pl-3 text-right">
                                    <a href="{{ route('reviewer.evidence.show', $ev->id) }}" class="btn-secondary text-xs min-h-9 px-3">
                                        {{ $tab === 'pending' ? 'Tinjau & Nilai' : 'Lihat Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pt-2">{{ $rows->links() }}</div>
        @else
            <x-ui.empty-state
                icon="shield-check"
                :title="$tab === 'pending' ? 'Antrean verifikasi kosong' : 'Belum ada riwayat verifikasi pada filter ini'"
                :description="$tab === 'pending' ? 'Tidak ada bukti mahasiswa yang menunggu penilaian saat ini.' : 'Coba ubah filter pencarian atau tinjau antrean bukti masuk.'"
            />
        @endif
    </section>
</div>
@endsection
