@extends('layouts.app')

@section('title', 'Instrumen Asesmen: ' . $career->name . ' - Admin ICL ITATS')

@section('content')
<div class="max-w-4xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
        <a href="{{ route('admin.careers') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Manajemen Karier</a>
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $career->name }}</span>
    </nav>

    <x-ui.page-header
        :context="'Instrumen ' . $assessment->version"
        :title="'Butir Asesmen: ' . $career->name"
        subtitle="Kelola pertanyaan evaluasi mandiri skala 1 sampai 5 untuk setiap kompetensi pada karier ini."
    />

    <form action="{{ route('admin.careers.assessments.store', $career->id) }}" method="POST" data-prevent-double-submit class="surface-card p-6 space-y-4">
        @csrf
        <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Tambah atau Perbarui Butir Pertanyaan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2 space-y-1.5">
                <label for="item-comp" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Kompetensi</label>
                <select id="item-comp" name="competency_id" required class="form-input">
                    @foreach($competencies as $comp)
                        <option value="{{ $comp->id }}">{{ $comp->name }} ({{ $comp->domain }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="item-max" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Skor Maksimal</label>
                <input id="item-max" type="number" step="0.5" min="1" max="5" name="max_score" value="5.0" required class="form-input num-tabular"/>
            </div>
        </div>

        <div class="space-y-1.5">
            <label for="item-prompt" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Teks Pertanyaan Asesmen</label>
            <textarea id="item-prompt" name="prompt" rows="3" required placeholder="Contoh: Sejauh mana kemampuan Anda dalam merancang skema relasional dan transaksi ACID?" class="form-input min-h-[96px]"></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Simpan Butir Asesmen</button>
        </div>
    </form>

    <section class="surface-card p-6 space-y-4">
        <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Daftar Butir Aktif ({{ $assessment->items->count() }})</h2>
        @forelse($assessment->items as $idx => $item)
            <div class="p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div class="space-y-1">
                    <span class="num-tabular text-xs font-semibold text-blue-700 dark:text-blue-400">Butir #{{ $idx + 1 }} | {{ $item->competency?->name }}</span>
                    <p class="text-sm text-slate-800 dark:text-slate-200">{{ $item->prompt }}</p>
                </div>
                <form action="{{ route('admin.careers.assessments.destroy', [$career->id, $item->id]) }}" method="POST" onsubmit="return confirm('Hapus butir asesmen ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-700 dark:text-red-300 hover:underline shrink-0">Hapus</button>
                </form>
            </div>
        @empty
            <p class="text-sm text-slate-600 dark:text-slate-400">Belum ada butir asesmen yang ditambahkan.</p>
        @endforelse
    </section>
</div>
@endsection
