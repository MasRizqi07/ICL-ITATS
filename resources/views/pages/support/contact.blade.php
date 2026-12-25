@extends('layouts.guest')

@section('title', 'Kontak Dukungan - ICL ITATS')

@section('content')
<div class="max-w-[1100px] mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-10">
    <div class="max-w-2xl space-y-3">
        <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">Layanan Bantuan</p>
        <h1 class="heading-hero font-extrabold text-slate-900 dark:text-slate-50">Hubungi pengelola ICL ITATS</h1>
        <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
            Laporkan kendala teknis, ketidaksesuaian standar kompetensi, atau pertanyaan akun. Setiap tiket tersimpan langsung di basis data untuk ditinjau administrator.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 space-y-5">
            <div class="surface-card p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Informasi Kampus</h2>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="font-semibold text-slate-800 dark:text-slate-200">Institusi</dt>
                        <dd class="text-slate-600 dark:text-slate-400">Institut Teknologi Adhi Tama Surabaya (ITATS)</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-800 dark:text-slate-200">Alamat</dt>
                        <dd class="text-slate-600 dark:text-slate-400">Jl. Arief Rahman Hakim No.100, Klampis Ngasem, Sukolilo, Surabaya 60117</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-800 dark:text-slate-200">Jam Layanan Akademik</dt>
                        <dd class="text-slate-600 dark:text-slate-400">Senin sampai Jumat, 08:00 sampai 16:00 WIB</dd>
                    </div>
                </dl>
            </div>

            <div class="surface-card p-6 space-y-2.5">
                <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">Cek Panduan Sebelum Mengirim Tiket</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400">Penjelasan rumus scoring, revisi bukti, dan hak akses sudah dirangkum pada halaman Panduan.</p>
                <a href="{{ route('help') }}" class="text-sm font-semibold text-blue-700 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                    <span>Buka halaman Panduan</span>
                    <x-ui.icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 surface-card p-6 sm:p-8 space-y-5">
            <div class="space-y-1 pb-4 border-b border-[var(--border-subtle)]">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-50">Formulir Tiket Bantuan</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400">Semua kolom bertanda wajib harus diisi agar tim dapat menindaklanjuti.</p>
            </div>

            @if(session('success'))
                <div role="status" class="p-4 rounded-xl bg-teal-50 dark:bg-teal-950/50 border border-teal-200 dark:border-teal-800 text-teal-900 dark:text-teal-200 text-sm flex items-start gap-2.5">
                    <x-ui.icon name="check-circle" class="w-5 h-5 shrink-0 mt-0.5" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-900 dark:text-red-200 text-sm flex items-start gap-2.5">
                    <x-ui.icon name="alert-circle" class="w-5 h-5 shrink-0 mt-0.5" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('support.store') }}" method="POST" data-prevent-double-submit class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="contact-name" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Nama Lengkap</label>
                        <input id="contact-name" name="name" type="text" required value="{{ old('name', auth()->user()?->name) }}" placeholder="Nama Anda" class="form-input"/>
                    </div>

                    <div class="space-y-1.5">
                        <label for="contact-email" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Alamat Email</label>
                        <input id="contact-email" name="email" type="email" required value="{{ old('email', auth()->user()?->email) }}" placeholder="email@itats.ac.id" class="form-input"/>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="contact-category" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Kategori Kendala</label>
                    <select id="contact-category" name="category" required class="form-input">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Pilih kategori kendala</option>
                        <option value="asesmen" {{ old('category') === 'asesmen' ? 'selected' : '' }}>Kendala Asesmen Mandiri</option>
                        <option value="evidence" {{ old('category') === 'evidence' ? 'selected' : '' }}>Unggah & Verifikasi Bukti</option>
                        <option value="kurikulum" {{ old('category') === 'kurikulum' ? 'selected' : '' }}>Data Karier & Kompetensi</option>
                        <option value="akun" {{ old('category') === 'akun' ? 'selected' : '' }}>Akses Akun & Privasi</option>
                        <option value="lainnya" {{ old('category') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label for="contact-message" class="block text-sm font-semibold text-slate-800 dark:text-slate-200">Rincian Pesan</label>
                    <textarea id="contact-message" name="message" rows="5" required placeholder="Jelaskan halaman terkait dan kendala yang Anda temui..." class="form-input min-h-[120px]">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn-primary w-full">Kirim Tiket Bantuan</button>
            </form>
        </div>
    </div>
</div>
@endsection
