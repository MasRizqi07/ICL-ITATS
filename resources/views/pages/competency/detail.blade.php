@extends('layouts.app')

@section('title', 'Detail Kompetensi: ' . $competency->name . ' - ICL ITATS')

@section('content')
<div class="space-y-6 animate-fade-in-up">

    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-xs font-medium text-slate-500 dark:text-slate-400">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Dashboard</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <a href="{{ route('competency.map') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Peta Kompetensi</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-slate-900 dark:text-slate-200 font-bold truncate max-w-xs">{{ $competency->name }}</span>
    </nav>

    <!-- Header Hero Card -->
    <div class="relative overflow-hidden bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 text-white p-6 sm:p-8 rounded-3xl shadow-lg border border-blue-700/30">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-500/30 text-blue-200 border border-blue-400/30 uppercase tracking-wider">
                        Domain {{ $competency->domain }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-slate-200 border border-white/20">
                        Kode: {{ $competency->slug }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $competency->name }}</h1>
                <p class="text-xs sm:text-sm text-blue-100 max-w-2xl leading-relaxed">
                    {{ $competency->description }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('competency.map') }}" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white text-xs font-bold rounded-xl border border-white/20 transition hover-lift flex items-center space-x-2">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    <span>Peta Kompetensi</span>
                </a>
                @if(auth()->user()->isStudent())
                <a href="{{ route('evidence.create') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold rounded-xl shadow-md transition hover-lift flex items-center space-x-2">
                    <span class="material-symbols-outlined text-base">upload_file</span>
                    <span>Unggah Bukti</span>
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 2-Column Content Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left / Main Column: Target Careers & Student Evidence -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Target Careers Requiring This Competency -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-line dark:border-slate-800 p-6 sm:p-7 shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                    <div class="flex items-center space-x-2.5">
                        <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-xl">work</span>
                        <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Profil Karier yang Membutuhkan</h2>
                    </div>
                    <span class="text-xs font-bold text-slate-400">{{ $competency->careers->count() }} Karier Terhubung</span>
                </div>

                @if($competency->careers->count() > 0)
                    <div class="space-y-3">
                        @foreach($competency->careers as $career)
                            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 hover-lift flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center space-x-2">
                                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $career->name }}</h3>
                                        @if($career->pivot->priority === 'high')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300">
                                                Prioritas Tinggi
                                            </span>
                                        @elseif($career->pivot->priority === 'medium')
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300">
                                                Prioritas Sedang
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                                                Prioritas Dasar
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1">
                                        {{ $career->description }}
                                    </p>
                                </div>
                                <div class="flex items-center space-x-4 shrink-0">
                                    <div class="text-right">
                                        <div class="text-[11px] text-slate-400">Target Level</div>
                                        <div class="text-sm font-extrabold text-blue-600 dark:text-blue-400">
                                            {{ number_format($career->pivot->required_level, 1) }} <span class="text-xs text-slate-400 font-normal">/ 5.0</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('careers.show', $career->slug) }}" class="p-2 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/60 rounded-xl transition">
                                        <span class="material-symbols-outlined text-lg">chevron_right</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-xs text-slate-400">
                        Belum ada profil karier yang ditautkan ke kompetensi ini.
                    </div>
                @endif
            </div>

            <!-- Evidence Supporting this Competency -->
            @auth
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-line dark:border-slate-800 p-6 sm:p-7 shadow-sm space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                    <div class="flex items-center space-x-2.5">
                        <span class="material-symbols-outlined text-teal-600 dark:text-teal-400 text-xl">folder_special</span>
                        <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Bukti Kemampuan & Portofolio Anda</h2>
                    </div>
                    @if(auth()->user()->isStudent())
                    <a href="{{ route('evidence.create') }}" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline flex items-center space-x-1">
                        <span class="material-symbols-outlined text-sm">add_circle</span>
                        <span>Tambah Bukti</span>
                    </a>
                    @endif
                </div>

                @php
                    $userEvidence = auth()->user()->isStudent() 
                        ? auth()->user()->evidence()->whereHas('competencies', fn($q) => $q->where('competencies.id', $competency->id))->with('reviewer')->latest()->get()
                        : $competency->evidence()->with('user', 'reviewer')->latest()->take(5)->get();
                @endphp

                @if($userEvidence->count() > 0)
                    <div class="space-y-3">
                        @foreach($userEvidence as $ev)
                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 space-y-2">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-bold text-xs text-slate-900 dark:text-white">{{ $ev->title }}</span>
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                            {{ $ev->type }}
                                        </span>
                                    </div>
                                    <div>
                                        @if($ev->validation_status === 'verified')
                                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300 text-[10px] font-bold rounded-lg flex items-center space-x-1">
                                                <span class="material-symbols-outlined text-xs">verified</span>
                                                <span>Terverifikasi Dosen</span>
                                            </span>
                                        @elseif($ev->validation_status === 'needs_revision')
                                            <span class="px-2.5 py-1 bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300 text-[10px] font-bold rounded-lg flex items-center space-x-1">
                                                <span class="material-symbols-outlined text-xs">error</span>
                                                <span>Perlu Revisi</span>
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300 text-[10px] font-bold rounded-lg flex items-center space-x-1">
                                                <span class="material-symbols-outlined text-xs">hourglass_empty</span>
                                                <span>Menunggu Review</span>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $ev->description }}</p>
                                
                                <div class="pt-2 flex flex-wrap items-center justify-between gap-2 text-xs border-t border-slate-200/60 dark:border-slate-700/60">
                                    <div class="text-[11px] text-slate-400">
                                        Diperoleh: {{ $ev->obtained_at ? \Carbon\Carbon::parse($ev->obtained_at)->translatedFormat('d M Y') : 'N/A' }}
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        @if($ev->source_url)
                                            <a href="{{ $ev->source_url }}" target="_blank" rel="noopener noreferrer" class="font-bold text-blue-600 dark:text-blue-400 hover:underline flex items-center space-x-1">
                                                <span class="material-symbols-outlined text-xs">open_in_new</span>
                                                <span>Tautan URL</span>
                                            </a>
                                        @endif
                                        @if($ev->storage_key)
                                            <a href="{{ route('evidence.download', $ev->id) }}" class="font-bold text-teal-600 dark:text-teal-400 hover:underline flex items-center space-x-1">
                                                <span class="material-symbols-outlined text-xs">download</span>
                                                <span>Unduh Berkas</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                @if($ev->reviewer_note)
                                    <div class="p-3 bg-blue-50/70 dark:bg-blue-900/30 rounded-xl text-xs text-blue-900 dark:text-blue-200 border border-blue-100 dark:border-blue-800">
                                        <div class="font-bold mb-0.5 flex items-center space-x-1">
                                            <span class="material-symbols-outlined text-xs">comment</span>
                                            <span>Catatan Reviewer ({{ $ev->reviewer?->name ?? 'Dosen' }}):</span>
                                        </div>
                                        <div>{{ $ev->reviewer_note }}</div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 rounded-2xl bg-slate-50 dark:bg-slate-800/40 border border-dashed border-slate-200 dark:border-slate-700 space-y-3">
                        <span class="material-symbols-outlined text-3xl text-slate-300 dark:text-slate-600">upload_file</span>
                        <div class="space-y-1">
                            <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Belum ada bukti kemampuan untuk kompetensi ini.</p>
                            <p class="text-[11px] text-slate-400">Unggah sertifikat kursus, link repositori GitHub, atau dokumen tugas proyek Anda.</p>
                        </div>
                        @if(auth()->user()->isStudent())
                        <a href="{{ route('evidence.create') }}" class="inline-flex items-center space-x-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                            <span class="material-symbols-outlined text-sm">add</span>
                            <span>Unggah Bukti Sekarang</span>
                        </a>
                        @endif
                    </div>
                @endif
            </div>
            @endauth

        </div>

        <!-- Right Column: Learning Guidance & Fast Navigation -->
        <div class="space-y-6">

            <!-- Learning Strategy Card -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-line dark:border-slate-800 p-6 shadow-sm space-y-4">
                <div class="flex items-center space-x-2 text-slate-900 dark:text-white font-extrabold text-sm border-b border-slate-100 dark:border-slate-800 pb-3">
                    <span class="material-symbols-outlined text-amber-500 text-lg">lightbulb</span>
                    <span>Panduan Penguasaan Kompetensi</span>
                </div>
                
                <div class="space-y-3 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                    <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl space-y-1">
                        <div class="font-bold text-slate-900 dark:text-white flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                            <span>1. Pelajari Fundamental & Konsep</span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Pahami teori dasar, standar dokumentasi, dan praktik terbaik (best practices) di industri.
                        </p>
                    </div>

                    <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl space-y-1">
                        <div class="font-bold text-slate-900 dark:text-white flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                            <span>2. Buat Studi Kasus Portofolio</span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Terapkan ke dalam minimal satu proyek mandiri atau tugas kuliah dan unggah ke repositori GitHub.
                        </p>
                    </div>

                    <div class="p-3 bg-slate-50 dark:bg-slate-800/60 rounded-xl space-y-1">
                        <div class="font-bold text-slate-900 dark:text-white flex items-center space-x-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                            <span>3. Sertifikasi & Validasi Dosen</span>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            Ikuti ujian sertifikasi atau serahkan portofolio agar dinilai dan diverifikasi resmi oleh Reviewer.
                        </p>
                    </div>
                </div>

                @if(auth()->user()->isStudent())
                <div class="pt-2">
                    <a href="{{ route('development-plans.index') }}" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold rounded-xl transition flex items-center justify-center space-x-1.5">
                        <span class="material-symbols-outlined text-base">checklist_rtl</span>
                        <span>Tambah Rencana Aksi</span>
                    </a>
                </div>
                @endif
            </div>

            <!-- Quick Links Card -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-line dark:border-slate-800 p-6 shadow-sm space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Navigasi Terkait</h3>
                <nav class="space-y-1 text-xs">
                    <a href="{{ route('competency.map') }}" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 font-semibold text-slate-700 dark:text-slate-300 transition">
                        <span class="flex items-center space-x-2">
                            <span class="material-symbols-outlined text-base text-blue-500">map</span>
                            <span>Peta Kompetensi Lengkap</span>
                        </span>
                        <span class="material-symbols-outlined text-sm text-slate-400">arrow_forward</span>
                    </a>
                    <a href="{{ route('skill-gaps') }}" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 font-semibold text-slate-700 dark:text-slate-300 transition">
                        <span class="flex items-center space-x-2">
                            <span class="material-symbols-outlined text-base text-teal-500">insights</span>
                            <span>Analisis Skill Gap Saya</span>
                        </span>
                        <span class="material-symbols-outlined text-sm text-slate-400">arrow_forward</span>
                    </a>
                    <a href="{{ route('reassessments.index') }}" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 font-semibold text-slate-700 dark:text-slate-300 transition">
                        <span class="flex items-center space-x-2">
                            <span class="material-symbols-outlined text-base text-purple-500">history</span>
                            <span>Riwayat Reassessment</span>
                        </span>
                        <span class="material-symbols-outlined text-sm text-slate-400">arrow_forward</span>
                    </a>
                </nav>
            </div>

        </div>

    </div>

</div>
@endsection

