@extends('layouts.app')

@section('title', 'Manajemen Data Karier - Admin ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        context="Kurikulum & Standar Profesi"
        title="Manajemen Profil Karier"
        subtitle="Tambah, sunting, publikasikan, arsipkan, dan petakan standar kompetensi untuk setiap profil karier."
    >
        <x-slot:actions>
            <button type="button" data-modal-open="add-career-modal" class="btn-primary">
                <x-ui.icon name="plus" class="w-4 h-4" />
                <span>Tambah Karier Baru</span>
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="space-y-4">
        @foreach($careers as $career)
            <article class="surface-card p-5 sm:p-6 space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                    <div class="space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.status-badge :status="$career->status" />
                            <span class="num-tabular text-xs font-semibold text-slate-600 dark:text-slate-400">v{{ $career->version }}.0 | {{ $career->slug }}</span>
                        </div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-slate-50">{{ $career->name }}</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300">{{ $career->description }}</p>
                        <p class="text-xs text-slate-600 dark:text-slate-400">
                            <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ $career->competencies_count }}</strong> kompetensi terpetakan |
                            <strong class="num-tabular text-slate-900 dark:text-slate-100">{{ $career->assessments_count }}</strong> instrumen asesmen
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('admin.careers.mappings', $career->id) }}" class="btn-secondary text-xs min-h-10">Pemetaan Kompetensi</a>
                        <a href="{{ route('admin.careers.assessments', $career->id) }}" class="btn-secondary text-xs min-h-10">Butir Asesmen</a>
                    </div>
                </div>

                <details class="pt-3 border-t border-[var(--border-subtle)] text-xs">
                    <summary class="font-semibold text-blue-700 dark:text-blue-400 hover:underline py-1">Sunting profil karier, status publikasi, atau naikkan versi</summary>
                    <form action="{{ route('admin.careers.update', $career->id) }}" method="POST" class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)]">
                        @csrf
                        @method('PUT')
                        <div class="space-y-1">
                            <label for="edit-name-{{ $career->id }}" class="block font-semibold text-slate-800 dark:text-slate-200">Nama Karier</label>
                            <input id="edit-name-{{ $career->id }}" type="text" name="name" required value="{{ $career->name }}" class="form-input text-xs"/>
                        </div>
                        <div class="space-y-1">
                            <label for="edit-status-{{ $career->id }}" class="block font-semibold text-slate-800 dark:text-slate-200">Status Publikasi</label>
                            <select id="edit-status-{{ $career->id }}" name="status" class="form-input text-xs">
                                <option value="published" {{ $career->status === 'published' ? 'selected' : '' }}>Published (Dapat dipilih mahasiswa)</option>
                                <option value="draft" {{ $career->status === 'draft' ? 'selected' : '' }}>Draft (Tersembunyi dari mahasiswa)</option>
                                <option value="archived" {{ $career->status === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <label for="edit-desc-{{ $career->id }}" class="block font-semibold text-slate-800 dark:text-slate-200">Deskripsi</label>
                            <textarea id="edit-desc-{{ $career->id }}" name="description" rows="2" required class="form-input text-xs">{{ $career->description }}</textarea>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <label for="edit-notes-{{ $career->id }}" class="block font-semibold text-slate-800 dark:text-slate-200">Catatan Sumber Kurikulum</label>
                            <input id="edit-notes-{{ $career->id }}" type="text" name="source_notes" value="{{ $career->source_notes }}" class="form-input text-xs"/>
                        </div>
                        <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 text-slate-700 dark:text-slate-300">
                                <input type="checkbox" name="bump_version" value="1" class="w-4 h-4 rounded border-slate-400 text-blue-700"/>
                                <span>Naikkan versi kurikulum ke v{{ $career->version + 1 }}.0</span>
                            </label>
                            <button type="submit" class="btn-primary text-xs min-h-10">Simpan Perubahan</button>
                        </div>
                    </form>
                </details>
            </article>
        @endforeach
    </div>
</div>

<x-ui.modal id="add-career-modal" title="Tambah Profil Karier Baru">
    <form action="{{ route('admin.careers.store') }}" method="POST" data-prevent-double-submit class="space-y-4">
        @csrf
        <div class="space-y-1.5">
            <label for="career-name" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Nama Karier</label>
            <input type="text" id="career-name" name="name" required placeholder="Contoh: Cloud Solutions Architect" class="form-input"/>
        </div>
        <div class="space-y-1.5">
            <label for="career-status" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Status Publikasi</label>
            <select id="career-status" name="status" class="form-input">
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="archived">Archived</option>
            </select>
        </div>
        <div class="space-y-1.5">
            <label for="career-desc" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Deskripsi Standar Profesi</label>
            <textarea id="career-desc" name="description" rows="3" required placeholder="Jelaskan tanggung jawab dan ruang lingkup profesi ini..." class="form-input min-h-[96px]"></textarea>
        </div>
        <div class="space-y-1.5">
            <label for="career-source" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Catatan Sumber Referensi</label>
            <input type="text" id="career-source" name="source_notes" placeholder="Contoh: SKKNI / Standar Kurikulum Prodi 2026" class="form-input"/>
        </div>
        <div class="flex justify-end gap-2.5 pt-3 border-t border-[var(--border-subtle)]">
            <button type="button" data-modal-close class="btn-secondary">Batal</button>
            <button type="submit" class="btn-primary">Simpan Karier</button>
        </div>
    </form>
</x-ui.modal>
@endsection
