@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl border border-blue-200 bg-blue-50 px-4 py-2 text-start text-sm font-semibold text-blue-800 transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-300'
            : 'block w-full rounded-xl border border-transparent px-4 py-2 text-start text-sm font-semibold text-slate-600 transition duration-150 ease-in-out hover:border-blue-200 hover:bg-blue-50/60 hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
