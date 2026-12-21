@props(['id' => 'modal', 'title' => ''])
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 [&.open]:flex" id="{{ $id }}">
    <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
        <div class="modal-header mb-4 flex items-start justify-between gap-4">
            <h2 class="text-lg font-bold text-gray-900">{{ $title }}</h2>
            <button type="button" class="modal-close cursor-pointer text-2xl leading-none text-gray-500 hover:text-gray-900">&times;</button>
        </div>
        <div class="modal-body text-sm text-gray-700"></div>
    </div>
</div>
