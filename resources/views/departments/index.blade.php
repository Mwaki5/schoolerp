<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Departments') }}
        </h2>
    </x-slot>

    @php
        $departments = [
            ['name' => 'Science', 'code' => 'SCI', 'courses' => 12, 'active' => true],
            ['name' => 'Mathematics', 'code' => 'MATH', 'courses' => 8, 'active' => true],
            ['name' => 'Humanities', 'code' => 'HUM', 'courses' => 15, 'active' => false],
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                        {{ __('Departments') }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ __('A list of departments in the academic section.') }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <x-table>
                        <x-table.caption>{{ __('Departments') }}</x-table.caption>

                        <x-table.thead>
                            <x-table.tr>
                                <x-table.th>{{ __('Department') }}</x-table.th>
                                <x-table.th>{{ __('Code') }}</x-table.th>
                                <x-table.th align="center">{{ __('Courses') }}</x-table.th>
                                <x-table.th align="right">{{ __('Status') }}</x-table.th>
                            </x-table.tr>
                        </x-table.thead>

                        <x-table.tbody>
                            @foreach ($departments as $department)
                                <x-table.tr>
                                    <x-table.td class="font-medium text-gray-900 dark:text-gray-100">
                                        {{ $department['name'] }}
                                    </x-table.td>
                                    <x-table.td>{{ $department['code'] }}</x-table.td>
                                    <x-table.td align="center">{{ $department['courses'] }}</x-table.td>
                                    <x-table.td align="right">
                                        <span class="inline-flex items-center gap-1.5 font-medium {{ $department['active'] ? 'text-emerald-700 dark:text-emerald-300' : 'text-gray-500 dark:text-gray-400' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $department['active'] ? 'bg-emerald-600' : 'bg-gray-400' }}"></span>
                                            {{ $department['active'] ? __('Active') : __('Inactive') }}
                                        </span>
                                    </x-table.td>
                                </x-table.tr>
                            @endforeach
                        </x-table.tbody>
                    </x-table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
