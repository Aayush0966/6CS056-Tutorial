<x-layouts.app title="Create Task">

    <x-page-header
        title="Create Task"
        description="Add a new task to your task manager" />

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">

        <form action="{{ route('tasks.store') }}" method="POST">

            @csrf

            <x-form.input
                label="Task Title"
                name="title" />

            <div class="mb-5">

                <label class="block text-sm font-semibold text-gray-700">Description</label>

                <textarea name="description"
                    class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">{{ old('description') }}</textarea>

                @error('description')
                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                @enderror

            </div>

            <div class="mb-5">

                <label class="block text-sm font-semibold text-gray-700">Status</label>

                <select name="status" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>

                </select>

                @error('status')
                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                @enderror

            </div>

            <x-form.input
                label="Due Date"
                name="due_date"
                type="date" />

            <x-button type="submit">
                Save Task
            </x-button>

            <a href="{{ route('tasks.index') }}"
                class="inline-flex cursor-pointer items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-300">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>