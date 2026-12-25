@extends('layouts.app')

@section('title', 'Kurikulum Kompetensi - Admin ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        context="Kamus Standar Kompetensi"
        title="Manajemen Kurikulum Kompetensi"
        subtitle="Kelola indikator kemampuan teknis, tooling, soft-skill, dan manajemen yang dapat ditautkan ke berbagai profil karier."
    >
        <x-slot:actions>
            <button type="button" data-modal-open="add-competency-modal" class="btn-primary">
                <x-ui.icon name="plus" class="w-4 h-4" />
                <span>Tambah Kompetensi</span>
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="space-y-4">
        @foreach($competencies as $comp)
            <article class="surface-card p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <span class="text-xs font-semibold text-blue-700 dark:text-blue-400">{{ $comp->domain }} | {{ $comp->careers_count }} karier</span>
                        <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $comp->name }}</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300">{{ $comp->description }}</p>
                    </div>
                    <form action="{{ route('admin.competencies.destroy', $comp->id) }}" method="POST" onsubmit="return confirm('Hapus kompetensi ini dari kamus?')" class="shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-700 dark:text-red-300 hover:underline">Hapus</button>
                    </form>
                </div>

                <details class="pt-2 border-t border-[var(--border-subtle)] text-xs">
                    <summary class="font-semibold text-blue-700 dark:text-blue-400 hover:underline py-1">Sunting kompetensi</summary>
                    <form action="{{ route('admin.competencies.update', $comp->id) }}" method="POST" class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)]">
                        @csrf
                        @method('PUT')
                        <div class="space-y-1">
                            <label for="c-name-{{ $comp->id }}" class="block font-semibold">Nama Kompetensi</label>
                            <input id="c-name-{{ $comp->id }}" type="text" name="name" required value="{{ $comp->name }}" class="form-input text-xs"/>
                        </div>
                        <div class="space-y-1">
                            <label for="c-dom-{{ $comp->id }}" class="block font-semibold">Domain</label>
                            <select id="c-dom-{{ $comp->id }}" name="domain" class="form-input text-xs">
                                @foreach(['Technical', 'SoftSkill', 'Management', 'Tooling'] as $d)
                                    <option value="{{ $d }}" {{ $comp->domain === $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <label for="c-desc-{{ $comp->id }}" class="block font-semibold">Deskripsi</label>
                            <textarea id="c-desc-{{ $comp->id }}" name="description" rows="2" required class="form-input text-xs">{{ $comp->description }}</textarea>
                        </div>
                        <div class="sm:col-span-2 flex justify-end">
                            <button type="submit" class="btn-primary text-xs min-h-10">Simpan</button>
                        </div>
                    </form>
                </details>
            </article>
        @endforeach
    </div>
</div>

<x-ui.modal id="add-competency-modal" title="Tambah Kompetensi Kurikulum">
    <form action="{{ route('admin.competencies.store') }}" method="POST" data-prevent-double-submit class="space-y-4">
        @csrf
        <div class="space-y-1.5">
            <label for="comp-name" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Nama Kompetensi</label>
            <input type="text" id="comp-name" name="name" required placeholder="Contoh: Automated Software Testing" class="form-input"/>
        </div>
        <div class="space-y-1.5">
            <label for="comp-domain" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Domain</label>
            <select id="comp-domain" name="domain" class="form-input">
                <option value="Technical">Technical</option>
                <option value="Tooling">Tooling</option>
                <option value="Management">Management</option>
                <option value="SoftSkill">SoftSkill</option>
            </select>
        </div>
        <div class="space-y-1.5">
            <label for="comp-desc" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Deskripsi Indikator</label>
            <textarea id="comp-desc" name="description" rows="3" required placeholder="Jelaskan indikator capaian kompetensi ini..." class="form-input min-h-[96px]"></textarea>
        </div>
        <div class="flex justify-end gap-2.5 pt-3 border-t border-[var(--border-subtle)]">
            <button type="button" data-modal-close class="btn-secondary">Batal</button>
            <button type="submit" class="btn-primary">Simpan Kompetensi</button>
        </div>
    </form>
</x-ui.modal>
@endsection
