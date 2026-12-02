@props([
    'sidebar' => false,
])

@if($sidebar)
    <a {{ $attributes->merge(['class' => 'flex h-10 min-w-0 items-center px-2']) }} data-flux-sidebar-brand>
        <span class="min-w-0 truncate text-sm font-medium text-zinc-800 dark:text-white">{{ config('app.name', 'Laravel') }}</span>
    </a>
@else
    <flux:brand :name="config('app.name', 'Laravel')" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
            <x-app-logo-icon class="size-5 fill-current text-white dark:text-black" />
        </x-slot>
    </flux:brand>
@endif
