@props(['active' => false, 'nested' => false])

@php
$focusClasses = 'focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 focus:ring-offset-slate-900';

$classes = match (true) {
    $active && $nested => "flex items-center gap-3 bg-slate-800 py-1.5 ps-6 pe-3 text-sm font-medium text-white {$focusClasses}",
    $active => "flex items-center gap-3 border-l-[3px] border-emerald-600 bg-slate-800 px-3 py-2.5 text-sm font-medium text-white {$focusClasses}",
    $nested => "flex items-center gap-3 py-1.5 ps-6 pe-3 text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white {$focusClasses}",
    default => "flex items-center gap-3 border-l-[3px] border-transparent px-3 py-2.5 text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white {$focusClasses}",
};
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active) aria-current="page" @endif x-on:click="sidebarOpen = false">
    {{ $slot }}

    @if ($active)
        <span class="ms-auto h-2 w-2 shrink-0 rounded-full bg-emerald-600" aria-hidden="true"></span>
    @endif
</a>
