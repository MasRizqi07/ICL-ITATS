@extends('layouts.guest')

@section('title', 'ICL ITATS: Platform Career Intelligence Universitas')

@section('content')
@php
    $isDemoEnv = app()->environment(['local', 'testing', 'demo']) || config('app.debug');
@endphp

<!-- Section 1: Asymmetric Editorial Hero + Live Seeded Competency Matrix Preview -->
<section class="py-12 sm:py-16 lg:py-20 border-b border-[var(--border-subtle)]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-6 space-y-6 min-w-0">
            <p class="text-xs font-semibold text-blue-700 dark:text-blue-400 tracking-wide">
                GEMASTIK XIX 2026, Institut Teknologi Adhi Tama Surabaya
            </p>

            <h1 class="heading-hero font-extrabold text-slate-900 dark:text-slate-50">
                Hubungkan target karier mahasiswa dengan bukti kompetensi yang dapat diverifikasi.
            </h1>

            <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl">
                ICL ITATS menyatukan peta kompetensi karier, asesmen mandiri, portofolio proyek, analisis skill gap berbasis aturan server, rencana pengembangan, dan reassessment snapshot dalam satu alur kerja yang transparan.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                @if($isDemoEnv)
                    <a href="{{ route('login.quick', 'student') }}" class="btn-primary">
                        <span>Masuk Demo Mahasiswa</span>
                        <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">
                        <span>Masuk ke Akun ITATS</span>
                        <x-ui.icon name="arrow-right" class="w-4 h-4" />
                    </a>
                @endif
                <a href="{{ route('flow') }}" class="btn-secondary">
                    <x-ui.icon name="git-branch" class="w-4 h-4" />
                    <span>Pelajari Siklus 6 Tahap</span>
                </a>
            </div>

            <div class="pt-4 border-t border-[var(--border-subtle)] flex flex-wrap gap-x-6 gap-y-2 text-xs text-slate-600 dark:text-slate-400">
                <span>Aturan skor server-authoritative (<span class="num-tabular font-semibold text-slate-900 dark:text-slate-200">Rule v1.1</span>)</span>
                <span>Validasi bukti oleh dosen reviewer</span>
                <span>AI bersifat pendukung, bukan penentu skor</span>
            </div>
        </div>

        <!-- Live Domain Preview Card (Real Seeded Career Schema, not fake stats) -->
        <div class="lg:col-span-6 min-w-0">
            <div class="surface-card p-5 sm:p-6 space-y-5 shadow-sm">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-[var(--border-subtle)]">
                    <div class="space-y-1 min-w-0">
                        <span class="text-xs font-semibold text-teal-700 dark:text-teal-300 block">Pratinjau Peta Kompetensi Aktif</span>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50 truncate">
                            {{ $previewCareer?->name ?? 'Fullstack Web Developer' }}
                        </h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">
                            {{ $publishedCareersCount > 0 ? $publishedCareersCount . ' profil karier terpublikasi di basis data demo' : 'Struktur standar kompetensi berbasis bobot' }}
                        </p>
                    </div>
                    <span class="num-tabular text-xs font-semibold px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 shrink-0">
                        v{{ $previewCareer?->version ?? 1 }}.0
                    </span>
                </div>

                <div class="space-y-4">
                    @if($previewCareer && $previewCareer->competencies->isNotEmpty())
                        @foreach($previewCareer->competencies->take(4) as $idx => $comp)
                            @php
                                $req = (float) $comp->pivot->required_level;
                                $sampleCurrent = max(2.0, round($req - ($idx === 0 ? 0.0 : ($idx * 0.5)), 1));
                                $sampleVerified = max(1.5, round($sampleCurrent - ($idx === 1 ? 0.5 : 0.0), 1));
                            @endphp
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $comp->name }}</span>
                                    <span class="num-tabular text-slate-600 dark:text-slate-400 shrink-0">Bobot {{ number_format((float) $comp->pivot->weight, 1) }}x</span>
                                </div>
                                <x-ui.competency-bar :current="$sampleCurrent" :verified="$sampleVerified" :required="$req" />
                            </div>
                        @endforeach
                    @else
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-900 dark:text-slate-100">PHP & Laravel Framework</span>
                                <span class="num-tabular text-slate-600 dark:text-slate-400">Bobot 1.5x</span>
                            </div>
                            <x-ui.competency-bar :current="4.5" :verified="4.5" :required="4.5" />
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-900 dark:text-slate-100">RESTful API & Security Standard</span>
                                <span class="num-tabular text-slate-600 dark:text-slate-400">Bobot 1.3x</span>
                            </div>
                            <x-ui.competency-bar :current="2.5" :verified="2.5" :required="4.5" />
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-[var(--border-subtle)] flex items-center justify-between text-xs text-slate-600 dark:text-slate-400">
                    <span>Garis vertikal hitam/putih menandakan target level minimum industri.</span>
                    <span class="num-tabular font-semibold text-blue-700 dark:text-blue-400">Skala 1.0 - 5.0</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: 6-Stage Product Loop Ledger (Horizontal structured list, not copy-paste 3 cards) -->
