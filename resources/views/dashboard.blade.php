<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
            Dashboard
        </h2>
        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
            {{ now()->format('l, M d') }}
        </p>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800
                        dark:border-green-800 dark:bg-green-900/30 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Quick Links -->
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">

                <a href="{{ route('tasks.index') }}"
                   class="flex items-center gap-3 rounded-lg bg-white px-4 py-3 shadow-sm transition hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-indigo-50 dark:bg-indigo-900/40">
                        <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Tasks</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $stats['pending_total'] }} pending</p>
                    </div>
                </a>

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 rounded-lg bg-white px-4 py-3 shadow-sm transition hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-purple-50 dark:bg-purple-900/40">
                        <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Categories</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Manage labels</p>
                    </div>
                </a>

                <a href="{{ route('recurring-tasks.index') }}"
                   class="flex items-center gap-3 rounded-lg bg-white px-4 py-3 shadow-sm transition hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-700">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-teal-50 dark:bg-teal-900/40">
                        <svg class="h-5 w-5 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Recurring</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Task templates</p>
                    </div>
                </a>

                <a href="{{ route('tasks.create') }}"
                   class="flex items-center gap-3 rounded-lg bg-indigo-600 px-4 py-3 shadow-sm transition hover:bg-indigo-500">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-indigo-500">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-medium text-white">New Task</p>
                        <p class="text-xs text-indigo-200">Create quickly</p>
                    </div>
                </a>

            </div>

            <!-- Stat Cards -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">

                <x-stat-card
                    label="Overdue"
                    :value="$stats['overdue']"
                    description="Tasks past due date"
                    color="red"
                    :highlight="$stats['overdue'] > 0"
                >
                    <x-slot name="icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </x-slot>
                </x-stat-card>

                <x-stat-card
                    label="Done Today"
                    :value="$stats['completed_today']"
                    description="Completed today"
                    color="green"
                >
                    <x-slot name="icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </x-slot>
                </x-stat-card>

                <x-stat-card
                    label="Last 7 Days"
                    :value="$stats['completed_last_7']"
                    description="Completed this week"
                    color="indigo"
                >
                    <x-slot name="icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5" />
                        </svg>
                    </x-slot>
                </x-stat-card>

                <x-stat-card
                    label="Pending"
                    :value="$stats['pending_total']"
                    description="Total incomplete"
                    color="amber"
                >
                    <x-slot name="icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </x-slot>
                </x-stat-card>

            </div>

            <!-- Tasks Grid -->
            <div class="{{ $overdueTasks->isNotEmpty() ? 'grid grid-cols-1 gap-6 lg:grid-cols-2' : '' }}">

                <!-- Overdue Tasks (hidden when empty) -->
                @if ($overdueTasks->isNotEmpty())
                    <div class="overflow-hidden rounded-lg border border-red-200 bg-white shadow-sm dark:border-red-800/50 dark:bg-gray-800">
                        <div class="flex items-center gap-2 border-b border-red-200 bg-red-50 px-5 py-4 dark:border-red-800/50 dark:bg-red-900/20">
                            <svg class="h-4 w-4 shrink-0 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <h3 class="text-sm font-semibold text-red-700 dark:text-red-300">
                                Overdue Tasks
                                <span class="ml-1.5 inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700 dark:bg-red-900/60 dark:text-red-300">
                                    {{ $stats['overdue'] }}
                                </span>
                            </h3>
                        </div>

                        <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($overdueTasks as $task)
                                <li class="flex items-start justify-between gap-3 px-5 py-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $task->title }}
                                        </p>
                                        <div class="mt-0.5 flex items-center gap-2">
                                            <span class="text-xs font-medium text-red-600 dark:text-red-400">
                                                {{ $task->task_date->format('M d') }}
                                                &mdash; {{ $task->task_date->diffForHumans() }}
                                            </span>
                                            @if ($task->category)
                                                <span class="text-xs text-gray-400 dark:text-gray-500">· {{ $task->category->name }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="shrink-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="cursor-pointer rounded-md bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100 dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/60">
                                            Complete
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>

                        <div class="border-t border-gray-100 px-5 py-3 dark:border-gray-700">
                            <div class="flex items-center justify-between gap-4">
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $overdueTasks->links() }}
                                </div>
                                <a href="{{ route('tasks.index', ['status' => 'incomplete']) }}"
                                   class="shrink-0 text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                                    View all &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Today's Tasks -->
                <div class="overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                    <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-indigo-500 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5m-9-6h.008v.008H12V9zm0 3.75h.008v.008H12v-.008zm0 3.75h.008v.008H12v-.008zm-3.75-3.75h.008v.008H8.25v-.008zm0 3.75h.008v.008H8.25v-.008zm7.5-7.5h.008v.008h-.008v-.008zm0 3.75h.008v.008h-.008v-.008zm0 3.75h.008v.008h-.008v-.008z" />
                            </svg>
                            <h3 class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                                Today's Tasks
                            </h3>
                        </div>

                        <a href="{{ route('tasks.create') }}"
                           class="text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                            + Add task
                        </a>
                    </div>

                    @if ($todayTasks->isEmpty())
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400">No tasks scheduled for today.</p>
                            <a href="{{ route('tasks.create') }}"
                               class="mt-3 inline-flex items-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-500">
                                Create a task
                            </a>
                        </div>
                    @else
                        @php
                            $pending = $todayTasks->filter(fn ($t) => ! $t->completed_at);
                            $done    = $todayTasks->filter(fn ($t) => $t->completed_at);
                        @endphp

                        <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach ($pending as $task)
                                <li class="flex items-start justify-between gap-3 px-5 py-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $task->title }}
                                        </p>
                                        @if ($task->category)
                                            <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">{{ $task->category->name }}</p>
                                        @endif
                                    </div>

                                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="shrink-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="cursor-pointer rounded-md bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                                            Complete
                                        </button>
                                    </form>
                                </li>
                            @endforeach

                            @if ($done->isNotEmpty())
                                <li class="px-5 py-2">
                                    <p class="text-xs font-medium uppercase tracking-wider text-gray-400 dark:text-gray-500">Completed</p>
                                </li>

                                @foreach ($done as $task)
                                    <li class="flex items-start justify-between gap-3 px-5 py-3 opacity-60">
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-medium text-gray-500 line-through dark:text-gray-400">
                                                {{ $task->title }}
                                            </p>
                                            @if ($task->category)
                                                <p class="mt-0.5 text-xs text-gray-400 dark:text-gray-500">{{ $task->category->name }}</p>
                                            @endif
                                        </div>

                                        <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="shrink-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="cursor-pointer rounded-md px-2.5 py-1 text-xs font-medium text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300">
                                                Undo
                                            </button>
                                        </form>
                                    </li>
                                @endforeach
                            @endif
                        </ul>

                        <div class="border-t border-gray-100 px-5 py-3 dark:border-gray-700">
                            <div class="flex items-center justify-between gap-4">
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $todayTasks->links() }}
                                </div>
                                <a href="{{ route('tasks.index') }}"
                                   class="shrink-0 text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                                    All tasks &rarr;
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
