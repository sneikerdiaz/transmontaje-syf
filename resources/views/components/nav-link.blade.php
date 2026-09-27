@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-brand-emerald text-sm font-semibold leading-5 text-brand-ink focus:border-brand-emerald focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-semibold leading-5 text-brand-ink-soft hover:text-brand-emerald hover:border-brand-stone-deep focus:border-brand-stone-deep focus:outline-none focus:text-brand-emerald transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