<section class="py-14 sm:py-18 bg-[var(--bg-surface)] border-b border-[var(--border-subtle)]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 space-y-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <p class="text-xs font-semibold text-teal-700 dark:text-teal-300">Alur Inti Produk</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-slate-50 tracking-tight">
                    Enam langkah terukur dari pemilihan karier hingga penilaian ulang.
                </h2>
            </div>
            <a href="{{ route('flow') }}" class="text-sm font-semibold text-blue-700 dark:text-blue-400 hover:underline inline-flex items-center gap-1.5">
                <span>Buka diagram tanggung jawab peran</span>
                <x-ui.icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        <ol class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach([
                ['01', 'Target Karier', 'Mahasiswa memilih profil profesi terpublikasi dengan standar level dan bobot kompetensi yang terdokumentasi.'],
                ['02', 'Peta Kompetensi', 'Setiap indikator menampilkan domain, target minimum, bobot penilaian, serta daftar bukti yang relevan.'],
                ['03', 'Asesmen & Bukti', 'Mahasiswa mengisi asesmen mandiri skala 1 sampai 5 dan mengunggah tautan proyek atau berkas sertifikat privat.'],
                ['04', 'Analisis Skill Gap', 'Mesin scoring server menghitung selisih berbobot beserta rincian sumber skor dan versi aturan aktif.'],
                ['05', 'Rencana Pengembangan', 'Aktivitas belajar disusun dari gap prioritas atau dibantu saran AI yang selalu dapat diedit maupun ditolak.'],
                ['06', 'Reassessment Snapshot', 'Setiap bukti baru atau verifikasi dosen menciptakan snapshot permanen untuk perbandingan before/after.'],
            ] as [$num, $title, $desc])
                <li class="p-5 rounded-xl bg-[var(--bg-canvas)] border border-[var(--border-subtle)] space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="num-tabular text-xs font-semibold text-blue-700 dark:text-blue-400">TAHAP {{ $num }}</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $title }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<!-- Section 3: Explainable Scoring vs Non-Authoritative AI Split -->
