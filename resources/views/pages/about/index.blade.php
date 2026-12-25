@extends('layouts.guest')

@section('title', 'Tentang ICL ITATS')

@section('content')
<div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-14">
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 space-y-4">
            <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">Latar Belakang Platform</p>
            <h1 class="heading-hero font-extrabold text-slate-900 dark:text-slate-50">
                Menghubungkan pengalaman belajar kampus dengan kesiapan karier terukur.
            </h1>
            <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                Mahasiswa sering memiliki proyek mata kuliah, sertifikat kursus, aktivitas organisasi, dan portofolio yang tersebar tanpa peta keterkaitan terhadap profesi target. ICL ITATS menyusun seluruh artefak tersebut menjadi profil kompetensi yang dapat diverifikasi dosen penilai.
            </p>
        </div>

        <div class="lg:col-span-5 surface-card p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Batasan Ruang Lingkup Produk</h2>
            <ul class="space-y-2 text-sm text-slate-700 dark:text-slate-300">
                <li>1. Bukan bursa lowongan kerja dan tidak menjanjikan penempatan kerja.</li>
                <li>2. Bukan pengganti sertifikasi kompetensi nasional atau konseling karier manusia.</li>
                <li>3. AI hanya berperan sebagai asisten penyusun draf, bukan mesin penentu skor akhir.</li>
            </ul>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="surface-card p-6 space-y-2.5">
            <x-ui.icon name="chart-bar" class="w-6 h-6 text-blue-700 dark:text-blue-400" />
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Scoring Server-Authoritative</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                Perhitungan kesenjangan kompetensi dijalankan di server dengan bobot dan versi aturan yang tercatat pada setiap snapshot penilaian ulang.
            </p>
        </div>

        <div class="surface-card p-6 space-y-2.5">
            <x-ui.icon name="shield-check" class="w-6 h-6 text-teal-700 dark:text-teal-300" />
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Verifikasi Otoritatif Dosen</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                Setiap bukti portofolio ditinjau dosen reviewer dengan umpan balik tertulis yang transparan, sehingga status Terverifikasi berbeda jelas dari status Menunggu Review.
            </p>
        </div>

        <div class="ai-surface p-6 space-y-2.5">
            <x-ui.icon name="cpu" class="w-6 h-6 text-violet-700 dark:text-violet-300" />
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Human-in-the-Loop AI</h2>
            <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                Rekomendasi aktivitas berbasis AI dikirim dengan konteks anonim, diberi label jelas, dan selalu dapat diterima, diedit, atau ditolak oleh mahasiswa.
            </p>
        </div>
    </section>

    <section class="surface-card p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-1.5 max-w-2xl">
            <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">Konteks Pengembangan GEMASTIK XIX 2026</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                Purwarupa ini dikembangkan untuk kategori Pengembangan Perangkat Lunak di Institut Teknologi Adhi Tama Surabaya (ITATS). Daftar anggota tim resmi dapat dilengkapi melalui dokumentasi proposal tim sebelum tahap finalisasi.
            </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            <a href="{{ route('flow') }}" class="btn-secondary">Lihat Alur Platform</a>
            <a href="{{ route('support') }}" class="btn-primary">Hubungi Tim</a>
        </div>
    </section>
</div>
@endsection
