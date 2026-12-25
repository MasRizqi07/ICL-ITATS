@extends('layouts.app')

@section('title', 'Perbaiki Bukti Kemampuan - ICL ITATS')

@section('content')
<div class="max-w-3xl space-y-6">
    <x-ui.page-header
        context="Revisi & Pengajuan Ulang"
        :title="'Perbaiki Bukti: ' . $evidence->title"
        subtitle="Setelah Anda menyimpan pembaruan, status bukti otomatis berubah menjadi Menunggu Review untuk ditinjau kembali oleh dosen."
    />

    @if($evidence->reviewer_note)
        <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-300 dark:border-amber-800 text-amber-950 dark:text-amber-200 text-sm space-y-1">
            <strong class="block">Catatan Dosen Reviewer Sebelumnya:</strong>
            <p>{{ $evidence->reviewer_note }}</p>
        </div>
    @endif

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('evidence.update', $evidence->id) }}" method="POST" enctype="multipart/form-data" data-prevent-double-submit class="surface-card p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div class="space-y-1.5">
            <label for="title" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Judul Bukti</label>
            <input type="text" id="title" name="title" required value="{{ old('title', $evidence->title) }}" class="form-input"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="type" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Jenis Bukti</label>
                <select id="type" name="type" required class="form-input">
                    @foreach(['project' => 'Proyek Perangkat Lunak', 'certificate' => 'Sertifikat Kompetensi', 'portfolio' => 'Portofolio Desain / Sistem', 'test' => 'Hasil Ujian / Evaluasi', 'reflection' => 'Refleksi Belajar Mandiri', 'other' => 'Lainnya'] as $val => $lbl)
                        <option value="{{ $val }}" {{ old('type', $evidence->type) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="obtained_at" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Tanggal Diperoleh</label>
                <input type="date" id="obtained_at" name="obtained_at" value="{{ old('obtained_at', $evidence->obtained_at) }}" class="form-input"/>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="source_url" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Tautan URL</label>
                <input type="url" id="source_url" name="source_url" value="{{ old('source_url', $evidence->source_url) }}" class="form-input"/>
            </div>
            <div class="space-y-1.5">
                <label for="evidence_file" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Ganti Berkas (opsional)</label>
                <input type="file" id="evidence_file" name="evidence_file" accept=".pdf,.jpg,.jpeg,.png,.zip" class="form-input py-2"/>
                @if($evidence->storage_key)
                    <p class="text-xs text-slate-600 dark:text-slate-400">Berkas sebelumnya tersimpan dan akan tetap dipakai jika tidak diganti.</p>
                @endif
            </div>
        </div>

        <fieldset class="space-y-2">
            <legend class="text-sm font-semibold text-slate-800 dark:text-slate-200">Kompetensi Terhubung</legend>
            @php $checkedIds = old('competency_ids', $selectedCompetencies); @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-3.5 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] max-h-56 overflow-y-auto custom-scrollbar">
                @foreach($competencies as $comp)
                    <label class="flex items-start gap-2.5 p-2 rounded-lg text-sm text-slate-800 dark:text-slate-200 hover:bg-[var(--bg-surface)]">
                        <input type="checkbox" name="competency_ids[]" value="{{ $comp->id }}" {{ in_array($comp->id, (array) $checkedIds, true) ? 'checked' : '' }} class="mt-0.5 w-4 h-4 rounded border-slate-400 text-blue-700"/>
                        <span>{{ $comp->name }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="space-y-1.5">
            <label for="description" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Deskripsi & Penjelasan Revisi</label>
            <textarea id="description" name="description" rows="4" required class="form-input min-h-[110px]">{{ old('description', $evidence->description) }}</textarea>
        </div>

        <div class="pt-3 border-t border-[var(--border-subtle)] flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <a href="{{ route('evidence.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Revisi & Ajukan Ulang</button>
        </div>
    </form>
</div>
@endsection
