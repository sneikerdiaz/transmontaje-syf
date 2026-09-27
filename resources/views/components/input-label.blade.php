@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold uppercase tracking-[0.08em] text-brand-ink-soft']) }}>
    {{ $value ?? $slot }}
</label>
