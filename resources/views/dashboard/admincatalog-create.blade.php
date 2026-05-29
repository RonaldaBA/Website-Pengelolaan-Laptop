<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-white via-slate-50 to-slate-100">

        <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                        Tambah Produk
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Tambahkan data produk baru.
                    </p>
                </div>

            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-8">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <form method="POST"
                      action="{{ route('dashboard.catalog.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf

                    {{-- GAMBAR (UPLOAD FILE) --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Gambar Laptop</label>

                        <input type="file"
                               name="gambar"
                               accept="image/*"
                               class="mt-1 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm file:mr-4 file:rounded-xl file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-sm file:font-semibold hover:file:bg-slate-200">

                        @error('gambar')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- NAMA --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Nama Laptop</label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                               class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                               placeholder="Contoh: ASUS Vivobook 14">
                        @error('nama')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SPESIFIKASI --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Spesifikasi</label>
                        <textarea name="spesifikasi" rows="4"
                                  class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                  placeholder="Contoh: Core i5, RAM 16GB, SSD 512GB">{{ old('spesifikasi') }}</textarea>
                        @error('spesifikasi')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- GRID --}}
                    <div class="grid gap-6 sm:grid-cols-3">

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Stok</label>
                            <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                            @error('stok')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Harga</label>
                            <input type="number" name="harga" value="{{ old('harga') }}" min="0"
                                   class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                                   placeholder="Contoh: 9500000">
                            @error('harga')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Kondisi</label>

                            <select name="kondisi"
                                    class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">

                                <option value="Baru" {{ old('kondisi') == 'Baru' ? 'selected' : '' }}>
                                    Baru
                                </option>

                                <option value="Bekas" {{ old('kondisi') == 'Bekas' ? 'selected' : '' }}>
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
                                class="rounded-2xl bg-green-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-green-500/20 transition hover:bg-green-700">
                            Simpan Data
                        </button>
                    </div>

                </form>
            </div>
        </main>
    </div>
</x-app-layout>