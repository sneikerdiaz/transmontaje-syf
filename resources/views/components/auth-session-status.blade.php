@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-brand-stone/80 bg-white px-4 py-2 text-sm font-medium text-brand-ink-soft']) }}>
        {{ $status }}
    </div>
@endif
