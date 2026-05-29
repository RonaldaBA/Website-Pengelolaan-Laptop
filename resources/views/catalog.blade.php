<x-layout>

  <x-slot:title>
    Katalog Laptop - BestTop
  </x-slot:title>

  <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

    {{-- SEARCH --}}
    <form method="GET" action="{{ url('/katalog') }}">
      <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

          <div class="w-full relative">
            <input
              type="text"
              name="search"
              value="{{ request('search') }}"
              placeholder="Cari laptop..."
              class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pl-11 text-sm text-slate-700 outline-none placeholder:text-slate-400 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
            >

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35m1.85-5.15a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
            </svg>
          </div>

          <button type="submit"
                  class="rounded-2xl bg-green-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-green-700">
            Cari
          </button>

        </div>

      </section>
    </form>

    {{-- HEADER --}}
    <section id="produk" class="mt-8">

      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-bold text-slate-900">Daftar Produk</h2>

        <p class="text-sm text-slate-500">
          Total {{ $laptops->count() }} produk
        </p>
      </div>

      {{-- LIST --}}
      <div class="space-y-4">

        @forelse ($laptops as $laptop)

          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

              <div class="flex items-center gap-4">

              <img src="{{ $laptop->gambar_url }}"
                  alt="{{ $laptop->nama }}"
                  class="h-[100px] w-[100px] object-contain">

                <div>
                  <h3 class="font-semibold text-slate-900">
                    {{ $laptop->nama }}
                  </h3>

                  <p class="mt-1 text-sm text-slate-500">
                    {{ $laptop->spesifikasi }}
                  </p>
                </div>

              </div>

              <div class="sm:text-right">
                <p class="text-sm font-bold text-emerald-600">
                  Rp {{ number_format($laptop->harga, 0, ',', '.') }}
                </p>

                <p class="text-xs text-slate-500">
                  Stok: {{ $laptop->stok }}
                </p>

                <p class="text-xs text-slate-500">
                  Kondisi: {{ $laptop->kondisi }}
                </p>

              </div>

            </div>

          </div>

        @empty

          <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500">
            Laptop tidak ditemukan.
          </div>

        @endforelse

      </div>
    </section>
  </main>
</x-layout>