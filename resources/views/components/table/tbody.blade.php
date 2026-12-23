@props(['striped' => false])

@php
    $classes = 'divide-y divide-gray-200 dark:divide-gray-700 [&>tr:hover]:bg-gray-50 dark:[&>tr:hover]:bg-gray-700';

    if ($striped) {
        $classes .= ' [&>tr:nth-child(even)]:bg-gray-50 dark:[&>tr:nth-child(even)]:bg-gray-900';
    }
@endphp

<tbody {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</tbody>
