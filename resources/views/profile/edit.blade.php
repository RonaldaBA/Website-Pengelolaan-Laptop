<x-app-layout>

    <div x-data="{ navOpen: true }"
         class="min-h-screen bg-gradient-to-b from-white via-slate-50 to-slate-100 flex">

        {{-- SIDEBAR --}}
        @include('layouts.navigation')

        {{-- MAIN WRAPPER --}}
        <div class="flex-1 transition-all duration-300"
             :class="navOpen ? 'ml-64' : 'ml-20'">

            {{-- TOP HEADER --}}
            <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">

                <div class="flex items-center justify-between px-6 py-4">

                    {{-- KIRI --}}
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                            Pengaturan Akun
                        </h2>
                    </div>

                    {{-- KANAN --}}
                    <div class="flex items-center gap-4">

                        {{-- Tombol Home --}}
                        <a href="{{ url('/') }}"
                           class="inline-flex items-center gap-2 rounded-xl border bg-white px-3 py-2 text-sm font-medium text-gray-600 shadow-sm transition hover:text-gray-800 hover:shadow">
                            ← Kembali ke Beranda
                        </a>

                        {{-- Dropdown User --}}
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-2 rounded-xl border bg-white px-3 py-2 text-sm font-medium text-gray-600 shadow-sm transition hover:text-gray-800 hover:shadow">
                                    <span>{{ Auth::user()->name }}</span>
                                    <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                              clip-rule="evenodd" />
                                    </svg>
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
            <main class="mx-auto max-w-7xl space-y-6 px-6 py-8">

                {{-- PROFILE INFO --}}
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                {{-- DELETE ACCOUNT --}}
                {{-- <div class="rounded-[2rem] border border-red-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div> --}}
            </main>
        </div>
    </div>
</x-app-layout>