<x-guest-layout>
    <div class="min-h-screen bg-gray-50">
        <div class="mx-auto max-w-6xl px-6 py-14">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                {{-- LEFT: Brand / info --}}
                <div class="hidden lg:block">
                    <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1 text-xs text-gray-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Owner access • Admin only
                    </div>

                    <h1 class="mt-4 text-4xl font-semibold tracking-tight text-gray-900">
                        Masuk untuk kelola blog.
                    </h1>
                    <p class="mt-3 max-w-md text-gray-600 leading-relaxed">
                        Login sebagai owner untuk menulis, edit, dan hapus postingan. Semua post langsung publish.
                    </p>

                    <div class="mt-8 rounded-3xl border border-gray-200 bg-white p-6">
                        <div class="flex items-center gap-3">
                            <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gray-900 text-white font-semibold">
                                B
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900">{{ config('app.name', 'Blog') }}</div>
                                <div class="text-sm text-gray-500">Laravel + Tailwind</div>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-3 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">✓</span>
                                CRUD postingan + kategori
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">✓</span>
                                Auto publish ketika owner post
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">✓</span>
                                Akses dibatasi middleware admin
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Login Card --}}
                <div>
                    <div class="mx-auto w-full max-w-md">
                        <a href="{{ route('blog.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900">
                            ← Kembali ke Home
                        </a>

                        <div class="relative overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
                            <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-gray-900 to-transparent opacity-10"></div>

                            <div class="relative p-7">
                                <div class="flex items-center gap-3">
                                    <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gray-900 text-white font-semibold">
                                        B
                                    </div>
                                    <div>
                                        <div class="text-lg font-semibold text-gray-900">Login</div>
                                        <div class="text-sm text-gray-500">Masuk sebagai owner</div>
                                    </div>
                                </div>

                                {{-- Session Status --}}
                                <x-auth-session-status class="mt-4" :status="session('status')" />

                                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                                    @csrf

                                    {{-- Email --}}
                                    <div>
                                        <x-input-label for="email" :value="__('Email')" />
                                        <x-text-input id="email"
                                            class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-gray-300 focus:ring-0"
                                            type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>

                                    {{-- Password --}}
                                    <div>
                                        <x-input-label for="password" :value="__('Password')" />
                                        <x-text-input id="password"
                                            class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-gray-300 focus:ring-0"
                                            type="password" name="password" required autocomplete="current-password" />
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>

                                    {{-- Remember --}}
                                    <div class="flex items-center justify-between">
                                        <label for="remember_me" class="inline-flex items-center">
                                            <input id="remember_me" type="checkbox"
                                                class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-0"
                                                name="remember">
                                            <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                        </label>

                                        @if (Route::has('password.request'))
                                            <a class="text-sm text-gray-600 hover:text-gray-900 hover:underline"
                                                href="{{ route('password.request') }}">
                                                {{ __('Forgot password?') }}
                                            </a>
                                        @endif
                                    </div>

                                    <button type="submit"
                                        class="w-full rounded-2xl bg-gray-900 px-4 py-3 text-sm font-semibold text-white hover:bg-black transition">
                                        Masuk
                                    </button>
                                </form>

                                <div class="mt-6 text-xs text-gray-500">
                                    Hanya owner/admin yang bisa mengakses panel.
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 text-center text-xs text-gray-500">
                            © {{ date('Y') }} {{ config('app.name', 'Blog') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Optional: Biar background guest-layout ga ngasih padding aneh --}}
    <style>
        main { padding: 0 !important; }
    </style>
</x-guest-layout>
