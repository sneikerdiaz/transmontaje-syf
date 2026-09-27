@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-brand-stone-deep/55 bg-white/95 shadow-sm focus:border-brand-emerald focus:ring-brand-emerald']) }}>
