<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-white via-slate-50 to-slate-100">

        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                        Edit Laptop
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Perbarui data laptop.
                    </p>
                </div>

            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-8">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <form method="POST"
                      action="{{ route('dashboard.catalog.update', $laptop->id) }}"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- GAMBAR --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Gambar Laptop</label>

                        <div class="mt-2 flex items-center gap-4">
                            <img src="{{ $laptop->gambar_url }}" alt="{{ $laptop->nama }}"
                                class="h-20 w-20 rounded-xl object-cover border border-slate-200">

                            <input type="file" name="gambar"
                                   class="w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold hover:file:bg-slate-200">

                        </div>

                        @error('gambar')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Laptop</label>
                        <input type="text" name="nama"
                               value="{{ old('nama', $laptop->nama) }}"
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                        @error('nama')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SPESIFIKASI --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Spesifikasi</label>
                        <textarea name="spesifikasi" rows="4"
                                  class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">{{ old('spesifikasi', $laptop->spesifikasi) }}</textarea>
                        @error('spesifikasi')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- GRID --}}
                    <div class="grid gap-6 sm:grid-cols-3">

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Stok</label>
                            <input type="number" name="stok" min="0"
                                   value="{{ old('stok', $laptop->stok) }}"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                            @error('stok')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Harga</label>
                            <input type="number" name="harga" min="0"
                                   value="{{ old('harga', $laptop->harga) }}"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                            @error('harga')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Kondisi</label>
                            <select name="kondisi"
                                    class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">

                                <option value="Baru" {{ old('kondisi', $laptop->kondisi) == 'Baru' ? 'selected' : '' }}>
                                    Baru
                                </option>

                                <option value="Bekas" {{ old('kondisi', $laptop->kondisi) == 'Bekas' ? 'selected' : '' }}>
                                    Bekas
                                </option>

                            </select>
                            @error('kondisi')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="flex items-center justify-end gap-3">

                        <a href="{{ route('dashboard.catalog') }}"
                           class="rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-2xl bg-orange-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/20 transition hover:bg-orange-700">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>
        </main>
    </div>
</x-app-layout>