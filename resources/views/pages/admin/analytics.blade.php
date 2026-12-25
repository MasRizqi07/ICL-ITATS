@extends('layouts.app')

@section('title', 'Analitik Kesiapan Institusi - Admin ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        context="Read-Model Projection | Pemangku Kepentingan Universitas"
        title="Analitik Kesiapan Program Studi"
        subtitle="Agregasi kesiapan mahasiswa per program studi dan jalur karier beserta kompetensi dengan kesenjangan rata-rata tertinggi."
    >
        <x-slot:actions>
            <form action="{{ route('admin.analytics.rebuild') }}" method="POST" data-prevent-double-submit>
                @csrf
                <button type="submit" class="btn-primary">
                    <x-ui.icon name="refresh" class="w-4 h-4" />
                    <span>Bangun Ulang Proyeksi</span>
                </button>
            </form>
        </x-slot:actions>
    </x-ui.page-header>

    @if($projections->isNotEmpty())
        <section class="surface-card p-5 sm:p-6 space-y-4">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse min-w-[700px]">
                    <thead>
                        <tr class="border-b border-[var(--border-subtle)] text-xs font-semibold text-slate-600 dark:text-slate-400">
                            <th class="py-3 pr-4">Program Studi</th>
                            <th class="py-3 px-3">Jalur Karier</th>
                            <th class="py-3 px-3">Mahasiswa</th>
                            <th class="py-3 px-3">Rata-rata Kesiapan</th>
                            <th class="py-3 px-3">Bukti Valid / Pending</th>
                            <th class="py-3 pl-3">Bottleneck Terbesar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-subtle)]">
                        @foreach($projections as $row)
                            <tr>
                                <td class="py-3.5 pr-4 font-semibold text-slate-900 dark:text-slate-100">{{ $row->program }}</td>
                                <td class="py-3.5 px-3">{{ $row->career?->name ?? '-' }}</td>
                                <td class="py-3.5 px-3 num-tabular font-semibold">{{ $row->students_count }}</td>
                                <td class="py-3.5 px-3 num-tabular font-bold text-blue-700 dark:text-blue-400">{{ number_format($row->avg_readiness_score, 1) }}%</td>
                                <td class="py-3.5 px-3 num-tabular text-xs">
                                    <span class="text-teal-700 dark:text-teal-300 font-semibold">{{ $row->verified_evidence_total }} valid</span> /
                                    <span class="text-amber-800 dark:text-amber-300">{{ $row->pending_evidence_total }} pending</span>
                                </td>
                                <td class="py-3.5 pl-3 text-xs">
                                    @if($row->top_bottleneck_competency)
                                        <strong class="text-slate-900 dark:text-slate-100">{{ $row->top_bottleneck_competency }}</strong>
                                        <span class="num-tabular text-amber-800 dark:text-amber-300">(-{{ number_format($row->top_bottleneck_avg_gap, 1) }})</span>
                                    @else
                                        <span class="text-teal-700 dark:text-teal-300">Tidak ada gap terbuka</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <x-ui.empty-state
            icon="chart-bar"
            title="Belum ada data agregat cohort"
            description="Tekan Bangun Ulang Proyeksi setelah mahasiswa menetapkan target karier aktif."
        />
    @endif
</div>
@endsection
