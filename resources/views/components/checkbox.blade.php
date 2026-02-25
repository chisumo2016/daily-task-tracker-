@props([
    'id',
    'name',
    'value' => 1,
    'checked' => false,
])

@php
    $isChecked = old($name, $checked);
@endphp

{{-- Hidden input ensures "false" is sent when unchecked --}}
<input type="hidden" name="{{ $name }}" value="0">

<input
    type="checkbox"
    id="{{ $id }}"
    name="{{ $name }}"
    value="{{ $value }}"
    @checked($isChecked)
    {{ $attributes->merge([
        'class' => 'rounded border-gray-300 dark:border-gray-700 text-indigo-600
                    shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600
                    dark:bg-gray-900'
    ]) }}
>
