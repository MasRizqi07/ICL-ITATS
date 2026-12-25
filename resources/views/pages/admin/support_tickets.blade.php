@extends('layouts.app')

@section('title', 'Tiket Bantuan - Admin ICL ITATS')

@section('content')
<div class="space-y-6">
    <x-ui.page-header
        context="Dukungan Pengguna"
        title="Daftar Tiket Bantuan"
        subtitle="Tindak lanjuti pesan kendala yang dikirim pengguna melalui halaman Kontak Dukungan."
    />

    @if($tickets->isNotEmpty())
        <div class="space-y-4">
            @foreach($tickets as $ticket)
                <article class="surface-card p-5 space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $ticket->name }} ({{ $ticket->email }})</h2>
                            <p class="text-xs text-slate-600 dark:text-slate-400 uppercase">Kategori: {{ $ticket->category }} | {{ $ticket->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <x-ui.status-badge :status="$ticket->status" />
                    </div>

                    <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $ticket->message }}</p>

                    <form action="{{ route('admin.support-tickets.update', $ticket->id) }}" method="POST" class="pt-3 border-t border-[var(--border-subtle)] flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        @csrf
                        @method('PUT')
                        <label for="ticket-status-{{ $ticket->id }}" class="sr-only">Status tiket</label>
                        <select id="ticket-status-{{ $ticket->id }}" name="status" class="form-input sm:w-44 text-xs">
                            <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Terbuka</option>
                            <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>Diproses</option>
                            <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <label for="ticket-note-{{ $ticket->id }}" class="sr-only">Catatan admin</label>
                        <input id="ticket-note-{{ $ticket->id }}" type="text" name="admin_note" value="{{ $ticket->admin_note }}" placeholder="Catatan tindak lanjut admin..." class="form-input text-xs flex-1"/>
                        <button type="submit" class="btn-secondary text-xs shrink-0">Perbarui</button>
                    </form>
                </article>
            @endforeach
        </div>
        <div class="pt-2">{{ $tickets->links() }}</div>
    @else
        <x-ui.empty-state
            icon="ticket"
            title="Belum ada tiket dukungan masuk"
            description="Pesan yang dikirim pengguna melalui formulir Kontak Dukungan akan tercatat di sini."
        />
    @endif
</div>
@endsection
