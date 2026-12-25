@extends('layouts.guest')

@section('title', 'Panduan & FAQ - ICL ITATS')

@section('content')
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-10">
    <section class="space-y-4">
        <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">Pusat Bantuan</p>
        <h1 class="heading-hero font-extrabold text-slate-900 dark:text-slate-50">Panduan penggunaan ICL ITATS</h1>
        <p class="text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
            Cari jawaban langsung tentang aturan perhitungan skor, jenis bukti yang diterima reviewer, serta mekanisme reassessment snapshot.
        </p>

        <div class="max-w-xl space-y-2 pt-2">
            <label for="faq-search" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Cari topik bantuan</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                    <x-ui.icon name="search" class="w-5 h-5" />
                </span>
                <input id="faq-search" type="search" placeholder="Ketik kata kunci, misalnya: skill gap, revisi, AI, snapshot..." class="form-input pl-11"/>
            </div>
            <p id="faq-match-count" class="text-xs text-slate-600 dark:text-slate-400" aria-live="polite">6 topik tersedia</p>
        </div>
    </section>

    <section class="space-y-3" aria-label="Daftar pertanyaan yang sering diajukan">
        @foreach([
            ['Bagaimana cara memulai asesmen mandiri?', 'Masuk menggunakan akun mahasiswa, pilih target karier di menu Target Karier, lalu buka Asesmen Mandiri. Nilai setiap butir pada skala 1 sampai 5 sesuai kondisi nyata Anda dan simpan untuk membentuk snapshot awal.', true],
            ['Apa perbedaan bukti Terverifikasi dan Menunggu Review?', 'Bukti berstatus Menunggu Review memberi bonus sementara (+0.5 x relevansi, maksimal +1.0) dengan label provisional. Setelah dosen reviewer memverifikasi bukti, bonus naik menjadi +1.0 x relevansi (maksimal +2.0) dan status kompetensi dapat mencapai Terverifikasi.', false],
            ['Bagaimana jika bukti saya ditandai Perlu Revisi oleh dosen?', 'Buka menu Bukti Kemampuan lalu filter tab Perlu Revisi. Baca catatan umpan balik dosen, klik tombol Perbaiki & Ajukan Ulang untuk memperbarui tautan atau berkas, lalu kirim ulang agar kembali masuk antrean verifikasi.', false],
            ['Bagaimana rumus perhitungan Skill Gap di ICL ITATS?', 'Server menghitung Current Level = min(5.0, Skor Asesmen + Bonus Terverifikasi + Bonus Provisi) lalu Gap = max(0.0, Target Level - Current Level). Urutan prioritas memakai tingkat prioritas kompetensi dan bobot (Rule v1.1).', false],
            ['Apakah AI dapat mengubah skor kompetensi saya secara otomatis?', 'Tidak. Layanan AI hanya menghasilkan draf saran aktivitas belajar dari data kompetensi anonim. Mahasiswa tetap memegang kendali penuh untuk memilih Terima, Edit, atau Tolak, dan izin transmisi konteks AI dapat dimatikan kapan saja di Pengaturan Privasi.', false],
            ['Apakah riwayat penilaian ulang lama akan hilang saat saya memicu snapshot baru?', 'Tidak. Tabel reassessment dan competency snapshot bersifat append-only. Setiap pemicu baru membuat baris snapshot baru yang terhubung ke snapshot sebelumnya sehingga grafik before/after tetap dapat diaudit.', false],
        ] as [$q, $a, $isOpen])
            <details data-faq-item class="surface-card p-5 group" {{ $isOpen ? 'open' : '' }}>
                <summary class="flex items-center justify-between gap-4 font-display font-bold text-sm sm:text-base text-slate-900 dark:text-slate-50 list-none">
                    <span>{{ $q }}</span>
                    <x-ui.icon name="chevron-down" class="w-5 h-5 text-slate-500 shrink-0 transition-transform group-open:rotate-180" />
                </summary>
                <p class="mt-3 pt-3 border-t border-[var(--border-subtle)] text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                    {{ $a }}
                </p>
            </details>
        @endforeach

        <div id="faq-empty-state" class="hidden">
            <x-ui.empty-state
                icon="search"
                title="Tidak ada topik yang cocok"
                description="Coba kata kunci lain seperti asesmen, bukti, revisi, atau kirim pertanyaan langsung melalui halaman Kontak Dukungan."
                :actionHref="route('support')"
                actionLabel="Buka Kontak Dukungan"
            />
        </div>
    </section>

    <section class="surface-card p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Masih mengalami kendala teknis?</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400">Kirim tiket bantuan agar tim pengelola ICL ITATS dapat menindaklanjuti kendala Anda.</p>
        </div>
        <a href="{{ route('support') }}" class="btn-primary shrink-0">Kirim Tiket Bantuan</a>
    </section>
</div>
@endsection
