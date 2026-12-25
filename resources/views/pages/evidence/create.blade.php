@extends('layouts.app')

@section('title', 'Tambah Bukti Kemampuan - ICL ITATS')

@section('content')
<div class="max-w-3xl space-y-6">
    <x-ui.page-header
        context="Pengajuan Portofolio Mahasiswa"
        title="Unggah Bukti Kemampuan"
        subtitle="Sertakan minimal satu tautan URL yang dapat diakses atau berkas pendukung (PDF/JPG/PNG/ZIP, maksimal 10MB) agar dosen reviewer dapat memverifikasi."
    />

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm flex items-start gap-2.5">
            <x-ui.icon name="alert-circle" class="w-5 h-5 shrink-0 mt-0.5" />
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('evidence.store') }}" method="POST" enctype="multipart/form-data" data-prevent-double-submit class="surface-card p-6 sm:p-8 space-y-5">
        @csrf

        <div class="space-y-1.5">
            <label for="title" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Judul Bukti Kemampuan</label>
            <input type="text" id="title" name="title" required value="{{ old('title') }}" placeholder="Contoh: Proyek REST API Manajemen Inventaris Kampus" class="form-input"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="type" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Jenis Bukti</label>
                <select id="type" name="type" required class="form-input">
                    <option value="project" {{ old('type') === 'project' ? 'selected' : '' }}>Proyek Perangkat Lunak</option>
                    <option value="certificate" {{ old('type') === 'certificate' ? 'selected' : '' }}>Sertifikat Kompetensi</option>
                    <option value="portfolio" {{ old('type') === 'portfolio' ? 'selected' : '' }}>Portofolio Desain / Sistem</option>
                    <option value="test" {{ old('type') === 'test' ? 'selected' : '' }}>Hasil Ujian / Evaluasi</option>
                    <option value="reflection" {{ old('type') === 'reflection' ? 'selected' : '' }}>Refleksi Belajar Mandiri</option>
                    <option value="other" {{ old('type') === 'other' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="obtained_at" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Tanggal Diperoleh</label>
                <input type="date" id="obtained_at" name="obtained_at" value="{{ old('obtained_at', date('Y-m-d')) }}" class="form-input"/>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="source_url" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Tautan Repositori / Sertifikat (URL)</label>
                <input type="url" id="source_url" name="source_url" value="{{ old('source_url') }}" placeholder="https://github.com/username/proyek" class="form-input"/>
            </div>

            <div class="space-y-1.5">
                <label for="evidence_file" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Berkas Privat (PDF/Gambar/ZIP, maks 10MB)</label>
                <input type="file" id="evidence_file" name="evidence_file" accept=".pdf,.jpg,.jpeg,.png,.zip" class="form-input py-2"/>
            </div>
        </div>

        <fieldset class="space-y-2">
            <legend class="text-sm font-semibold text-slate-800 dark:text-slate-200">Kompetensi yang Didukung (pilih minimal satu)</legend>
            @php
                $checkedIds = old('competency_ids', $preselectedCompetency !== '' ? [$preselectedCompetency] : []);
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-3.5 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] max-h-56 overflow-y-auto custom-scrollbar">
                @foreach($competencies as $comp)
                    <label class="flex items-start gap-2.5 p-2 rounded-lg text-sm text-slate-800 dark:text-slate-200 hover:bg-[var(--bg-surface)]">
                        <input type="checkbox" name="competency_ids[]" value="{{ $comp->id }}" {{ in_array($comp->id, (array) $checkedIds, true) ? 'checked' : '' }} class="mt-0.5 w-4 h-4 rounded border-slate-400 text-blue-700"/>
                        <span>
                            <strong class="font-medium block">{{ $comp->name }}</strong>
                            <span class="text-xs text-slate-600 dark:text-slate-400">{{ $comp->domain }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="space-y-1.5">
            <label for="description" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Penjelasan Kontribusi Teknis</label>
            <textarea id="description" name="description" rows="4" required placeholder="Jelaskan peran spesifik Anda, fitur yang dibangun, teknologi, dan hasil pengujiannya..." class="form-input min-h-[110px]">{{ old('description') }}</textarea>
        </div>

        <div class="pt-3 border-t border-[var(--border-subtle)] flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <a href="{{ route('evidence.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan & Ajukan Verifikasi</button>
        </div>
    </form>
</div>
@endsection
