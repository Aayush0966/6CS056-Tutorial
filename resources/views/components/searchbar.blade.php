@props(['id' => 'search', 'placeholder' => 'Search...'])
<input type="text" id="{{ $id }}" class="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 mb-5" placeholder="{{ $placeholder }}" value="{{ request('search') }}">
