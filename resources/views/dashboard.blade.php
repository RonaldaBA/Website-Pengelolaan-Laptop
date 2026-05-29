<x-app-layout>

    <div x-data="{ navOpen: true }"
         class="min-h-screen bg-gradient-to-b from-white via-slate-50 to-slate-100">

    @include('layouts.navigation')

    <div :class="navOpen ? 'ml-64' : 'ml-20'"
         class="transition-all duration-300">

        {{-- HEADER --}}
        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">

            <div class="flex items-center justify-between px-6 py-4">

                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Dashboard
                </h2>

                <div class="flex items-center gap-4">

                    <a href="{{ url('/') }}"
                       class="inline-flex items-center gap-2 rounded-xl border bg-white px-3 py-2 text-sm font-medium text-gray-600 shadow-sm hover:shadow">
                        ← Kembali ke Beranda
                    </a>

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-xl border bg-white px-3 py-2 text-sm font-medium text-gray-600 shadow-sm">
                                <span>{{ Auth::user()->name }}</span>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Pengaturan Akun
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>

                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="px-6 py-8">

            <div class="space-y-8">

                {{-- HERO --}}
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">

                    <h3 class="text-2xl font-bold text-slate-900">
                        Halo, {{ auth()->user()->name }}!
                    </h3>

                    <p class="mt-2 text-sm text-slate-600">
                        Anda dapat mengelola produk dan mengubah pengaturan akun.
                    </p>

                </div>

                {{-- STATISTICS --}}
                <div class="grid gap-6 md:grid-cols-2">

                    <div class="rounded-2xl border bg-white p-6 shadow-sm">
                        <p class="text-sm text-slate-500">Total Produk</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $totalProduk }}
                        </p>
                    </div>

                    <div class="rounded-2xl border bg-white p-6 shadow-sm">
                        <p class="text-sm text-slate-500">Jumlah Produk Stok Habis</p>
                        <p class="mt-2 text-3xl font-bold text-red-600">
                            {{ $stokHabis->count() }}
                        </p>
                    </div>
                </div>

                {{-- INFORMATION --}}
                <div class="grid gap-6 lg:grid-cols-2">

                    {{-- PRODUK BARU --}}
                    <div class="rounded-[2rem] border bg-white p-6 shadow-sm">

                        <h4 class="text-lg font-bold text-slate-900">
                            Produk Terbaru
                        </h4>

                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        @forelse ($produkBaru as $laptop)
                            <li class="flex items-center justify-between">
                                <span>&rsaquo; {{ $laptop->nama }}</span>

                            <span class="text-xs text-slate-400">
                                {{ $laptop->created_at->translatedFormat('H:i, j F Y') }}
                            </span>
                            </li>
                        @empty
                            <li class="text-slate-400">Tidak ada produk baru</li>
                        @endforelse
                    </ul>

                    </div>

                    {{-- STOK HABIS (TERJUAL) --}}
                    <div class="rounded-[2rem] border bg-white p-6 shadow-sm">

                        <h4 class="text-lg font-bold text-slate-900">
                            Produk Stok Habis
                        </h4>

                        <ul class="mt-4 space-y-2 text-sm text-slate-600">
                            @forelse ($stokHabis as $laptop)
                                <li>&rsaquo; {{ $laptop->nama }}</li>
                            @empty
                                <li class="text-slate-400">Tidak ada produk habis</li>
                            @endforelse
                        </ul>

                    </div>

                </div>

            </div>

        </main>

    </div>
    </div>

</x-app-layout>