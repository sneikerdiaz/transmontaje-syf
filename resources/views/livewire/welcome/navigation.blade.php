<nav class="-mx-3 flex flex-1 justify-end">
    @auth
        <a
            href="{{ url('/dashboard') }}"
            class="rounded-full bg-gradient-to-r from-brand-emerald to-brand-pine px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-white shadow-sm transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
        >
            Dashboard
        </a>
    @else
        <a
            href="{{ route('login') }}"
            class="rounded-full border border-brand-emerald/55 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-brand-emerald transition hover:border-blue-500 hover:bg-blue-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
        >
            Log in
        </a>

        @if (Route::has('register'))
            <a
                href="{{ route('register') }}"
                class="ms-2 rounded-full border border-brand-stone-deep/55 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-brand-ink transition hover:border-blue-500 hover:text-brand-emerald focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
            >
                Register
            </a>
        @endif
    @endauth
</nav>
