@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-brand-emerald bg-brand-mint-soft py-2 ps-3 pe-4 text-start text-base font-semibold text-brand-ink focus:border-brand-emerald focus:bg-brand-mint-soft focus:text-brand-ink focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-semibold text-brand-ink-soft hover:border-brand-stone-deep hover:bg-white hover:text-brand-emerald focus:border-brand-stone-deep focus:bg-white focus:text-brand-emerald focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
