<form id="delete-confirmation" method="POST" data-mode="delete">
    @csrf
    @method('DELETE')

    <p>Are you sure you want to delete this task?</p>

    <div class="mt-5 text-sm font-medium text-gray-500">Task</div>
    <div class="mt-1 text-gray-900">{{ $task->title }}</div>

    <p>This action cannot be undone.</p>

    <div class="mt-5 flex flex-wrap gap-2">
        <button id="delete-button" data-id="{{ $task->id }}" type="button"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-red-100 px-3 py-1.5 text-sm font-semibold text-red-700 hover:bg-red-200" onclick="confirmDelete(this)">
            Yes, Delete
        </button>
        <button type="button" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300" data-modal-close>
            Cancel
        </button>
    </div>
</form>
