@extends('layouts.app')

@section('title', 'Pusat Notifikasi & Umpan Balik - ICL ITATS')

@section('content')
<div class="max-w-4xl space-y-6">
    <x-ui.page-header
        context="Aktivitas & Evaluasi"
        title="Pusat Notifikasi & Umpan Balik"
        subtitle="Riwayat catatan verifikasi dosen reviewer dan pemberitahuan penting terkait akun Anda."
    >
        @if($user->isStudent() && $unreadNotificationCount > 0)
            <x-slot:actions>
                <form action="{{ route('notifications.mark-read') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-secondary text-xs">Tandai Semua Dibaca</button>
                </form>
            </x-slot:actions>
        @endif
    </x-ui.page-header>

    @if($user->isReviewer() && $pendingQueue->isNotEmpty())
        <section class="surface-card p-5 space-y-3">
            <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">Antrean Bukti Menunggu Review ({{ $pendingQueue->count() }})</h2>
            <div class="divide-y divide-[var(--border-subtle)]">
                @foreach($pendingQueue as $ev)
                    <div class="py-3 flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $ev->title }}</p>
                            <p class="text-xs text-slate-600 dark:text-slate-400">{{ $ev->user->name }} | {{ $ev->created_at->format('d M Y') }}</p>
                        </div>
                        <a href="{{ route('reviewer.evidence.show', $ev->id) }}" class="btn-secondary text-xs shrink-0">Tinjau</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if($user->isAdmin() && $openTickets->isNotEmpty())
        <section class="surface-card p-5 space-y-3">
            <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">Tiket Dukungan Terbuka ({{ $openTickets->count() }})</h2>
            <div class="divide-y divide-[var(--border-subtle)]">
                @foreach($openTickets as $ticket)
                    <div class="py-3 flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-900 dark:text-slate-100 truncate">{{ $ticket->name }} ({{ $ticket->category }})</p>
                            <p class="text-xs text-slate-600 dark:text-slate-400 truncate">{{ $ticket->message }}</p>
                        </div>
                        <a href="{{ route('admin.support-tickets') }}" class="btn-secondary text-xs shrink-0">Kelola</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="space-y-4">
        @forelse($feedbacks as $fb)
            @php
                $decisionStatus = $fb->decision_status ?? $fb->evidence?->validation_status ?? 'verified';
            @endphp
            <article class="surface-card p-5 space-y-3 {{ $user->isStudent() && ! $fb->read_at ? 'border-l-4 border-l-blue-700 dark:border-l-blue-400' : '' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-50">
                            {{ $user->isStudent() ? ($fb->reviewer?->name ?? 'Dosen Reviewer') : 'Kepada ' . ($fb->student?->name ?? 'Mahasiswa') }}
                        </h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400">{{ $fb->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                    <x-ui.status-badge :status="$decisionStatus" />
                </div>

                <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $fb->body }}</p>

                @if($fb->evidence_id && $user->isStudent())
                    <div class="pt-2 border-t border-[var(--border-subtle)] flex items-center justify-between text-xs font-semibold">
                        <a href="{{ route('evidence.index') }}" class="text-blue-700 dark:text-blue-400 hover:underline">Lihat Bukti Terkait</a>
                        @if($decisionStatus === 'needs_revision')
                            <a href="{{ route('evidence.edit', $fb->evidence_id) }}" class="text-red-700 dark:text-red-300 hover:underline">Perbaiki Bukti Sekarang</a>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <x-ui.empty-state
                icon="bell"
                title="Belum ada notifikasi umpan balik"
                description="Catatan evaluasi dari dosen reviewer akan muncul di halaman ini begitu bukti kemampuan Anda ditinjau."
            />
        @endforelse

        <div class="pt-2">{{ $feedbacks->links() }}</div>
    </section>
</div>
@endsection
