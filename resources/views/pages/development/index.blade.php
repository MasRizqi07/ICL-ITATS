@extends('layouts.app')

@section('title', 'Rencana Pengembangan Diri - ICL ITATS')

@section('content')
@php
    $totalActivities = $activities->count();
    $completedActivities = $activities->where('status', 'completed')->count();
    $progressPct = $totalActivities > 0 ? round(($completedActivities / $totalActivities) * 100) : 0;
    $topOpenGap = collect($gaps)->first(fn ($g) => $g['gap'] > 0);
@endphp

<div class="space-y-6">
    <x-ui.page-header
        :context="'Target Karier: ' . $career->name"
        title="Rencana Pengembangan Diri"
        subtitle="Susun aktivitas belajar konkret untuk menutup skill gap, tautkan bukti penyelesaian, dan tinjau saran AI secara terkendali."
    >
        <x-slot:actions>
            <form action="{{ route('development-plans.generate') }}" method="POST">
                @csrf
                <button type="submit" class="btn-secondary">Buat Otomatis dari Gap</button>
            </form>
            <button type="button" data-modal-open="add-activity-modal" class="btn-primary">
                <x-ui.icon name="plus" class="w-4 h-4" />
                <span>Tambah Aktivitas</span>
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm flex items-start gap-2.5">
            <x-ui.icon name="alert-circle" class="w-5 h-5 shrink-0 mt-0.5" />
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Progress Summary Bar -->
    <div class="surface-card p-5 space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
            <span class="font-semibold text-slate-800 dark:text-slate-200">Progres Rencana Aksi</span>
            <span class="num-tabular font-semibold text-blue-700 dark:text-blue-400">
                {{ $completedActivities }} dari {{ $totalActivities }} aktivitas selesai ({{ $progressPct }}%)
            </span>
        </div>
        <div class="h-2.5 w-full rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
            <div class="h-full bg-teal-700 dark:bg-teal-400 rounded-full transition-all duration-300" style="width: {{ $progressPct }}%"></div>
        </div>
    </div>

    <!-- Real AI Assistance Panel (Accept / Edit / Reject Lifecycle, Zero Hardcoded Copy) -->
    <section class="ai-surface p-5 sm:p-6 space-y-5">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.status-badge status="ai" label="Dibantu AI" />
                    <span class="text-xs text-slate-600 dark:text-slate-300">
                        {{ auth()->user()->ai_consent ? 'Izin konteks anonim AI: Aktif' : 'Izin AI eksternal dimatikan (menggunakan fallback deterministik lokal)' }}
                    </span>
                </div>
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50 pt-1">Asisten Penyusun Aktivitas Belajar</h2>
                <p class="text-sm text-slate-700 dark:text-slate-300">
                    Hasilkan draf aktivitas dari kompetensi prioritas. Setiap saran berstatus draf dan baru masuk ke rencana kerja setelah Anda memilih Terima atau Edit.
                </p>
            </div>

            <form action="{{ route('development-plans.ai-suggest') }}" method="POST" data-prevent-double-submit class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                @csrf
                <label for="ai-comp-select" class="sr-only">Pilih kompetensi untuk saran AI</label>
                <select id="ai-comp-select" name="competency_id" class="form-input sm:w-56 text-xs">
                    @foreach($competencies as $comp)
                        <option value="{{ $comp->id }}" {{ ($topOpenGap['competency_id'] ?? '') === $comp->id ? 'selected' : '' }}>
                            {{ $comp->name }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="gap" value="{{ $topOpenGap['gap'] ?? 1.5 }}"/>
                <button type="submit" class="btn-primary text-xs whitespace-nowrap">
                    <x-ui.icon name="cpu" class="w-4 h-4" />
                    <span>Buat Draf Saran AI</span>
                </button>
            </form>
        </div>

        @if($aiGenerations->isNotEmpty())
            <div class="space-y-3 pt-2 border-t border-[var(--accent-ai-border)]">
                <h3 class="text-xs font-semibold text-slate-700 dark:text-slate-300">Riwayat Draf Saran AI Terbaru</h3>
                @foreach($aiGenerations as $gen)
                    @php
                        $structured = data_get($gen->input_reference, 'structured', []);
                        $firstAct = data_get($structured, 'recommended_activities.0');
                        $ctxCompName = data_get($gen->input_reference, 'competency_name', 'Kompetensi Target');
                    @endphp
                    <div class="p-4 rounded-xl bg-[var(--bg-surface)] border border-[var(--border-subtle)] space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-slate-900 dark:text-slate-100">
                                Konteks: {{ $ctxCompName }} | Provider: <span class="num-tabular">{{ $gen->provider }} ({{ $gen->model }})</span>
                            </span>
                            <x-ui.status-badge :status="$gen->status === 'generated' ? 'pending' : $gen->status" :label="$gen->status === 'generated' ? 'Menunggu Review Anda' : null" />
                        </div>

                        <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $gen->output_text }}</p>

                        @if($gen->status === 'generated')
                            <div class="pt-2 border-t border-[var(--border-subtle)] space-y-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <form action="{{ route('ai-generations.accept', $gen->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-primary text-xs min-h-10">Terima ke Rencana Aksi</button>
                                    </form>
                                    <form action="{{ route('ai-generations.reject', $gen->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-secondary text-xs min-h-10">Tolak Saran</button>
                                    </form>
                                </div>

                                <details class="text-xs">
                                    <summary class="font-semibold text-blue-700 dark:text-blue-400 hover:underline py-1">Edit sebelum menerima ke rencana aksi</summary>
                                    <form action="{{ route('ai-generations.accept', $gen->id) }}" method="POST" class="mt-3 space-y-3 p-3.5 rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-subtle)]">
                                        @csrf
                                        <div class="space-y-1">
                                            <label for="edit-ai-title-{{ $gen->id }}" class="block font-semibold text-slate-800 dark:text-slate-200">Judul Aktivitas</label>
                                            <input id="edit-ai-title-{{ $gen->id }}" type="text" name="title" required value="{{ $firstAct['title'] ?? 'Tindak Lanjut ' . $ctxCompName }}" class="form-input text-xs"/>
                                        </div>
                                        <div class="space-y-1">
                                            <label for="edit-ai-desc-{{ $gen->id }}" class="block font-semibold text-slate-800 dark:text-slate-200">Deskripsi Langkah</label>
                                            <textarea id="edit-ai-desc-{{ $gen->id }}" name="description" rows="2" required class="form-input text-xs">{{ $firstAct['description'] ?? $gen->output_text }}</textarea>
                                        </div>
                                        <div class="space-y-1">
                                            <label for="edit-ai-ev-{{ $gen->id }}" class="block font-semibold text-slate-800 dark:text-slate-200">Ekspektasi Bukti</label>
                                            <input id="edit-ai-ev-{{ $gen->id }}" type="text" name="expected_evidence" value="{{ $firstAct['expected_evidence'] ?? 'Repositori proyek atau sertifikat' }}" class="form-input text-xs"/>
                                        </div>
                                        <button type="submit" class="btn-primary text-xs min-h-10">Simpan Edit & Terima</button>
                                    </form>
                                </details>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <p class="text-xs text-slate-600 dark:text-slate-400">
            Catatan: Rekomendasi AI bersifat pendukung dan tidak mengubah skor kompetensi. Skor hanya berubah melalui asesmen mandiri dan bukti terverifikasi.
        </p>
    </section>

    <!-- Activities List -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">Daftar Aktivitas Pengembangan</h2>
            <span class="num-tabular text-xs font-semibold text-slate-600 dark:text-slate-400">{{ $totalActivities }} aktivitas</span>
        </div>

        @forelse($activities as $act)
            <article class="surface-card p-5 sm:p-6 space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                    <div class="space-y-2 min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-semibold text-blue-700 dark:text-blue-400">{{ $act->competency->name }}</span>
                            <span class="text-slate-400">|</span>
                            <span class="font-semibold text-slate-600 dark:text-slate-400 uppercase">Prioritas {{ $act->priority }}</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $act->title }}</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $act->description }}</p>

                        <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-600 dark:text-slate-400 pt-1">
                            <span>Target: <strong class="text-slate-900 dark:text-slate-200">{{ $act->target_date ? \Carbon\Carbon::parse($act->target_date)->format('d M Y') : 'Belum ditentukan' }}</strong></span>
                            <span>Ekspektasi bukti: <strong class="text-slate-900 dark:text-slate-200">{{ $act->expected_evidence ?? 'Portofolio atau sertifikat' }}</strong></span>
                        </div>

                        @if($act->evidence->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                                <span class="text-slate-600 dark:text-slate-400">Bukti tertaut:</span>
                                @foreach($act->evidence as $linkedEv)
                                    <span class="px-2 py-0.5 rounded bg-teal-50 dark:bg-teal-950/60 text-teal-800 dark:text-teal-200 font-medium">{{ $linkedEv->title }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if($act->reflection)
                            <div class="p-3 rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-subtle)] text-xs text-slate-700 dark:text-slate-300">
                                <strong>Refleksi:</strong> {{ $act->reflection }}
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-wrap lg:flex-col items-start lg:items-end gap-2 shrink-0">
                        <x-ui.status-badge :status="$act->status" />

                        @if($act->status !== 'completed')
                            <button
                                type="button"
                                data-modal-open="complete-activity-modal"
                                data-modal-action="{{ route('development-plans.activities.update', $act->id) }}"
                                data-modal-title="Selesaikan: {{ $act->title }}"
                                class="btn-primary text-xs min-h-10"
                            >
                                Tandai Selesai
                            </button>
                        @endif

                        <form action="{{ route('development-plans.activities.destroy', $act->id) }}" method="POST" onsubmit="return confirm('Hapus aktivitas ini dari rencana?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-700 dark:text-red-300 hover:underline px-1 py-1">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <x-ui.empty-state
                icon="list-checks"
                title="Belum ada aktivitas pengembangan"
                description="Klik Buat Otomatis dari Gap untuk menyusun aktivitas dari selisih kompetensi Anda, atau tambahkan aktivitas manual."
            >
                <x-slot:action>
                    <button type="button" data-modal-open="add-activity-modal" class="btn-primary">Tambah Aktivitas Pertama</button>
                </x-slot:action>
            </x-ui.empty-state>
        @endforelse
    </section>
</div>

<!-- Add Activity Modal -->
<x-ui.modal id="add-activity-modal" title="Tambah Aktivitas Pengembangan">
    <form action="{{ route('development-plans.activities.store') }}" method="POST" data-prevent-double-submit class="space-y-4">
        @csrf
        <div class="space-y-1.5">
            <label for="modal-competency" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Kompetensi Target</label>
            <select id="modal-competency" name="competency_id" required class="form-input">
                @foreach($competencies as $comp)
                    <option value="{{ $comp->id }}">{{ $comp->name }} ({{ $comp->domain }})</option>
                @endforeach
            </select>
        </div>
        <div class="space-y-1.5">
            <label for="modal-title" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Judul Aktivitas</label>
            <input type="text" id="modal-title" name="title" required placeholder="Contoh: Bangun uji otorisasi API menggunakan PHPUnit" class="form-input"/>
        </div>
        <div class="space-y-1.5">
            <label for="modal-desc" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Langkah Pengerjaan</label>
            <textarea id="modal-desc" name="description" rows="3" required placeholder="Tuliskan langkah belajar dan praktik yang akan diselesaikan..." class="form-input min-h-[96px]"></textarea>
        </div>
        <div class="space-y-1.5">
            <label for="modal-expected" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Ekspektasi Bukti</label>
            <input type="text" id="modal-expected" name="expected_evidence" placeholder="Contoh: Repositori GitHub dengan laporan test hijau" class="form-input"/>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label for="modal-priority" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Prioritas</label>
                <select id="modal-priority" name="priority" class="form-input">
                    <option value="high">Tinggi</option>
                    <option value="medium" selected>Sedang</option>
                    <option value="low">Rendah</option>
                </select>
            </div>
            <div class="space-y-1.5">
                <label for="modal-date" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Target Tanggal</label>
                <input type="date" id="modal-date" name="target_date" class="form-input"/>
            </div>
        </div>
        <div class="flex justify-end gap-2.5 pt-3 border-t border-[var(--border-subtle)]">
            <button type="button" data-modal-close class="btn-secondary">Batal</button>
            <button type="submit" class="btn-primary">Simpan Aktivitas</button>
        </div>
    </form>
</x-ui.modal>

<!-- Complete Activity Modal (Enforces Evidence OR Explicit Reflection/Override Gate) -->
<x-ui.modal id="complete-activity-modal" title="Selesaikan Aktivitas Pengembangan">
    <form action="" method="POST" data-prevent-double-submit class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="status" value="completed"/>

        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            Untuk menandai aktivitas selesai, tautkan minimal satu bukti kemampuan yang sudah diunggah atau tuliskan refleksi penyelesaian secara eksplisit.
        </p>

        @if($userEvidence->isNotEmpty())
            <fieldset class="space-y-1.5">
                <legend class="text-sm font-semibold text-slate-800 dark:text-slate-200">Tautkan Bukti Kemampuan (opsional jika mengisi refleksi)</legend>
                <div class="space-y-1.5 max-h-36 overflow-y-auto p-3 rounded-lg bg-[var(--bg-canvas)] border border-[var(--border-subtle)]">
                    @foreach($userEvidence as $ev)
                        <label class="flex items-center gap-2.5 text-xs text-slate-800 dark:text-slate-200">
                            <input type="checkbox" name="evidence_ids[]" value="{{ $ev->id }}" class="w-4 h-4 rounded border-slate-400 text-blue-700"/>
                            <span class="truncate">{{ $ev->title }} ({{ $ev->validation_status }})</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endif

        <div class="space-y-1.5">
            <label for="complete-reflection" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Refleksi Belajar / Alasan Penyelesaian</label>
            <textarea id="complete-reflection" name="reflection" rows="3" placeholder="Tuliskan apa yang sudah dipelajari, hasil implementasi, atau alasan jika belum melampirkan bukti baru..." class="form-input min-h-[96px]"></textarea>
        </div>

        <div class="flex justify-end gap-2.5 pt-3 border-t border-[var(--border-subtle)]">
            <button type="button" data-modal-close class="btn-secondary">Batal</button>
            <button type="submit" class="btn-primary">Konfirmasi Selesai</button>
        </div>
    </form>
</x-ui.modal>
@endsection
