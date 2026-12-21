@props(['type' => 'success'])
<div class="mb-5 rounded-md border px-4 py-3 text-sm font-medium {{ $type === 'error' ? 'border-red-300 bg-red-50 text-red-700' : 'border-green-300 bg-green-50 text-green-800' }}">{{ $slot }}</div>
