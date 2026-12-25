@props([
    'current' => 0,
    'verified' => null,
    'required' => 4.0,
    'max' => 5.0,
])

@php
$maxVal = max(1, (float) $max);
$currPct = min(100, max(0, ((float) $current / $maxVal) * 100));
$verifiedVal = $verified !== null ? (float) $verified : (float) $current;
$verifiedPct = min($currPct, max(0, ($verifiedVal / $maxVal) * 100));
$reqPct = min(100, max(0, ((float) $required / $maxVal) * 100));
$gap = max(0, round((float) $required - (float) $current, 2));
@endphp

<div class="space-y-1.5">
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-3 text-slate-700 dark:text-slate-300">
            <span>Saat ini: <strong class="num-tabular text-blue-700 dark:text-blue-400">{{ number_format((float) $current, 1) }}</strong> / {{ number_format($maxVal, 1) }}</span>
            @if($verified !== null && $current > $verified)
                <span class="text-slate-500 dark:text-slate-400">(Terverifikasi: <span class="num-tabular">{{ number_format($verifiedVal, 1) }}</span>)</span>
            @endif
        </div>
        <div class="flex items-center gap-2">
            <span class="text-slate-600 dark:text-slate-400">Target: <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ number_format((float) $required, 1) }}</strong></span>
            @if($gap > 0)
                <span class="num-tabular px-1.5 py-0.5 rounded bg-amber-100 text-amber-900 dark:bg-amber-950/70 dark:text-amber-200 font-semibold">-{{ number_format($gap, 1) }}</span>
            @else
                <span class="num-tabular px-1.5 py-0.5 rounded bg-teal-100 text-teal-900 dark:bg-teal-950/70 dark:text-teal-200 font-semibold">0.0</span>
            @endif
        </div>
    </div>

    <div class="relative h-2.5 w-full rounded-full bg-slate-200 dark:bg-slate-800 overflow-visible" role="progressbar" aria-valuenow="{{ number_format((float) $current, 1) }}" aria-valuemin="0" aria-valuemax="{{ number_format($maxVal, 1) }}">
        <!-- Provisional total bar -->
        @if($currPct > $verifiedPct)
            <div class="absolute inset-y-0 left-0 rounded-full bg-blue-300 dark:bg-blue-700/80" style="width: {{ $currPct }}%"></div>
        @endif
        <!-- Verified solid bar -->
        <div class="absolute inset-y-0 left-0 rounded-full {{ $gap <= 0 ? 'bg-teal-700 dark:bg-teal-400' : 'bg-blue-700 dark:bg-blue-400' }}" style="width: {{ $verifiedPct }}%"></div>
        <!-- Server-authoritative required level pin -->
        <div class="absolute -top-1 -bottom-1 w-0.5 bg-slate-900 dark:bg-white rounded-full" style="left: {{ $reqPct }}%" title="Target minimum: {{ number_format((float) $required, 1) }}"></div>
    </div>
</div>
