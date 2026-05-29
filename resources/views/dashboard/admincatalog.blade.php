<x-app-layout>

    <div x-data="{ navOpen: true }"
         class="min-h-screen bg-gradient-to-b from-white via-slate-50 to-slate-100 flex">

        {{-- SIDEBAR --}}
        @include('layouts.navigation')

        {{-- MAIN WRAPPER --}}
        <div class="flex-1 transition-all duration-300"
             :class="navOpen ? 'ml-64' : 'ml-20'">

            {{-- HEADER HALAMAN --}}
        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">

            <div class="flex items-center justify-between px-6 py-4">

                {{-- KIRI --}}
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                        Kelola Produk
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
            <main class="mx-auto max-w-7xl px-6 py-8">

                <div class="space-y-6">

                    @if (session('success'))
                        <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-green-700 shadow-sm">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold">
                                    {{ session('success') }}
                                </p>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-700 shadow-sm">
                            <p class="text-sm font-semibold">
                                {{ session('error') }}
                            </p>
                        </div>
                    @endif

                    {{-- BOX HEADER --}}
                    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                            <div>
                                <h1 class="mt-1 text-2xl font-bold text-slate-900">Daftar Produk</h1>
                                <p class="mt-2 text-sm text-slate-600">
                                    Berikut adalah tabel data laptop yang tersedia di katalog.
                                </p>
                            </div>

                            <div class="flex flex-col gap-3 sm:flex-row">

                            <form method="GET" action="{{ url('/dashboard/catalog') }}">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                                    {{-- INPUT --}}
                                    <div class="relative">
                                        <input type="text"
                                            name="search"
                                            value="{{ request('search') }}"
                                            placeholder="Cari laptop..."
                                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pl-11 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 sm:w-72">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-4.35-4.35m1.85-5.15a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z"/>
                                        </svg>
                                    </div>

                                    {{-- BUTTON SEARCH --}}
                                    <button type="submit"
                                            class="inline-flex items-center justify-center rounded-2xl bg-green-500 px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-green-700">
                                        Cari
                                    </button>

                                </div>
                            </form>
                            
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        
                        <a href="{{ route('dashboard.catalog.create') }}"
                        class="inline-flex items-center justify-center rounded-2xl bg-green-500 px-5 py-3 text-sm font-semibold text-white shadow-lg hover:bg-green-700">
                            + Tambah Produk
                        </a>

                    </div>

                    {{-- TABLE --}}
                    <div class="overflow-hidden border border-slate-200 bg-white shadow-sm">

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">

                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">ID</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Gambar</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Nama</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Spesifikasi</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Stok</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Kondisi</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Harga</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Kelola Stok</th>
                                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase text-slate-500">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-200">

                                    @forelse ($laptops as $laptop)
                                        <tr class="hover:bg-slate-50">

                                            <td class="px-6 py-4 text-sm text-slate-600">
                                                {{ $laptop->id }}
                                            </td>

                                            <td class="px-6 py-4 text-sm text-slate-600">
                                                <img src="{{ $laptop->gambar_url }}"
                                                    alt="{{ $laptop->nama }}"
                                                    class="h-[100px] w-[100px] object-contain">
                                            </td>

                                            <td class="px-6 py-4 text-sm font-medium text-slate-900">
                                                {{ $laptop->nama }}
                                            </td>

                                            <td class="px-6 py-4 text-sm text-slate-600">
                                                {{ $laptop->spesifikasi }}
                                            </td>

                                            <td class="px-6 py-4 text-sm text-slate-600">
                                                {{ $laptop->stok }}
                                            </td>

                                            <td class="px-6 py-4 text-sm font-medium text-slate-900">
                                                {{ $laptop->kondisi }}
                                            </td>

                                            <td class="px-6 py-4 text-sm font-semibold text-emerald-600">
                                                Rp {{ number_format($laptop->harga, 0, ',', '.') }}
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <div class="flex gap-2">

                                                <form action="{{ route('dashboard.catalog.increase', $laptop->id) }}" method="POST"
                                                    onsubmit="return confirm('Tambah stok +1?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-xl bg-green-50 px-3 py-2 text-xs font-semibold text-green-600 hover:bg-green-100">
                                                        Tambah Stok
                                                    </button>
                                                </form>


                                                <form action="{{ route('dashboard.catalog.decrease', $laptop->id) }}" method="POST"
                                                    onsubmit="return confirm('Kurangi stok -1?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-100">
                                                        Kurangi Stok
                                                    </button>
                                                </form>
                                                </div>
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <div class="flex gap-2">
                                                    <a href="{{ route('dashboard.catalog.edit', $laptop->id) }}"
                                                    class="rounded-xl bg-orange-50 px-3 py-2 text-xs font-semibold text-orange-600 hover:bg-orange-100">
                                                        Edit
                                                    </a>

                                                <form action="{{ route('dashboard.catalog.destroy', $laptop->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="rounded-xl bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100">
                                                        Hapus
                                                    </button>

                                                </form>
                                                </div>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                                Belum ada data laptop.
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>

            </main>

        </div>

    </div>

</x-app-layout>