@props([
    'title',
    'subtitle' => null,
    'context' => null,
])

<div class="pb-5 border-b border-slate-200 dark:border-slate-800 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div class="space-y-1.5 min-w-0">
        @if($context)
            <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">{{ $context }}</p>
        @endif
        <h1 class="heading-page font-bold text-slate-900 dark:text-slate-50 tracking-tight">{{ $title }}</h1>
        @if($subtitle)
            <p class="text-sm text-slate-600 dark:text-slate-400 max-w-2xl leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>
    @if(isset($actions))
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{ $actions }}
        </div>
    @endif
</div>
