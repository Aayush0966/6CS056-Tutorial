<x-layouts.app title="All Tasks">
    <x-page-header title="All Tasks" description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">+ Create Task</a>
    </x-page-header>
    @if(session('success'))
        <x-alert>{{ session('success') }}</x-alert>
    @endif
    @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif
    <x-searchbar id="search" placeholder="Search tasks..." />
    <div id="task-grid" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($tasks as $task)
            <x-task-card :task="$task" />
        @empty
            <div class="rounded-lg border border-gray-200 bg-white p-10 text-center text-gray-500 md:col-span-2 lg:col-span-3">
                <h3 class="font-semibold text-gray-900">No tasks found</h3>
                <p class="mt-1 text-sm">Create your first task to get started.</p>
            </div>
        @endforelse
    </div>
    <div id="pagination">
        <x-pagination :paginator="$tasks" />
    </div>
    <x-modal id="task-modal" />
    @push('scripts')
        <script src="/js/tasks.js"></script>
    @endpush
</x-layouts.app>
