@props([
    'align' => 'left',
    'scope' => 'col',
])

@php
    $alignClass = match ($align) {
        'right' => 'text-right',
        'center' => 'text-center',
        default => 'text-left',
    };
@endphp

<th scope="{{ $scope }}" {{ $attributes->merge(['class' => "whitespace-nowrap px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 {$alignClass}"]) }}>
    {{ $slot }}
</th>
