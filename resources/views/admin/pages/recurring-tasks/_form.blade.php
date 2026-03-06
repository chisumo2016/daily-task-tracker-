<div
    class="space-y-6"
    x-data="{
        frequency: '{{ old('frequency', $recurringTask->frequency?->value ?? '') }}',
        days: {{ json_encode(old('days', $recurringTask->frequency_config['days'] ?? [])) }},
        dayOfMonth: '{{ old('day_of_month', $recurringTask->frequency_config['day_of_month'] ?? 1) }}'
    }"
>
    <!-- Title -->
    <div>
        <x-input-label for="title" :value="__('Title')" />

        <x-text-input
            id="title"
            name="title"
            type="text"
            class="mt-1 block w-full"
            :value="old('title', $recurringTask->title ?? '')"
            autofocus
        />
        <x-input-error class="mt-2" :messages="$errors->get('title')" />
    </div>

    <!-- Description -->
    <div>
        <x-input-label for="description" :value="__('Description')" />
        <x-textarea
            id="description"
            name="description"
            :value="$recurringTask->description ?? null"
            rows="4"
        />
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    <!-- Category -->
    <div>
        <x-input-label for="category_uuid" :value="__('Category')" />

        <x-select-input id="category_uuid" name="category_uuid">
            <option value="">— No Category —</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->uuid }}"
                    @selected(old('category_uuid', $recurringTask->category?->uuid) === $category->uuid)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </x-select-input>

        <x-input-error class="mt-2" :messages="$errors->get('category_uuid')" />
    </div>

    <!-- Frequency -->
    <div>
        <x-input-label for="frequency" :value="__('Frequency')" />

        <x-select-input id="frequency" name="frequency" x-model="frequency">
            <option value="">— Select Frequency —</option>

            @foreach ($frequencies as $freq)
                <option value="{{ $freq->value }}">{{ ucfirst($freq->value) }}</option>
            @endforeach
        </x-select-input>

        <x-input-error class="mt-2" :messages="$errors->get('frequency')" />
    </div>

    <!-- Weekly: day checkboxes -->
    <div x-show="frequency === 'weekly'" x-cloak>
        <x-input-label :value="__('Days of the Week')" />

        <div class="mt-2 flex flex-wrap gap-3">
            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                <label class="flex cursor-pointer items-center gap-1.5">
                    <input
                        type="checkbox"
                        name="days[]"
                        value="{{ $day }}"
                        x-model="days"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:focus:ring-indigo-600"
                    />
                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ $day }}</span>
                </label>
            @endforeach
        </div>

        <x-input-error class="mt-2" :messages="$errors->get('days')" />
    </div>

    <!-- Monthly: day of month -->
    <div x-show="frequency === 'monthly'" x-cloak>
        <x-input-label for="day_of_month" :value="__('Day of Month')" />

        <x-text-input
            id="day_of_month"
            name="day_of_month"
            type="number"
            min="1"
            max="31"
            class="mt-1 block w-32"
            x-model="dayOfMonth"
        />

        <x-input-error class="mt-2" :messages="$errors->get('day_of_month')" />
    </div>

    <!-- Start Date -->
    <div>
        <x-input-label for="start_date" :value="__('Start Date (optional)')" />

        <x-text-input
            id="start_date"
            name="start_date"
            type="date"
            class="mt-1 block w-full"
            :value="old('start_date', $recurringTask->start_date?->format('Y-m-d') ?? '')"
        />

        <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
    </div>

    <!-- End Date -->
    <div>
        <x-input-label for="end_date" :value="__('End Date (optional)')" />

        <x-text-input
            id="end_date"
            name="end_date"
            type="date"
            class="mt-1 block w-full"
            :value="old('end_date', $recurringTask->end_date?->format('Y-m-d') ?? '')"
        />

        <x-input-error class="mt-2" :messages="$errors->get('end_date')" />
    </div>
</div>
