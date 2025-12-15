@props([
    'name' => 'role',
    'placeholder' => 'Pilih Role',
    'roles' => [],
])

<div>
    <select name="{{ $name }}" id="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'py-2.5 sm:py-3 px-4 block w-full rounded-lg border sm:text-sm
                        focus:border-blue-500 focus:ring-blue-500
                        disabled:opacity-50 disabled:pointer-events-none
                        bg-white text-gray-900
                        dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 
                        dark:placeholder-neutral-500 dark:focus:ring-neutral-600
                        ' . ($errors->has($name) ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : 'border-gray-300'),
        ]) }}
        wire:model.defer="{{ $name }}">
        <option value="">{{ $placeholder }}</option>
        @foreach ($roles as $role)
            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
        @endforeach
    </select>

    @error($name)
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>