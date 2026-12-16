@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3.5 py-2 rounded-full bg-blue-50 text-sm font-semibold leading-5 text-blue-700 ring-1 ring-inset ring-blue-200/80 focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-3.5 py-2 rounded-full text-sm font-medium leading-5 text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
