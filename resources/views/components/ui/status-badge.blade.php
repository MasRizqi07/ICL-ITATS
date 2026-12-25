@props([
    'status' => 'belum_dinilai',
    'label' => null,
])

@php
$map = [
    'terverifikasi' => [
        'text' => 'Terverifikasi',
        'icon' => 'shield-check',
        'cls' => 'bg-teal-50 text-teal-800 border-teal-200 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800',
    ],
    'verified' => [
        'text' => 'Terverifikasi',
        'icon' => 'shield-check',
        'cls' => 'bg-teal-50 text-teal-800 border-teal-200 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800',
    ],
    'memenuhi' => [
        'text' => 'Memenuhi',
        'icon' => 'check-circle',
        'cls' => 'bg-blue-50 text-blue-800 border-blue-200 dark:bg-blue-950/60 dark:text-blue-200 dark:border-blue-800',
    ],
    'published' => [
        'text' => 'Published',
        'icon' => 'check-circle',
        'cls' => 'bg-teal-50 text-teal-800 border-teal-200 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800',
    ],
    'completed' => [
        'text' => 'Selesai',
        'icon' => 'check-circle',
        'cls' => 'bg-teal-50 text-teal-800 border-teal-200 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800',
    ],
    'resolved' => [
        'text' => 'Selesai',
        'icon' => 'check-circle',
        'cls' => 'bg-teal-50 text-teal-800 border-teal-200 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800',
    ],
    'accepted' => [
        'text' => 'Diterima',
        'icon' => 'check-circle',
        'cls' => 'bg-teal-50 text-teal-800 border-teal-200 dark:bg-teal-950/60 dark:text-teal-200 dark:border-teal-800',
    ],
    'edited' => [
        'text' => 'Diedit & Diterima',
        'icon' => 'edit',
        'cls' => 'bg-blue-50 text-blue-800 border-blue-200 dark:bg-blue-950/60 dark:text-blue-200 dark:border-blue-800',
    ],
    'perlu_ditingkatkan' => [
        'text' => 'Perlu ditingkatkan',
        'icon' => 'alert-circle',
        'cls' => 'bg-amber-50 text-amber-900 border-amber-300 dark:bg-amber-950/60 dark:text-amber-200 dark:border-amber-800',
    ],
    'pending' => [
        'text' => 'Menunggu review',
        'icon' => 'clock',
        'cls' => 'bg-amber-50 text-amber-900 border-amber-300 dark:bg-amber-950/60 dark:text-amber-200 dark:border-amber-800',
    ],
    'in_progress' => [
        'text' => 'Berjalan',
        'icon' => 'clock',
        'cls' => 'bg-amber-50 text-amber-900 border-amber-300 dark:bg-amber-950/60 dark:text-amber-200 dark:border-amber-800',
    ],
    'open' => [
        'text' => 'Terbuka',
        'icon' => 'alert-circle',
        'cls' => 'bg-amber-50 text-amber-900 border-amber-300 dark:bg-amber-950/60 dark:text-amber-200 dark:border-amber-800',
    ],
    'needs_revision' => [
        'text' => 'Perlu revisi',
        'icon' => 'alert-circle',
        'cls' => 'bg-red-50 text-red-800 border-red-200 dark:bg-red-950/60 dark:text-red-200 dark:border-red-800',
    ],
    'blocked' => [
        'text' => 'Terhambat',
        'icon' => 'alert-circle',
        'cls' => 'bg-red-50 text-red-800 border-red-200 dark:bg-red-950/60 dark:text-red-200 dark:border-red-800',
    ],
    'rejected' => [
        'text' => 'Ditolak',
        'icon' => 'x',
        'cls' => 'bg-red-50 text-red-800 border-red-200 dark:bg-red-950/60 dark:text-red-200 dark:border-red-800',
    ],
    'ai' => [
        'text' => 'Dibantu AI',
        'icon' => 'cpu',
        'cls' => 'bg-violet-50 text-violet-800 border-violet-200 dark:bg-violet-950/60 dark:text-violet-200 dark:border-violet-800',
    ],
    'draft' => [
        'text' => 'Draft',
        'icon' => 'edit',
        'cls' => 'bg-slate-100 text-slate-700 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700',
    ],
    'archived' => [
        'text' => 'Diarsipkan',
        'icon' => 'folder',
        'cls' => 'bg-slate-100 text-slate-700 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700',
    ],
    'not_started' => [
        'text' => 'Belum dimulai',
        'icon' => 'clock',
        'cls' => 'bg-slate-100 text-slate-700 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700',
    ],
    'belum_dinilai' => [
        'text' => 'Belum dinilai',
        'icon' => 'info',
        'cls' => 'bg-slate-100 text-slate-700 border-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:border-slate-700',
    ],
];

$item = $map[$status] ?? $map['belum_dinilai'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border whitespace-nowrap ' . $item['cls']]) }}>
    <x-ui.icon :name="$item['icon']" class="w-3.5 h-3.5" />
    <span>{{ $label ?? $item['text'] }}</span>
</span>
