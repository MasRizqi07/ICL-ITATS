@props([
    'icon' => 'folder',
    'title',
    'description',
    'actionHref' => null,
    'actionLabel' => null,
])

<div {{ $attributes->merge(['class' => 'surface-card p-8 sm:p-10 text-center space-y-4']) }}>
    <div class="w-12 h-12 mx-auto rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center">
        <x-ui.icon :name="$icon" class="w-6 h-6" />
    </div>
    <div class="space-y-1 max-w-md mx-auto">
        <h3 class="text-base font-bold text-slate-900 dark:text-slate-50">{{ $title }}</h3>
        <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $description }}</p>
    </div>
    @if($actionHref && $actionLabel)
        <div class="pt-1">
            <a href="{{ $actionHref }}" class="btn-primary">{{ $actionLabel }}</a>
        </div>
    @elseif(isset($action))
        <div class="pt-1">{{ $action }}</div>
    @endif
</div>
