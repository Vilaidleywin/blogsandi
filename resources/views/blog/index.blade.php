@extends('layouts.blog')

@section('title', 'Home • ' . config('app.name', 'Blog'))

@section('content')
    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900 via-gray-900 to-transparent"></div>
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -top-10 -right-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 pt-10 sm:pt-14 pb-10">
            <div class="grid gap-8 lg:grid-cols-12 items-start">
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs text-white/80">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Update terbaru & catatan belajar
                    </div>

                    <h1 class="mt-4 text-3xl sm:text-5xl font-semibold tracking-tight text-white">
                        {{ config('app.name', 'Blog') }}
                    </h1>

                    <p class="mt-3 text-white/70 leading-relaxed max-w-prose">
                        Pilih kategori di atas untuk mulai eksplor. Artikel ringan, rapi, dan enak dibaca.
                    </p>

                    <div class="mt-6 flex flex-col sm:flex-row gap-3">
                        <a href="#posts"
                            class="inline-flex justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 hover:bg-gray-100">
                            Lihat postingan
                        </a>

                        @auth
                            <a href="{{ route('owner.posts.create') }}"
                                class="inline-flex justify-center rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-600">
                                + Tulis Post
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="hidden lg:block lg:col-span-5">
                    <div class="rounded-2xl bg-white/10 p-6 text-white/80 border border-white/10">
                        <div class="text-sm font-semibold text-white">Navigasi cepat</div>
                        <div class="mt-3 text-sm leading-relaxed text-white/70">
                            Scroll untuk lihat postingan terbaru. Gunakan kategori di header untuk filter.
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-xl bg-white/10 p-3 border border-white/10">
                                <div class="text-white/90 font-semibold">Rapi</div>
                                <div class="mt-1 text-white/60">Layout fokus baca</div>
                            </div>
                            <div class="rounded-xl bg-white/10 p-3 border border-white/10">
                                <div class="text-white/90 font-semibold">Cepat</div>
                                <div class="mt-1 text-white/60">Ringkas & jelas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- POSTS --}}
    <section id="posts" class="mx-auto max-w-6xl px-4 sm:px-6 pb-14">
        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <h2 class="text-base font-semibold text-gray-900">Postingan terbaru</h2>

                {{-- badge count (opsional) --}}
                <span class="hidden sm:inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                    {{ method_exists($posts, 'total') ? $posts->total() : $posts->count() }} artikel
                </span>
            </div>

            @auth
                <a href="{{ route('owner.posts.create') }}"
                    class="inline-flex items-center justify-center rounded-full bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                    + Tulis Post
                </a>
            @endauth
        </div>

        {{-- GRID CARD --}}
        <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article
                    class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-md transition">
                    {{-- Cover (fallback kalau belum ada cover_image) --}}
                    <a href="{{ route('blog.show', $post->slug) }}" class="block">
                        <div class="aspect-[16/9] w-full bg-gradient-to-br from-gray-100 to-gray-200">
                            @if(!empty($post->cover_image))
                                <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                    loading="lazy">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <span class="text-xs text-gray-500">No cover</span>
                                </div>
                            @endif
                        </div>

                    </a>

                    <div class="p-6">
                        <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500">
                            @if($post->category)
                                <a href="{{ route('blog.index', ['cat' => $post->category->slug]) }}"
                                    class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-700 hover:bg-gray-200">
                                    {{ $post->category->name }}
                                </a>
                            @endif

                            <span class="text-gray-300">•</span>

                            <span>
                                {{ optional($post->published_at ?? $post->created_at)->format('d M Y') }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-lg sm:text-xl font-semibold text-gray-900 leading-snug">
                            <a href="{{ route('blog.show', $post->slug) }}" class="hover:underline">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <p class="mt-3 text-gray-600 leading-relaxed">
                            {{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 140) }}
                        </p>


                        <div class="mt-5">
                            <a href="{{ route('blog.show', $post->slug) }}"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-gray-900 hover:text-gray-700">
                                Baca selengkapnya
                                <span class="inline-block transition-transform duration-200 group-hover:translate-x-1">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div
                    class="md:col-span-2 lg:col-span-3 rounded-2xl border border-gray-200 bg-white p-10 text-center text-gray-600">
                    Belum ada postingan.
                </div>
            @endforelse
        </div>

        @if(method_exists($posts, 'links'))
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
@endsection