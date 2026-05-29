<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BestTop</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>

<body class="bg-slate-100 text-slate-900 antialiased">
  <div class="min-h-screen bg-gradient-to-b from-white via-slate-50 to-slate-100">

    {{-- HEADER --}}
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/90 backdrop-blur">
      <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="#" class="flex items-center gap-3">
          <div>
            <p class="text-base font-bold leading-none text-slate-900">BestTop</p>
          </div>
        </a>

        <nav class="hidden items-center gap-8 md:flex">
          <a href="/" class="text-sm font-medium text-slate-600 hover:text-slate-900">Beranda</a>
          <a href="/katalog" class="text-sm font-medium text-slate-600 hover:text-slate-900">Katalog</a>
          <a href="/kontak" class="text-sm font-medium text-slate-600 hover:text-slate-900">Kontak</a>
        </nav>

        <div class="flex items-center gap-3">
          <a href="{{ auth()->check() ? url('/dashboard') : url('/login') }}"
            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:border-gray-400 hover:text-gray-600 hover:bg-gray-50">
              {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
          </a>

          <button class="md:hidden rounded-xl border border-slate-200 bg-white p-2 text-slate-700" aria-label="Buka menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </header>

    {{-- CONTENT SLOT --}}
    <main>
      {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer id="kontak" class="border-t border-slate-200 bg-white/90">
      <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">

        <p class="text-sm text-slate-500">© 2026 BestTop</p>

        <div class="flex gap-4 text-sm">
          <a href="https://instagram.com">
            <img src="{{ asset('icon/instagram.png') }}" alt="Instagram" class="h-[30px]">
          </a>
          <a href="https://whatsapp.com">
            <img src="{{ asset('icon/whatsapp.png') }}" alt="WhatsApp" class="h-[30px]">
          </a>
          <a href="https://youtube.com">
            <img src="{{ asset('icon/youtube.png') }}" alt="YouTube" class="h-[30px]">
          </a>
        </div>

      </div>
    </footer>

  </div>
</body>
</html>