<div class="space-y-6">
    <!-- Title -->
    <div>
        <x-input-label for="title" :value="__('Title')" />

        <x-text-input
            id="title"
            name="title"
            type="text"
            class="mt-1 block w-full"
            :value="old('title', $task->title ?? '')"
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
                :value="$task->description ?? null"
                rows="4"
            />
            <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    <!-- Category -->
    <div>
        <x-input-label for="category_id" :value="__('Category')" />

        <x-select-input id="category_uuid" name="category_uuid">
            <option value="">— No Category —</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->uuid }}"
                    @selected(old('category_uuid', $task->category?->uuid) === $category->uuid)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </x-select-input>


        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
    </div>

    <!-- Task Date -->
    <div>
        <x-input-label for="task_date" :value="__('Task Date')" />

        <x-text-input
            id="task_date"
            name="task_date"
            type="date"
            class="mt-1 block w-full"
            :value="old('task_date', ($task->task_date ?? null)?->format('Y-m-d') ?? '')"
        />

        <x-input-error class="mt-2" :messages="$errors->get('task_date')" />
    </div>

    <!-- Is Recurring -->
    <div class="flex items-center gap-2">
        <x-input-label for="is_recurring" :value="__('Recurring task')" />
        <x-checkbox
            id="is_recurring"
            name="is_recurring"
            :checked="$task->is_recurring ?? false"
        />
        <x-input-error class="mt-2" :messages="$errors->get('is_recurring')" />
    </div>
</div>
