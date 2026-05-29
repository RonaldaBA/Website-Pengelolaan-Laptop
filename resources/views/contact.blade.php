<x-layout>

  <x-slot:title>
    Kontak - BestTop
  </x-slot:title>

  <main class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">

    {{-- HEADER SECTION --}}
    <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
      <div class="text-center">
        <h1 class="mt-1 text-3xl font-bold text-slate-900">Kontak Kami</h1>
      </div>
    </section>

    {{-- CONTACT CONTENT --}}
    <section class="mt-8 grid">

      {{-- INFO --}}
      <div class="space-y-6">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="text-lg font-bold text-slate-900">Informasi Kontak</h2>

          <div class="mt-4 space-y-3 text-sm text-slate-600">
            <p>📍 Ngaliyan, Kota Semarang, Jawa Tengah</p>
            <p>📞 +62 123-456-789</p>
            <p>✉️ support@besttop.com</p>
          </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="text-lg font-bold text-slate-900">Jam Operasional</h2>

          <div class="mt-4 text-sm text-slate-600 space-y-2">
            <p>Senin - Jumat: 07:00 - 18:00 WIB</p>
            <p>Sabtu & Minggu: Tutup</p>
          </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
          <h2 class="text-lg font-bold text-slate-900">Media Sosial</h2>

        <div class="mt-4 flex flex-col gap-2">
        
        <a href="https://instagram.com" class="flex items-center gap-3 hover:opacity-80">
            <img src="{{ asset('icon/instagram.png') }}" class="h-[32px]" alt="Instagram">
            <span class="text-sm text-slate-600">@besttop</span>
        </a>

        <a href="https://youtube.com" class="flex items-center gap-3 hover:opacity-80">
            <img src="{{ asset('icon/youtube.png') }}" class="h-[32px]" alt="YouTube">
            <span class="text-sm text-slate-600">BestTop Official</span>
        </a>

        </div>

      </div>

    </section>

  </main>

</x-layout>