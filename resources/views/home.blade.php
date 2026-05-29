<x-layout>

  <x-slot:title>
    Beranda - BestTop
  </x-slot:title>

  <body class="bg-slate-100 text-slate-900 antialiased">
    <div class="min-h-screen bg-gradient-to-b from-white via-slate-50 to-slate-100">

      <main id="beranda">

        <section class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">

          <div class="flex flex-col justify-center">
            <h1 class="max-w-xl text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
              Selamat datang di BestTop!
            </h1>

            <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
              Jelajahi produk laptop di katalog kami untuk mendapatkan tawaran menarik dan tentunya harga yang ramah dikantong!
            </p>

            <div class="mt-8 flex flex-col gap-4 sm:flex-row">
              <a href="/katalog" class="inline-flex items-center justify-center rounded-2xl bg-green-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-gray-500/20 transition hover:bg-green-700">
                Lihat Katalog
              </a>
            </div>

            <div class="mt-10 grid grid-cols-3 gap-4 max-w-xl">
              <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-2xl font-bold text-slate-900">
                    {{ $totalProduk }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Produk laptop</p>
              </div>

              <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-1xl font-bold text-slate-900 mt-1">07:00 - 18:00 WIB</p>
                <p class="mt-2 text-sm text-slate-500">Jam Operasional</p>
              </div>

              <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-2xl font-bold text-slate-900">24/7</p>
                <p class="mt-1 text-sm text-slate-500">Customer Service</p>
              </div>
            </div>
          </div>

          <div class="relative">
              <div class="absolute -inset-4 rounded-[2rem] bg-gray-200/50 blur-3xl"></div>
              <div class="relative overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-5 shadow-2xl shadow-slate-200/60">
                  <img src="{{ asset('img/home_img1.jpg') }}" alt="Image Home" class="w-full object-contain rounded-xl">
              </div>
          </div>

        </section>

        <!-- KATEGORI -->
        <section id="kategori" class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
          <div class="mb-6 flex items-end justify-between gap-4">
            <div>
              <h2 class="text-2xl font-bold text-slate-900">Pilih sesuai kebutuhan Anda</h2>
            </div>
          </div>

          <div class="grid gap-4 md:grid-cols-4">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:bg-slate-50">
              <div class="h-[200px] w-full overflow-hidden rounded-xl">
              <img src="{{ asset('img/home_img_college.jpg') }}" alt="Image Home (College)" class="h-full w-full object-cover">
              </div>
              <h3 class="mt-4 text-lg font-semibold text-slate-900">Untuk Kuliah</h3>
              <p class="mt-2 text-sm leading-6 text-slate-600">Ringan, hemat baterai, dan mudah dibawa ke mana saja.</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:bg-slate-50">
              <div class="h-[200px] w-full overflow-hidden rounded-xl">
              <img src="{{ asset('img/home_img_job.jpg') }}" alt="Image Home (Job)" class="h-full w-full object-cover">
              </div>
              <h3 class="mt-4 text-lg font-semibold text-slate-900">Untuk Kerja</h3>
              <p class="mt-2 text-sm leading-6 text-slate-600">Mampu dan stabil untuk multitasking, meeting online, dan produktivitas.</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:bg-slate-50">
              <div class="h-[200px] w-full overflow-hidden rounded-xl">
              <img src="{{ asset('img/home_img_editing.jpg') }}" alt="Image Home (Editing)" class="h-full w-full object-cover">
              </div>
              <h3 class="mt-4 text-lg font-semibold text-slate-900">Untuk Video dan Foto Editing</h3>
              <p class="mt-2 text-sm leading-6 text-slate-600">Performa tinggi untuk editing berat.</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:bg-slate-50">
              <div class="h-[200px] w-full overflow-hidden rounded-xl">
              <img src="{{ asset('img/home_img_gaming.jpg') }}" alt="Image Home (Gaming)" class="h-full w-full object-cover">
              </div>
              <h3 class="mt-4 text-lg font-semibold text-slate-900">Untuk Gaming</h3>
              <p class="mt-2 text-sm leading-6 text-slate-600">Performa lancar untuk pengalaman bermain yang imersif.</p>
            </div>

          </div>
        </section>

        <!-- PRODUK -->
        <section id="produk" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">

          <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
              <h2 class="text-2xl font-bold text-slate-900">Katalog Produk</h2>
            </div>

            <a href="/katalog" class="text-sm font-semibold text-gray-600 hover:text-gray-500">
              Telusuri produk lain →
            </a>
          </div>

          <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">

            @forelse ($produk as $laptop)
              <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                {{-- IMAGE --}}
                <div class="h-44 w-full bg-gradient-to-br from-slate-100 to-slate-200">
                  <img src="{{ $laptop->gambar_url }}"
                      alt="{{ $laptop->nama }}"
                      class="h-full w-full object-contain p-3">
                </div>

                {{-- CONTENT --}}
                <div class="flex flex-1 flex-col p-5">

                  <div class="flex items-start justify-between gap-4">
                    <h3 class="font-semibold text-slate-900">
                      {{ $laptop->nama }}
                    </h3>

                    <span class="text-xs font-semibold text-emerald-600 whitespace-nowrap">
                      Rp {{ number_format($laptop->harga, 0, ',', '.') }}
                    </span>
                  </div>

                  <p class="mt-2 text-sm text-slate-500">
                    {{ $laptop->spesifikasi }}
                  </p>

                  {{-- PUSH KE BAWAH --}}
                  <div class="mt-auto pt-4 space-y-1 border-t border-slate-100 text-sm">

                    <p class="font-semibold text-slate-900">
                      Stok: {{ $laptop->stok }}
                    </p>

                    <p class="font-semibold text-slate-900">
                      Kondisi: {{ $laptop->kondisi }}
                    </p>

                  </div>

                </div>

              </article>

            @empty
              <div class="col-span-full py-10 text-center text-sm text-slate-500">
                Belum ada data produk.
              </div>
            @endforelse

          </div>
        </section>

      </main>
    </div>
  </body>
  </html>

</x-layout>