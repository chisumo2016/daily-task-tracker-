<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                Edit Recurring Task
            </h2>

            <a href="{{ route('recurring-tasks.index') }}"
               class="rounded-md px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                &larr; Back to Recurring Tasks
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('recurring-tasks.update', $recurringTask) }}">
                        @csrf
                        @method('PUT')

                        @include('admin.pages.recurring-tasks._form')

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('recurring-tasks.index') }}"
                               class="rounded-md px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                                Cancel
                            </a>

                            <x-primary-button>
                                {{ __('Update Recurring Task') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