<section class="py-14 sm:py-18 border-b border-[var(--border-subtle)]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 surface-card p-6 sm:p-8 space-y-5 min-w-0">
            <div class="space-y-1.5">
                <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">Transparansi Penilaian</p>
                <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50">Skor tidak pernah menjadi kotak hitam.</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Seluruh kalkulasi dilakukan di server menggunakan aturan berversi yang tercatat pada setiap snapshot penilaian ulang.
                </p>
            </div>

            <div class="p-4 rounded-lg bg-[var(--bg-elevated)] font-mono text-xs sm:text-sm text-slate-900 dark:text-slate-100 space-y-1.5 overflow-x-auto">
                <div>CurrentLevel = min(5.0, SkorAsesmen + BonusTerverifikasi + BonusProvisi)</div>
                <div>Gap = max(0.0, TargetLevel - CurrentLevel)</div>
                <div class="text-slate-600 dark:text-slate-400">Prioritas urut: Tingkat Prioritas (High &gt; Medium &gt; Low), lalu Gap x Bobot</div>
            </div>

            <ul class="space-y-2 text-sm text-slate-700 dark:text-slate-300">
                <li class="flex items-start gap-2.5">
                    <x-ui.icon name="shield-check" class="w-5 h-5 text-teal-700 dark:text-teal-300 mt-0.5" />
                    <span>Bukti terverifikasi dosen menambah hingga +1.0 per bukti (maksimal +2.0) sesuai relevansi.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <x-ui.icon name="clock" class="w-5 h-5 text-amber-700 dark:text-amber-300 mt-0.5" />
                    <span>Bukti berstatus menunggu review memberi nilai sementara (+0.5, maksimal +1.0) dengan label provisional.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <x-ui.icon name="history" class="w-5 h-5 text-blue-700 dark:text-blue-400 mt-0.5" />
                    <span>Snapshot lama tidak pernah ditimpa sehingga riwayat perkembangan mahasiswa selalu dapat diaudit.</span>
                </li>
            </ul>
        </div>

        <div class="lg:col-span-5 ai-surface p-6 sm:p-8 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">Batas Peran AI Support</h2>
                <x-ui.status-badge status="ai" />
            </div>
            <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">
                Lapisan AI hanya membantu menyusun draf aktivitas belajar dan ringkasan gap dari konteks kompetensi anonim.
            </p>
            <ul class="space-y-2.5 text-sm text-slate-700 dark:text-slate-300">
                <li>1. AI tidak dapat mengubah skor kompetensi maupun status verifikasi bukti.</li>
                <li>2. Setiap keluaran AI harus ditinjau mahasiswa melalui aksi Terima, Edit, atau Tolak.</li>
                <li>3. Jika layanan AI mati atau pengguna mematikan izin AI, seluruh alur inti tetap berjalan dengan fallback deterministik.</li>
            </ul>
        </div>
    </div>
</section>

<!-- Section 4: Multi-Role Demo Launchpad -->
@if($isDemoEnv)
<section class="py-14 sm:py-18 bg-[var(--bg-surface)]">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 space-y-8">
        <div class="space-y-1.5 max-w-2xl">
            <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">Akun Pengujian Demo (Data Seeder)</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-slate-50">Uji langsung tiga peran utama platform.</h2>
            <p class="text-sm text-slate-600 dark:text-slate-400">
                Data berikut adalah data demo berlabel khusus evaluasi purwarupa dan tidak merepresentasikan hasil survei lapangan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="surface-card p-6 flex flex-col justify-between gap-5">
                <div class="space-y-2">
                    <span class="num-tabular text-xs text-slate-600 dark:text-slate-400">student@itats.ac.id</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">Mahasiswa</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">Pilih target karier, kerjakan asesmen, unggah portofolio, kelola rencana aksi, dan bandingkan reassessment snapshot.</p>
                </div>
                <a href="{{ route('login.quick', 'student') }}" class="btn-primary w-full">Masuk Sebagai Mahasiswa</a>
            </div>

            <div class="surface-card p-6 flex flex-col justify-between gap-5">
                <div class="space-y-2">
                    <span class="num-tabular text-xs text-slate-600 dark:text-slate-400">reviewer@itats.ac.id</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">Reviewer / Dosen</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">Periksa antrean bukti mahasiswa, verifikasi atau minta revisi dengan catatan, dan pantau progres mahasiswa bimbingan.</p>
                </div>
                <a href="{{ route('login.quick', 'reviewer') }}" class="btn-secondary w-full">Masuk Sebagai Reviewer</a>
            </div>

            <div class="surface-card p-6 flex flex-col justify-between gap-5">
                <div class="space-y-2">
                    <span class="num-tabular text-xs text-slate-600 dark:text-slate-400">admin@itats.ac.id</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50">Administrator</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">Kelola profil karier, bobot pemetaan kompetensi, butir asesmen, analitik kesiapan program studi, dan tiket dukungan.</p>
                </div>
                <a href="{{ route('login.quick', 'admin') }}" class="btn-secondary w-full">Masuk Sebagai Admin</a>
            </div>
        </div>
    </div>
</section>
@endif
@endsection
