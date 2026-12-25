@extends('layouts.app')

@section('title', 'Riwayat Penilaian Ulang (Reassessment) - ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        :context="'Target Karier: ' . $career->name . ' | Append-Only Snapshot Ledger'"
        title="Riwayat Penilaian Ulang (Reassessment)"
        subtitle="Bandingkan perubahan level kompetensi sebelum dan sesudah bukti baru masuk. Snapshot lama tidak pernah ditimpa."
    >
        <x-slot:actions>
            <a href="{{ route('reassessments.export') }}" class="btn-secondary">
                <x-ui.icon name="printer" class="w-4 h-4" />
                <span>Ekspor Ringkasan</span>
            </a>
            <form action="{{ route('reassessments.trigger') }}" method="POST" data-prevent-double-submit>
                @csrf
                <button type="submit" class="btn-primary">
                    <x-ui.icon name="refresh" class="w-4 h-4" />
                    <span>Rekam Snapshot Baru</span>
                </button>
            </form>
        </x-slot:actions>
    </x-ui.page-header>

    @if($latestSnapshot)
        <!-- Snapshot Selector & KPI Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-5 surface-card p-5 space-y-4">
                <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">Pilih Snapshot untuk Dibandingkan</h2>
                <form method="GET" action="{{ route('reassessments.index') }}" class="space-y-3">
                    <div class="space-y-1">
                        <label for="compare-current" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Snapshot Sesudah (Aktif)</label>
                        <select id="compare-current" name="current" class="form-input text-xs">
                            @foreach($reassessments as $idx => $r)
                                <option value="{{ $r->id }}" {{ $latestSnapshot->id === $r->id ? 'selected' : '' }}>
                                    #{{ $reassessments->count() - $idx }} | {{ $r->completed_at?->format('d M Y, H:i') }} ({{ $r->rule_version }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label for="compare-previous" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Snapshot Sebelum (Pembanding)</label>
                        <select id="compare-previous" name="previous" class="form-input text-xs">
                            <option value="">Tanpa pembanding</option>
                            @foreach($reassessments as $idx => $r)
                                <option value="{{ $r->id }}" {{ $previousSnapshot && $previousSnapshot->id === $r->id ? 'selected' : '' }}>
                                    #{{ $reassessments->count() - $idx }} | {{ $r->completed_at?->format('d M Y, H:i') }} ({{ $r->rule_version }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-secondary w-full text-xs">Terapkan Perbandingan</button>
                </form>
            </div>

            <!-- Longitudinal SVG Progress Chart -->
            <div class="lg:col-span-7 surface-card p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">Tren Rata-rata Level Kompetensi Antar Snapshot</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Menjawab: apakah skor rata-rata mendekati target karier dari waktu ke waktu?</p>
                    </div>
                    <span class="num-tabular text-xs font-semibold text-slate-600 dark:text-slate-400">{{ count($timelineSeries) }} snapshot</span>
                </div>

                @if(count($timelineSeries) >= 1)
                    @php
                        $chartW = 560;
                        $chartH = 160;
                        $padX = 36;
                        $padY = 18;
                        $plotW = $chartW - ($padX * 2);
                        $plotH = $chartH - ($padY * 2);
                        $countSeries = count($timelineSeries);
                        $pointsCurr = [];
                        $pointsReq = [];
                        foreach ($timelineSeries as $i => $pt) {
                            $x = $countSeries > 1 ? $padX + ($i / ($countSeries - 1)) * $plotW : $padX + ($plotW / 2);
                            $yCurr = $padY + $plotH - (min(5, max(0, $pt['avg_current'])) / 5) * $plotH;
                            $yReq = $padY + $plotH - (min(5, max(0, $pt['avg_required'])) / 5) * $plotH;
                            $pointsCurr[] = ['x' => round($x, 1), 'y' => round($yCurr, 1), 'val' => $pt['avg_current'], 'label' => $pt['label']];
                            $pointsReq[] = ['x' => round($x, 1), 'y' => round($yReq, 1), 'val' => $pt['avg_required']];
                        }
                        $polylineCurr = collect($pointsCurr)->map(fn ($p) => "{$p['x']},{$p['y']}")->implode(' ');
                        $polylineReq = collect($pointsReq)->map(fn ($p) => "{$p['x']},{$p['y']}")->implode(' ');
                    @endphp
                    <div class="overflow-x-auto">
                        <svg viewBox="0 0 {{ $chartW }} {{ $chartH + 22 }}" class="w-full min-w-[360px] h-auto" role="img" aria-label="Grafik tren rata-rata skor kompetensi antar snapshot">
                            @foreach([0, 2.5, 5] as $tick)
                                @php $ty = round($padY + $plotH - ($tick / 5) * $plotH, 1); @endphp
                                <line x1="{{ $padX }}" y1="{{ $ty }}" x2="{{ $chartW - $padX }}" y2="{{ $ty }}" stroke="currentColor" stroke-opacity="0.15" stroke-dasharray="3 3" />
                                <text x="6" y="{{ $ty + 4 }}" font-size="10" fill="currentColor" opacity="0.7" class="num-tabular">{{ number_format($tick, 1) }}</text>
                            @endforeach

                            @if($countSeries > 1)
                                <polyline fill="none" stroke="currentColor" stroke-opacity="0.45" stroke-width="1.5" stroke-dasharray="4 4" points="{{ $polylineReq }}" />
                                <polyline fill="none" stroke="var(--accent-primary)" stroke-width="2.5" points="{{ $polylineCurr }}" />
                            @endif

                            @foreach($pointsCurr as $p)
                                <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="4.5" fill="var(--accent-primary)" />
                                <text x="{{ $p['x'] }}" y="{{ $p['y'] - 8 }}" text-anchor="middle" font-size="10" font-weight="700" fill="currentColor" class="num-tabular">{{ number_format($p['val'], 2) }}</text>
                                <text x="{{ $p['x'] }}" y="{{ $chartH + 14 }}" text-anchor="middle" font-size="10" fill="currentColor" opacity="0.75">{{ $p['label'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                @endif
            </div>
        </div>

        <!-- Before vs After Comparison Table -->
        <section class="surface-card p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[var(--border-subtle)]">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">
                        Perbandingan Before / After ({{ $latestSnapshot->rule_version }})
                    </h2>
                    <p class="text-xs text-slate-600 dark:text-slate-400">
                        Dirilis {{ $latestSnapshot->completed_at?->format('d M Y, H:i') }}
                        @if($previousSnapshot)
                            dibandingkan dengan snapshot {{ $previousSnapshot->completed_at?->format('d M Y, H:i') }}
                        @endif
                    </p>
                </div>
                <x-ui.status-badge status="terverifikasi" label="Snapshot Terkunci" />
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse min-w-[680px]">
                    <thead>
                        <tr class="border-b border-[var(--border-subtle)] text-xs font-semibold text-slate-600 dark:text-slate-400">
                            <th class="py-3 pr-4">Kompetensi</th>
                            <th class="py-3 px-3">Target</th>
                            <th class="py-3 px-3">Sebelum</th>
                            <th class="py-3 px-3">Sesudah</th>
                            <th class="py-3 px-3">Delta</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 pl-3">Ringkasan Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border-subtle)]">
                        @foreach($comparisonRows as $row)
                            <tr>
                                <td class="py-3.5 pr-4 font-semibold text-slate-900 dark:text-slate-100">{{ $row['competency_name'] }}</td>
                                <td class="py-3.5 px-3 num-tabular">{{ number_format($row['required_level'], 1) }}</td>
                                <td class="py-3.5 px-3 num-tabular text-slate-600 dark:text-slate-400">
                                    {{ $row['previous_level'] !== null ? number_format($row['previous_level'], 1) : '-' }}
                                </td>
                                <td class="py-3.5 px-3 num-tabular font-bold text-blue-700 dark:text-blue-400">{{ number_format($row['current_level'], 1) }}</td>
                                <td class="py-3.5 px-3 num-tabular font-semibold">
                                    @if($row['delta_level'] === null)
                                        <span class="text-slate-500">Baseline</span>
                                    @elseif($row['delta_level'] > 0)
                                        <span class="text-teal-700 dark:text-teal-300">+{{ number_format($row['delta_level'], 1) }}</span>
                                    @elseif($row['delta_level'] < 0)
                                        <span class="text-red-700 dark:text-red-300">{{ number_format($row['delta_level'], 1) }}</span>
                                    @else
                                        <span class="text-slate-600 dark:text-slate-400">0.0</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3"><x-ui.status-badge :status="$row['status']" /></td>
                                <td class="py-3.5 pl-3 text-xs text-slate-600 dark:text-slate-400">{{ $row['evidence_summary'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <x-ui.empty-state
            icon="history"
            title="Belum ada reassessment snapshot"
            description="Selesaikan asesmen mandiri atau tekan Rekam Snapshot Baru untuk menyimpan baseline pertama Anda."
            :actionHref="route('assessment.show')"
            actionLabel="Kerjakan Asesmen Mandiri"
        />
    @endif
</div>
@endsection
