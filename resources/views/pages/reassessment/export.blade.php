@extends('layouts.app')

@section('title', 'Ringkasan Progres Mahasiswa - ICL ITATS')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 no-print">
        <a href="{{ route('reassessments.index') }}" class="btn-secondary">
            <x-ui.icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Reassessment</span>
        </a>
        <button type="button" onclick="window.print()" class="btn-primary">
            <x-ui.icon name="printer" class="w-4 h-4" />
            <span>Cetak / Simpan sebagai PDF</span>
        </button>
    </div>

    <div class="surface-card p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-[var(--border-subtle)]">
            <div class="space-y-1">
                <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">ICL ITATS | Laporan Ringkasan Progres Kompetensi</p>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-50">{{ $user->name }}</h1>
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    {{ $user->email }} | {{ $user->program ?? 'Teknik Informatika' }} {{ $user->semester ? '| Semester ' . $user->semester : '' }}
                </p>
            </div>
            <div class="sm:text-right text-xs text-slate-600 dark:text-slate-400 space-y-1">
                <p>Target Karier: <strong class="text-slate-900 dark:text-slate-100">{{ $career->name }}</strong></p>
                <p>Indeks Kesiapan: <strong class="num-tabular text-blue-700 dark:text-blue-400">{{ number_format($summary['readiness_score'], 1) }}%</strong></p>
                <p>Dicetak: <span class="num-tabular">{{ now()->format('d M Y, H:i') }}</span></p>
            </div>
        </div>

        <section class="space-y-3">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Profil Kompetensi & Kesenjangan (Rule {{ \App\Services\ScoringService::RULE_VERSION }})</h2>
            <table class="w-full text-left text-xs sm:text-sm border-collapse">
                <thead>
                    <tr class="border-b border-[var(--border-subtle)] text-slate-600 dark:text-slate-400">
                        <th class="py-2 pr-3">Kompetensi</th>
                        <th class="py-2 px-2">Target</th>
                        <th class="py-2 px-2">Saat Ini</th>
                        <th class="py-2 px-2">Gap</th>
                        <th class="py-2 pl-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-subtle)]">
                    @foreach($gaps as $g)
                        <tr>
                            <td class="py-2.5 pr-3 font-medium text-slate-900 dark:text-slate-100">{{ $g['name'] }}</td>
                            <td class="py-2.5 px-2 num-tabular">{{ number_format($g['required_level'], 1) }}</td>
                            <td class="py-2.5 px-2 num-tabular font-semibold">{{ number_format($g['current_level'], 1) }}</td>
                            <td class="py-2.5 px-2 num-tabular">{{ $g['gap'] > 0 ? '-' . number_format($g['gap'], 1) : '0.0' }}</td>
                            <td class="py-2.5 pl-2 capitalize">{{ str_replace('_', ' ', $g['status']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="space-y-3">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Daftar Bukti Kemampuan ({{ $evidence->count() }})</h2>
            @forelse($evidence as $ev)
                <div class="p-3.5 rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-subtle)] text-xs space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <strong class="text-slate-900 dark:text-slate-100">{{ $ev->title }} ({{ strtoupper($ev->type) }})</strong>
                        <span class="font-semibold">{{ str_replace('_', ' ', $ev->validation_status) }}</span>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400">{{ $ev->description }}</p>
                    @if($ev->source_url)
                        <p class="num-tabular text-blue-700 dark:text-blue-400 break-all">{{ $ev->source_url }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-600 dark:text-slate-400">Belum ada bukti kemampuan yang diunggah.</p>
            @endforelse
        </section>

        <p class="pt-4 border-t border-[var(--border-subtle)] text-xs text-slate-600 dark:text-slate-400">
            Catatan: Dokumen ini adalah ringkasan progres pembelajaran mandiri pada platform ICL ITATS dan bukan sertifikat kompetensi nasional resmi.
        </p>
    </div>
</div>
@endsection
