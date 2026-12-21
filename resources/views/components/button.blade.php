@props(['type' => 'button', 'variant' => 'primary'])
@php
    $variants = [
        'primary' => 'bg-brand-500 text-white hover:bg-brand-600',
        'secondary' => 'bg-gray-200 text-gray-800 hover:bg-gray-300',
        'danger' => 'bg-red-100 text-red-700 hover:bg-red-200',
        'outline' => 'border border-gray-300 bg-white text-gray-800 hover:bg-gray-100',
    ];
@endphp
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold ' . ($variants[$variant] ?? $variants['primary'])]) }}>{{ $slot }}</button>
