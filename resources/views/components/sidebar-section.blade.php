@props(['section', 'index'])

@php
    $sectionActive = collect($section['items'])->contains(
        fn (array $item): bool => request()->routeIs($item['active'] ?? $item['route'])
    );
    $nested = $section['nested'] ?? false;
    $collapsible = $section['collapsible'] ?? false;
    $sectionLabel = $section['label'] ?? null;
    $sectionId = 'sidebar-section-'.($sectionLabel ? \Illuminate\Support\Str::slug($sectionLabel) : $index);
    $labelClasses = 'flex w-full items-center gap-3 border-l-[3px] px-3 py-2 text-left text-base font-semibold focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 focus:ring-offset-slate-900';
    $labelStateClasses = $sectionActive
        ? 'border-emerald-500/60 text-slate-200'
        : 'border-transparent text-slate-400';
@endphp

<div @if ($collapsible) x-data="{ open: {{ $sectionActive ? 'true' : 'false' }} }" @endif>
    @if ($sectionLabel)
        @if ($collapsible)
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="{{ $sectionId }}"
                    class="{{ $labelClasses }} {{ $labelStateClasses }} transition-colors hover:text-white">
                @if (! empty($section['icon']))
                    <x-sidebar-icon :name="$section['icon']" />
                @endif

                <span>{{ __($sectionLabel) }}</span>

                <svg class="ms-auto h-3.5 w-3.5 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
        @else
            <p class="{{ $labelClasses }} {{ $labelStateClasses }}">
                @if (! empty($section['icon']))
                    <x-sidebar-icon :name="$section['icon']" />
                @endif

                <span>{{ __($sectionLabel) }}</span>
            </p>
        @endif
    @endif

    <div @if ($collapsible)
            id="{{ $sectionId }}"
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1"
         @endif
         class="{{ $sectionLabel ? 'mt-2' : '' }} flex flex-col {{ $nested ? 'ms-5 gap-0.5 border-l border-slate-700 pl-1' : 'gap-1' }}">
        @foreach ($section['items'] as $item)
            @php
                $itemActive = request()->routeIs($item['active'] ?? $item['route']);
            @endphp

            <x-sidebar-link :href="route($item['route'])" :active="$itemActive" :nested="$nested">
                @if (! $nested && ! empty($item['icon']))
                    <x-sidebar-icon :name="$item['icon']" />
                @endif

                <span>{{ __($item['label']) }}</span>
            </x-sidebar-link>
        @endforeach
    </div>
</div>
