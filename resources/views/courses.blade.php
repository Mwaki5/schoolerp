<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Courses') }}
        </h2>
    </x-slot>

    @php
        $courses = [
            ['name' => 'Introduction to Biology', 'code' => 'BIO101', 'department' => 'Science', 'credits' => 3],
            ['name' => 'Calculus I', 'code' => 'MATH101', 'department' => 'Mathematics', 'credits' => 4],
            ['name' => 'World History', 'code' => 'HUM102', 'department' => 'Humanities', 'credits' => 3],
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                        {{ __('Courses') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ __('A list of courses in the academic section.') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <x-table>
                        <x-table.caption>{{ __('Courses') }}</x-table.caption>

                        <x-table.thead>
                            <x-table.tr>
                                <x-table.th>{{ __('Course') }}</x-table.th>
                                <x-table.th>{{ __('Code') }}</x-table.th>
                                <x-table.th>{{ __('Department') }}</x-table.th>
                                <x-table.th align="right">{{ __('Credits') }}</x-table.th>
                            </x-table.tr>
                        </x-table.thead>

                        <x-table.tbody>
                            @foreach ($courses as $course)
                                <x-table.tr>
                                    <x-table.td class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $course['name'] }}
                                    </x-table.td>
                                    <x-table.td>{{ $course['code'] }}</x-table.td>
                                    <x-table.td>{{ $course['department'] }}</x-table.td>
                                    <x-table.td align="right">{{ $course['credits'] }}</x-table.td>
                                </x-table.tr>
                            @endforeach
                        </x-table.tbody>
                    </x-table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
