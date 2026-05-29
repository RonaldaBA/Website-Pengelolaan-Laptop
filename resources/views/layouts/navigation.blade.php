{{-- SIDEBAR --}}
<aside
    :class="navOpen ? 'w-64' : 'w-20'"
    class="fixed left-0 top-0 z-50 h-screen border-r border-slate-200 bg-white shadow-sm transition-all duration-300"
>
    <div class="flex h-full flex-col p-4">

        {{-- SIDEBAR HEADER --}}
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">

            <button
                @click="navOpen = !navOpen"
                class="rounded-xl border border-slate-200 bg-white p-2 text-slate-700 shadow-sm transition hover:bg-slate-50"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                    <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

        </div>

        {{-- NAVIGATION --}}
        <nav class="mt-5 space-y-2">

            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">

                <span>🏠</span>

                <span x-show="navOpen" x-transition>
                    Dashboard
                </span>

            </a>

            <a href="{{ route('dashboard.catalog') }}"
                class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">

                <span>🛍️</span>

                <span x-show="navOpen" x-transition>
                    Produk
                </span>

            </a>

            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100">

                <span>⚙️</span>

                <span x-show="navOpen" x-transition>
                    Pengaturan Akun
                </span>

            </a>

        </nav>

        {{-- SIDEBAR FOOTER --}}
        <div class="mt-auto border-t border-slate-200 pt-4">

            <div x-show="navOpen"
                    x-transition
                    class="text-xs text-slate-500">

                BestTop

            </div>

        </div>

    </div>
</aside>