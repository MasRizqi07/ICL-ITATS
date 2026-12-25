@extends('layouts.app')

@section('title', 'Penilaian Bukti Mahasiswa - ICL ITATS')

@section('content')
<div class="max-w-5xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
        <a href="{{ route('reviewer.index') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Portal Penilaian</a>
        <x-ui.icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $evidence->title }}</span>
    </nav>

    <x-ui.page-header
        :context="'Pengaju: ' . $evidence->user->name . ' (' . ($evidence->user->program ?? 'ITATS') . ')'"
        :title="$evidence->title"
        :subtitle="'Jenis bukti: ' . strtoupper($evidence->type) . ' | Diserahkan ' . $evidence->created_at->format('d M Y, H:i')"
    >
        <x-slot:actions>
            <x-ui.status-badge :status="$evidence->validation_status" />
            <a href="{{ route('reviewer.students.show', $evidence->user_id) }}" class="btn-secondary text-xs">Profil Progres Mahasiswa</a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 space-y-5">
            <section class="surface-card p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Artefak & Deskripsi Kontribusi</h2>
                <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $evidence->description }}</p>

                <div class="flex flex-wrap gap-2">
                    @foreach($evidence->competencies as $comp)
                        <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-[var(--bg-elevated)] text-slate-800 dark:text-slate-200">{{ $comp->name }}</span>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-[var(--border-subtle)] flex flex-wrap gap-3">
                    @if($evidence->source_url)
                        <a href="{{ $evidence->source_url }}" target="_blank" rel="noopener noreferrer" class="btn-secondary text-xs">
                            <x-ui.icon name="external-link" class="w-4 h-4" />
                            <span>Buka Tautan Portofolio</span>
                        </a>
                    @endif
                    @if($evidence->storage_key)
                        <a href="{{ route('evidence.download', $evidence->id) }}" class="btn-secondary text-xs">
                            <x-ui.icon name="download" class="w-4 h-4" />
                            <span>Unduh Berkas Bukti</span>
                        </a>
                    @endif
                </div>
            </section>

            @if($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('reviewer.evidence.review', $evidence->id) }}" method="POST" data-prevent-double-submit class="surface-card p-6 space-y-5">
                @csrf
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Keputusan Verifikasi Otoritatif</h2>

                <fieldset class="space-y-2.5">
                    <legend class="text-sm font-semibold text-slate-800 dark:text-slate-200">Status Validasi</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="p-4 rounded-xl border border-[var(--border-strong)] flex items-start gap-3 has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50/70 dark:has-[:checked]:border-teal-400 dark:has-[:checked]:bg-teal-950/40">
                            <input type="radio" name="validation_status" value="verified" {{ old('validation_status', $evidence->validation_status === 'needs_revision' ? 'needs_revision' : 'verified') === 'verified' ? 'checked' : '' }} class="mt-1 w-4 h-4 text-teal-700"/>
                            <span class="space-y-0.5">
                                <strong class="text-sm font-bold text-slate-900 dark:text-slate-50 block">Terverifikasi</strong>
                                <span class="text-xs text-slate-600 dark:text-slate-400 block">Bukti sah dan meningkatkan skor terverifikasi (+1.0).</span>
                            </span>
                        </label>
                        <label class="p-4 rounded-xl border border-[var(--border-strong)] flex items-start gap-3 has-[:checked]:border-red-700 has-[:checked]:bg-red-50/70 dark:has-[:checked]:border-red-400 dark:has-[:checked]:bg-red-950/40">
                            <input type="radio" name="validation_status" value="needs_revision" {{ old('validation_status', $evidence->validation_status) === 'needs_revision' ? 'checked' : '' }} class="mt-1 w-4 h-4 text-red-700"/>
                            <span class="space-y-0.5">
                                <strong class="text-sm font-bold text-slate-900 dark:text-slate-50 block">Perlu Revisi</strong>
                                <span class="text-xs text-slate-600 dark:text-slate-400 block">Bukti belum memadai atau tautan tidak dapat diverifikasi.</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <div class="space-y-1.5">
                    <label for="reviewer_note" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Umpan Balik & Catatan Penilaian</label>
                    <textarea id="reviewer_note" name="reviewer_note" rows="4" required placeholder="Tuliskan catatan spesifik mengenai kualitas bukti atau langkah perbaikan yang perlu dilakukan mahasiswa..." class="form-input min-h-[110px]">{{ old('reviewer_note', $evidence->reviewer_note) }}</textarea>
                </div>

                <div class="pt-3 border-t border-[var(--border-subtle)] flex flex-col sm:flex-row justify-between gap-3">
                    <a href="{{ route('reviewer.index') }}" class="btn-secondary">Kembali ke Antrean</a>
                    <button type="submit" class="btn-primary">Simpan Keputusan & Perbarui Snapshot</button>
                </div>
            </form>
        </div>

        <aside class="lg:col-span-5 space-y-5">
            <div class="surface-card p-5 space-y-4">
                <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">Konteks Karier Mahasiswa</h2>
                @if($studentCareer)
                    <p class="text-xs text-slate-600 dark:text-slate-400">Target Karier: <strong class="text-slate-900 dark:text-slate-100">{{ $studentCareer->name }}</strong></p>
                    <div class="space-y-3">
                        @foreach($studentGaps as $g)
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-medium text-slate-800 dark:text-slate-200 truncate pr-2">{{ $g['name'] }}</span>
                                    <span class="num-tabular text-slate-600 dark:text-slate-400 shrink-0">{{ number_format($g['current_level'], 1) }}/{{ number_format($g['required_level'], 1) }}</span>
                                </div>
                                <div class="h-1.5 w-full rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full bg-blue-700 dark:bg-blue-400" style="width: {{ min(100, ($g['current_level'] / 5) * 100) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-600 dark:text-slate-400">Mahasiswa belum menetapkan target karier aktif.</p>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
