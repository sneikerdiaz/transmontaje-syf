<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-full border border-transparent bg-gradient-to-r from-brand-pine to-brand-emerald px-5 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-sm transition ease-in-out duration-150 hover:-translate-y-0.5 hover:from-brand-emerald hover:to-brand-pine focus:outline-none focus:ring-2 focus:ring-brand-emerald focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
