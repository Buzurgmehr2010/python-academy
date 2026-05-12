@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-800 shadow-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-300'
            : 'inline-flex items-center rounded-full border border-transparent px-4 py-2 text-sm font-semibold text-slate-600 transition duration-150 ease-in-out hover:border-blue-200 hover:bg-white/80 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
