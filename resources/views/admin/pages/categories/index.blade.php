<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                Categories
            </h2>

           @if($categories->isNotEmpty())
                <a href="{{ route('categories.create') }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                    + New Category
                </a>
           @endif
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
                                    Name
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Created At
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Updated At
                                </th>

                                <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    Actions
                                </th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($categories as $category)
                                <tr>
                                    <td class="px-4 py-3">
                                        {{ $category->name }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $category->created_at?->format('M d, Y g:i A')?? '-'}}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                        {{ $category->updated_at?->format('M d, Y g:i A') ?? '-'}}
                                    </td>

                                    <td class="px-4 py-3 text-right space-x-2">
                                        <a href="{{ route('categories.edit', $category) }}"
                                           class="text-sm font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                                            Edit
                                        </a>

                                        <form action="{{ route('categories.destroy', $category) }}"
                                              method="POST"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                onclick="return confirm('Delete this category?')"
                                                class="cursor-pointer text-sm font-medium text-red-600 hover:text-red-500 dark:text-red-400">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3"
                                        class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                        <p>No categories found.</p>

                                        <a href="{{ route('categories.create') }}"
                                           class="mt-3 inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                                              Create your first category
                                        </a>
                                    </td>
                            @endforelse
                            </tbody>

                        </table>
                    </div>
                    <div class="mt-6">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
