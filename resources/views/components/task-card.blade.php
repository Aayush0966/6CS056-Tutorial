@props(['task'])
@php
    $badges = [
        'pending' => 'bg-amber-100 text-amber-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
    ];
@endphp
<article class="flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
    <div class="mb-3 flex items-start justify-between gap-3">
        <h2 class="text-lg font-bold text-gray-900">{{ $task->title }}</h2>
        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $badges[$task->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
    </div>
    <p class="mb-4 line-clamp-3 flex-1 text-sm leading-relaxed text-gray-600">{{ $task->description ?: 'No description provided.' }}</p>
    <p class="mb-5 text-sm text-gray-500">Due: <span class="font-medium text-gray-800">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</span></p>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('tasks.show', $task) }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-semibold text-gray-800 hover:bg-gray-100">View</a>
        @can('manage-task', $task)
            <a href="{{ route('tasks.edit', $task) }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">Edit</a>
            <button type="button" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-200" data-id="{{ $task->id }}" onclick="openDeleteModal(this)">Delete</button>
        @endcan
    </div>
</article>
