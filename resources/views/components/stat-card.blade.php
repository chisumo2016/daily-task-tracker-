@php $classes = $colorClasses(); @endphp

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg']) }}>
    <div class="p-5">
        <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</p>

            <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $classes['icon_bg'] }}">
                <span class="h-4 w-4 {{ $classes['icon_text'] }}">
                    {{ $icon }}
                </span>
            </span>
        </div>

        <p class="mt-3 text-3xl font-bold {{ $classes['value'] }}">
            {{ $value }}
        </p>

        @if ($description)
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $description }}</p>
        @endif
    </div>
</div>
