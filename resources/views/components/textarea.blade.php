<div>
    <div>
    @props([
        'name' => null,
        'id' => null,
        'placeholder' => '',
        'value' => '',
        'rows' => 4,
    ])

    <textarea name="{{ $name }}" id="{{ $id ?? $name }}" rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge([
            'class' =>
                'mb-2 py-2.5 sm:py-3 px-4 block w-full rounded-lg border sm:text-sm
                focus:ring-1 focus:outline-none
                ' .
                ($errors->has($name)
                    ? 'border-red-500 text-red-600 placeholder-red-400 focus:border-red-500 focus:ring-red-500 
                       dark:border-red-400 dark:text-red-400 dark:placeholder-red-400 dark:focus:ring-red-500'
                    : 'border-gray-300 text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500 
                       dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-200 dark:placeholder-neutral-500 dark:focus:ring-neutral-600'),
        ]) }}>{{ old($name, $value) }}</textarea>

    {{-- Error message --}}
    @error($name)
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

</div>