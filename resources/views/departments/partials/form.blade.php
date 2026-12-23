@php($isEditing = $department !== null)

<form method="POST" action="{{ $isEditing ? route('departments.update', $department) : route('departments.store') }}">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 gap-5 nav:grid-cols-120">
        <div class="nav:col-span-6">
            <x-input-label for="code" :value="__('Department Code')" />
            <x-ui.input
                id="code"
                name="code"
                :value="old('code', $department?->code)"
                maxlength="255"
                required
                autofocus
                autocomplete="off"
                aria-required="true"
            />
            <x-input-error :messages="$errors->get('code')" class="mt-1" />
        </div>

        <div class="nav:col-span-6">
            <x-input-label for="name" :value="__('Department Name')" />
            <x-ui.input
                id="name"
                name="name"
                :value="old('name', $department?->name)"
                maxlength="255"
                required
                autocomplete="organization"
                aria-required="true"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div class="nav:col-span-6">
            <x-input-label for="head_of_department_id" :value="__('Head of Department')" />
            <x-ui.select id="head_of_department_id" name="head_of_department_id" placeholder="{{ __('No head assigned') }}">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected((string) old('head_of_department_id', $department?->head_of_department_id) === (string) $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </x-ui.select>
            <x-input-error :messages="$errors->get('head_of_department_id')" class="mt-1" />
        </div>
    </div>

    <div class="mt-5 grid grid-cols-1 gap-5 nav:grid-cols-12">
        <div class="hidden nav:col-span-4 nav:block"></div>
        <div class="flex flex-wrap items-center gap-1.5 nav:col-span-8">
            <x-ui.button type="submit" variant="success" class="mb-0 mr-0">
                {{ $isEditing ? __('Save Changes') : __('Create Department') }}
            </x-ui.button>
            <x-ui.button variant="primary" :href="route('departments.index')" class="mb-0 mr-0">
                {{ __('Cancel') }}
            </x-ui.button>
        </div>
    </div>
</form>
