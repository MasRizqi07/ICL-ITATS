@extends('layouts.guest')

@section('title', 'Alur Platform - ICL ITATS')

@section('content')
<div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-12">
    <section class="max-w-3xl space-y-3">
        <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">Siklus Pengembangan Karier</p>
        <h1 class="heading-hero font-extrabold text-slate-900 dark:text-slate-50">
            Alur kerja dari penetapan target karier sampai reassessment snapshot.
        </h1>
        <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Setiap tahap menghasilkan artefak data yang saling terhubung sehingga perkembangan kemampuan mahasiswa dapat ditelusuri sebelum dan sesudah belajar.
        </p>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach([
            ['1', 'Pilih Target Karier', 'Mahasiswa memilih satu profil karier terpublikasi dari katalog. Setiap karier memiliki daftar kompetensi wajib dan bobot prioritas.', 'Karier Aktif'],
            ['2', 'Tinjau Peta Kompetensi', 'Sistem menampilkan standar level minimum (skala 1 sampai 5) beserta deskripsi indikator pada setiap domain kompetensi.', 'Peta Standar'],
            ['3', 'Asesmen & Unggah Bukti', 'Mahasiswa mengisi penilaian mandiri dan mengunggah tautan repositori, sertifikat, atau dokumen proyek pribadi.', 'Bukti & Asesmen'],
            ['4', 'Kalkulasi Skill Gap', 'Server menghitung skor saat ini dan selisih terhadap target menggunakan Scoring Engine v1.1 beserta penjelasan rinci.', 'Laporan Gap'],
            ['5', 'Rencana Aksi & Review Dosen', 'Mahasiswa menjalankan aktivitas belajar (manual atau dibantu saran AI) sementara dosen memverifikasi keabsahan bukti.', 'Status Verifikasi'],
            ['6', 'Reassessment Snapshot', 'Sistem menyimpan snapshot permanen (append-only) dan membandingkan delta skor terhadap snapshot sebelumnya.', 'Riwayat Progres'],
        ] as [$step, $title, $desc, $output])
            <div class="surface-card p-6 flex flex-col justify-between gap-4">
                <div class="space-y-2.5">
                    <span class="num-tabular inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-700 dark:bg-blue-400 text-white dark:text-slate-950 text-xs font-bold">{{ $step }}</span>
                    <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $title }}</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $desc }}</p>
                </div>
                <div class="pt-3 border-t border-[var(--border-subtle)] text-xs font-semibold text-teal-700 dark:text-teal-300">
                    Keluaran: {{ $output }}
                </div>
            </div>
        @endforeach
    </section>

    <section class="surface-card p-6 sm:p-8 space-y-5">
        <div class="space-y-1">
            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-50">Pembagian Peran dan Wewenang</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400">Otorisasi ditegakkan di sisi server pada setiap rute dan aksi mutasi data.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-b border-[var(--border-subtle)] text-xs font-semibold text-slate-600 dark:text-slate-400">
                        <th class="py-3 pr-4">Peran</th>
                        <th class="py-3 px-4">Tanggung Jawab Utama</th>
                        <th class="py-3 pl-4">Batas Wewenang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border-subtle)] text-slate-700 dark:text-slate-300">
                    <tr>
                        <td class="py-3.5 pr-4 font-semibold text-slate-900 dark:text-slate-100">Mahasiswa</td>
                        <td class="py-3.5 px-4">Memilih karier, mengisi asesmen mandiri, mengunggah/merevisi bukti, menyelesaikan rencana aksi, dan memicu reassessment.</td>
                        <td class="py-3.5 pl-4">Tidak dapat memverifikasi bukti sendiri atau mengubah katalog kurikulum.</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 pr-4 font-semibold text-slate-900 dark:text-slate-100">Reviewer / Dosen</td>
                        <td class="py-3.5 px-4">Meninjau bukti mahasiswa, menetapkan status Terverifikasi atau Perlu Revisi, memberi umpan balik, dan memantau progres.</td>
                        <td class="py-3.5 pl-4">Tidak dapat meninjau bukti miliknya sendiri atau mengubah pengaturan admin.</td>
                    </tr>
                    <tr>
                        <td class="py-3.5 pr-4 font-semibold text-slate-900 dark:text-slate-100">Administrator</td>
                        <td class="py-3.5 px-4">Mengelola profil karier, pemetaan bobot kompetensi, instrumen asesmen, analitik institusi, dan tiket dukungan.</td>
                        <td class="py-3.5 pl-4">Menjaga versi kurikulum dan mencegah penghapusan kompetensi yang sudah masuk snapshot.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
