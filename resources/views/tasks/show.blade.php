<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        @can('manage-task', $task)
        <a href="{{ route('tasks.edit', $task) }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Edit Task
        </a>
        @endcan
    </x-page-header>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

        <h2>{{ $task->title }}</h2>

        <div class="mt-5 text-sm font-medium text-gray-500">Description</div>

        <div class="mt-1 text-gray-900">
            {{ $task->description ?? 'No description provided.' }}
        </div>

        <div class="mt-5 text-sm font-medium text-gray-500">Status</div>

        <div class="mt-1 text-gray-900">
            <span class="inline-block rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-800">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        <div class="mt-5 text-sm font-medium text-gray-500">Due Date</div>

        <div class="mt-1 text-gray-900">
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </div>

        <div class="mt-5 text-sm font-medium text-gray-500">Created At</div>

        <div class="mt-1 text-gray-900">
            {{ $task->created_at->format('M d, Y H:i') }}
        </div>

        <a href="{{ route('tasks.index') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">
            Back to Tasks
        </a>

    </div>

</x-layouts.app>