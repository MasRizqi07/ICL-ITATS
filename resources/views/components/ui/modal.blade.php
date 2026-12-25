@props([
    'id',
    'title',
    'maxWidth' => 'max-w-lg',
])

<div id="{{ $id }}" data-modal role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title" class="hidden fixed inset-0 z-50 bg-slate-950/65 flex items-center justify-center p-4 overflow-y-auto">
    <div class="surface-card {{ $maxWidth }} w-full p-6 space-y-5 shadow-xl my-auto">
        <div class="flex items-center justify-between gap-4 pb-3 border-b border-slate-200 dark:border-slate-800">
            <h2 id="{{ $id }}-title" data-modal-dynamic-title class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $title }}</h2>
            <button type="button" data-modal-close aria-label="Tutup dialog" class="p-2 min-w-11 min-h-11 inline-flex items-center justify-center rounded-lg text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800">
                <x-ui.icon name="x" class="w-5 h-5" />
            </button>
        </div>
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
