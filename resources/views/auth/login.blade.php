<x-guest-layout>

    {{-- CARD LOGIN --}}
    <div class="space-y-6">

        {{-- TITLE --}}
        <div class="text-center">
            <h2 class="text-2xl font-bold text-slate-900">
                Akun BestTop
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Masuk untuk melanjutkan
            </p>
        </div>

        {{-- STATUS --}}
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            {{-- EMAIL --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />

                <x-text-input id="email"
                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username" />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- PASSWORD --}}
            <div>
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password"
                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            {{-- REMEMBER + FORGOT --}}
            <div class="flex items-center justify-between">

                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me"
                        type="checkbox"
                        class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        name="remember">

                    <span class="ms-2 text-sm text-slate-600">
                        Ingat saya
                    </span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-slate-500 hover:text-slate-700"
                        href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif

            </div>

            {{-- BUTTON --}}
            <div class="pt-2">
                <x-primary-button
                    class="w-full justify-center rounded-2xl bg-green-500 py-3 text-sm font-semibold text-white shadow-lg shadow-green-500/20 hover:bg-green-700">
                    Masuk
                </x-primary-button>
            </div>

        </form>

    </div>

</x-guest-layout>