<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                Tasks
            </h2>

            <div class="flex items-center gap-3">
                <a href="{{ route('recurring-tasks.index') }}"
                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 dark:focus:ring-offset-gray-800">
                    Recurring Tasks
                </a>

                @if ($tasks)
                    <a href="{{ route('tasks.create') }}"
                       class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        + New Task
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('success'))
                        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800
                                dark:border-green-800 dark:bg-green-900/30 dark:text-green-200">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Filters -->
                    <form method="GET" action="{{ route('tasks.index') }}" class="mb-6">
                        <div class="flex flex-wrap items-end gap-3">

                            <!-- Status -->
                            <div class="flex flex-col gap-1">
                                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Status
                                </label>
                                <select
                                    name="status"
                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm"
                                >
                                    <option value="">All</option>
                                    <option value="incomplete" @selected(request('status') === 'incomplete')>Incomplete</option>
                                    <option value="completed"  @selected(request('status') === 'completed')>Completed</option>
                                </select>
                            </div>

                            <!-- Category -->
                            <div class="flex flex-col gap-1">
                                <x-input-label
                                    for="category_id"
                                    value="Category"
                                    class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
                                />

                                <x-select-input
                                    name="category_id"
                                    id="category_id"
                                    class="text-sm"
                                >
                                    <option value="">{{ __('All Categories') }}</option>

                                    @foreach ($categories as $category)
                                        <option
                                            value="{{ $category->id }}"
                                            @selected(request('category_id') == $category->id)
                                        >
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </x-select-input>
                            </div>


                            <!-- Date From -->
                            <div class="flex flex-col gap-1">
                                <x-input-label
                                    for="date_from"
                                    value="From"
                                    class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
                                />

                                <x-input
                                    id="date_from"
                                    type="date"
                                    name="date_from"
                                    :value="request('date_from')"
                                    class="text-sm"
                                />
                            </div>


                            <!-- Date To -->
                            <div class="flex flex-col gap-1">
                                <x-input-label
                                    for="date_to"
                                    value="To"
                                    class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider"
                                />

                                <x-input
                                    id="date_to"
                                    type="date"
                                    name="date_to"
                                    :value="request('date_to')"
                                    class="text-sm"
                                />
                            </div>


                            <!-- Actions -->
                            <div class="flex items-center gap-2">
                                <x-primary-button>
                                    Filter
                                </x-primary-button>

                                @if (request()->hasAny(['status', 'category_id', 'date_from', 'date_to']))
                                    <a href="{{ route('tasks.index') }}"
                                       class="rounded-md px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                                        Reset
                                    </a>
                                @endif
                            </div>

                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Title
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Category
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Date
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Status
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($tasks as $task)
                                    <tr>
                                        <td class="px-4 py-3 font-medium">
                                            {{ $task->title }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                            {{ $task->category?->name ?? '—' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                            {{ $task->task_date?->format('M d, Y') ?? '—' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if ($task->completed_at)
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/40 dark:text-green-300">
                                                    Completed
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                                    Incomplete
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-3">

                                                <!-- Toggle completion -->
                                                <form action="{{ route('tasks.toggle', $task) }}"
                                                method="POST"
                                                class="inline">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="relative z-10 cursor-pointer text-sm font-medium transition">
                                                    {{ $task->completed_at ? 'Undo' : 'Complete' }}
                                                </button>
                                                </form>

                                                <a href="{{ route('tasks.edit', $task) }}"
                                                   class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                                                    Edit
                                                </a>

                                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        onclick="return confirm('Delete this task?')"
                                                        class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-500 dark:text-red-400">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5"
                                            class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                            <p>No tasks found.</p>

                                            <a href="{{ route('tasks.create') }}"
                                               class="mt-3 inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                                                Create your first task
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $tasks->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
