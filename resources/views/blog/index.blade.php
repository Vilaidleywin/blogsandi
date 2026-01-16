@extends('layouts.blog')

@section('title', 'Home • ' . config('app.name', 'Blog'))

@section('content')
{{-- HERO --}}
<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-gray-900 via-gray-900 to-transparent"></div>
    <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
    <div class="absolute -top-10 -right-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-6xl px-6 pt-12 pb-10">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs text-white/80">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Update terbaru & catatan belajar
            </div>

            <h1 class="mt-4 text-4xl sm:text-5xl font-semibold tracking-tight text-white">
                {{ config('app.name', 'Blog') }}
            </h1>

            <p class="mt-3 text-white/70 leading-relaxed">
                Pilih kategori di atas untuk mulai eksplor. Baca cepat, rapi, dan nyaman.
            </p>
        </div>
    </div>
</section>

{{-- LIST POSTINGAN (BLOG STYLE) --}}
<section class="mx-auto max-w-6xl px-6 pb-14">
    <div class="mt-6 flex items-center justify-between">
        <h2 class="text-base font-semibold text-gray-900">Postingan terbaru</h2>

        @auth
            <a href="{{ route('owner.posts.create') }}"
               class="inline-flex items-center rounded-full bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                + Tulis Post
            </a>
        @endauth
    </div>

    <div class="mt-6 space-y-6">
        @forelse ($posts as $post)
            <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm hover:shadow-md transition">
                <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500">
                    @if($post->category)
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-700">
                            {{ $post->category->name }}
                        </span>
                    @endif

                    <span>•</span>

                    <span>
                        {{ optional($post->published_at ?? $post->created_at)->format('d M Y') }}
                    </span>
                </div>

                <h3 class="mt-3 text-xl font-semibold text-gray-900 leading-snug">
                    <a href="{{ route('blog.show', $post->slug) }}" class="hover:underline">
                        {{ $post->title }}
                    </a>
                </h3>

                <p class="mt-3 text-gray-600 leading-relaxed">
                    {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 180) }}
                </p>

                <div class="mt-5">
                    <a href="{{ route('blog.show', $post->slug) }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-gray-900 hover:text-gray-700">
                        Baca selengkapnya
                        <span class="inline-block transition group-hover:translate-x-1">→</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center text-gray-600">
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
