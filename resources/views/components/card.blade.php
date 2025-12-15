<div
    {{ $attributes->merge([
        'class' => 'm-4 md:m-6 p-6 flex flex-col rounded-xl border border-gray-200 shadow-sm 
                   bg-white text-gray-800 
                   dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-200',
    ]) }}>
    {{ $slot }}
</div>
