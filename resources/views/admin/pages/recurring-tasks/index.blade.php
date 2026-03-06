<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                Recurring Tasks
            </h2>

            <div class="flex items-center gap-3">
                <a href="{{ route('tasks.index') }}"
                   class="rounded-md px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                    &larr; Back to Tasks
                </a>

                <a href="{{ route('recurring-tasks.create') }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    + New Recurring Task
                </a>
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
                                        Frequency
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Schedule
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Active
                                    </th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($recurringTasks as $recurringTask)
                                    <tr>
                                        <td class="px-4 py-3 font-medium">
                                            {{ $recurringTask->title }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                            {{ $recurringTask->category?->name ?? '—' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                            {{ ucfirst($recurringTask->frequency->value) }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                            @if ($recurringTask->frequency->value === 'weekly' && !empty($recurringTask->frequency_config['days']))
                                                {{ implode(', ', $recurringTask->frequency_config['days']) }}
                                            @elseif ($recurringTask->frequency->value === 'monthly' && isset($recurringTask->frequency_config['day_of_month']))
                                                Day {{ $recurringTask->frequency_config['day_of_month'] }}
                                            @else
                                                —
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                            @php
                                                $now = now()->toDateString();
                                                $isActive = (! $recurringTask->start_date || $recurringTask->start_date->toDateString() <= $now)
                                                    && (! $recurringTask->end_date || $recurringTask->end_date->toDateString() >= $now);
                                            @endphp

                                            @if ($isActive)
                                                <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/40 dark:text-green-300">
                                                    Active
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-right">
                                            <div class="flex items-center justify-end gap-3">
                                                <a href="{{ route('recurring-tasks.edit', $recurringTask) }}"
                                                   class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                                                    Edit
                                                </a>

                                                <form action="{{ route('recurring-tasks.destroy', $recurringTask) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        onclick="return confirm('Delete this recurring task?')"
                                                        class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-500 dark:text-red-400">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6"
                                            class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                            <p>No recurring tasks found.</p>

                                            <a href="{{ route('recurring-tasks.create') }}"
                                               class="mt-3 inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                                                Create your first recurring task
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $recurringTasks->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
