<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Blog'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900">

    {{-- HEADER --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6">
            <div class="h-16 flex items-center justify-between gap-4">

                {{-- LOGO --}}
                <a href="{{ route('blog.index') }}" class="flex items-center gap-2 font-semibold shrink-0">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-gray-900 text-white text-sm">
                        B
                    </span>
                    <span class="hidden sm:block">{{ config('app.name', 'Blog') }}</span>
                </a>

                {{-- RIGHT ACTIONS --}}
                <div class="flex items-center gap-3 shrink-0">
                    @auth
                        <a href="{{ route('owner.posts.index') }}"
                           class="rounded-full bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                            Write
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-gray-700 hover:text-gray-900 hover:underline">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-50">
                            Login
                        </a>
                    @endauth
                </div>
            </div>

            {{-- CATEGORY BAR (CENTERED) --}}
            <div class="pb-3">
                <div class="flex overflow-x-auto">
                    <div class="mx-auto flex w-max items-center gap-6 text-sm">
                        @php $activeCat = request('cat') ?? 'semua'; @endphp

                        @foreach($navCategories as $c)
                            @php $slug = $c->slug; @endphp
                            <a href="{{ route('blog.index', ['cat' => $slug === 'semua' ? null : $slug]) }}"
                               class="relative whitespace-nowrap py-2 transition
                               {{ $activeCat === $slug || ($activeCat === 'semua' && $slug === 'semua')
                                    ? 'font-semibold text-gray-900'
                                    : 'text-gray-600 hover:text-gray-900' }}">
                                {{ $c->name }}

                                @if($activeCat === $slug || ($activeCat === 'semua' && $slug === 'semua'))
                                    <span class="absolute left-0 right-0 -bottom-1 h-0.5 rounded-full bg-yellow-500"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Smooth transition to dark footer --}}
    <div class="h-12 bg-gradient-to-b from-gray-50 to-gray-950"></div>

    {{-- FOOTER (DARK PREMIUM) --}}
    <footer class="bg-gray-950 text-gray-300">
        <div class="max-w-6xl mx-auto px-6 py-14">
            <div class="flex flex-col gap-10 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <div class="flex items-center gap-2 font-semibold text-white">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-white/10 text-white text-sm">
                            B
                        </span>
                        <span>{{ config('app.name', 'Blog') }}</span>
                    </div>

                    <p class="mt-3 text-sm text-gray-400 max-w-sm leading-relaxed">
                        Catatan belajar, artikel singkat, dan update terbaru. Clean, cepat, dan enak dibaca.
                    </p>

                    <div class="mt-5 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-gray-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Online • Laravel + Tailwind
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-10 text-sm">
                    <div>
                        <div class="font-semibold text-white">Menu</div>
                        <div class="mt-4 flex flex-col gap-2 text-gray-400">
                            <a href="{{ route('blog.index') }}" class="hover:text-white transition">Home</a>
                            @auth
                                <a href="{{ route('owner.posts.index') }}" class="hover:text-white transition">Write</a>
                            @else
                                <a href="{{ route('login') }}" class="hover:text-white transition">Login</a>
                            @endauth
                        </div>
                    </div>

                    <div>
                        <div class="font-semibold text-white">Kategori</div>
                        <div class="mt-4 flex flex-col gap-2 text-gray-400">
                            @foreach($navCategories->take(5) as $c)
                                <a href="{{ route('blog.index', ['cat' => $c->slug === 'semua' ? null : $c->slug]) }}"
                                   class="hover:text-white transition">
                                    {{ $c->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 border-t border-white/10 pt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="text-sm text-gray-500">
                    © {{ date('Y') }} {{ config('app.name', 'Blog') }}. All rights reserved.
                </div>

                <div class="text-sm text-gray-500">
                    Built with <span class="text-gray-300 font-medium">Laravel</span> & <span class="text-gray-300 font-medium">Tailwind</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>