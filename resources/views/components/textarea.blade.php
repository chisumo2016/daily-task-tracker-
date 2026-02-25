@props([
    'id',
    'name',
    'rows' => 4,
    'value' => null,
])

@php
    $value = old($name, $value);
@endphp

<textarea
    id="{{ $id }}"
    name="{{ $name }}"
    rows="{{ $rows }}"
    {{ $attributes->merge([
        'class' => 'mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300
                    focus:border-indigo-500 dark:focus:border-indigo-600
                    focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm'
    ]) }}
>{{ $value }}</textarea>
