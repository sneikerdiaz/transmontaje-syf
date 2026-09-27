<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-full border border-brand-stone-deep/60 bg-white px-5 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-brand-ink shadow-sm transition ease-in-out duration-150 hover:border-brand-emerald hover:text-brand-emerald focus:outline-none focus:ring-2 focus:ring-brand-emerald focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
