<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
            Create Category
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="p-6">

                    <form method="POST" action="{{ route('categories.store') }}" x-data="{ submitting: false}" @submit="submitting = true">
                        @csrf

                        @include('admin.pages.categories._form')

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('categories.index') }}"
                               class="rounded-md px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700">
                                Cancel
                            </a>

                            <x-primary-button ::disbaled="submitting">
                               <span x-show="!submitting"> {{ __('Create Category') }}</span>
                               <span x-show="submitting" x-cloak> {{ __('Creating  Category') }}</span>
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
