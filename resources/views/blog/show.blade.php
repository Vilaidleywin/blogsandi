@extends('layouts.blog')

@section('title', $post->title . ' • ' . config('app.name', 'Blog'))

@section('content')
    @php
        $published = $post->published_at ? \Carbon\Carbon::parse($post->published_at) : $post->created_at;
        $cat = $post->category;
    @endphp

    {{-- HERO COVER --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900 via-gray-900 to-transparent"></div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 pt-10 pb-10">
            {{-- Back --}}
            <div class="mb-6">
                <a href="{{ route('blog.index', ['cat' => request('cat')]) }}"
                    class="inline-flex items-center gap-2 text-sm text-white/70 hover:text-white">
                    <span class="text-lg">←</span> Kembali
                </a>
            </div>

            <div class="grid gap-8 lg:grid-cols-12 items-start">
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-2 text-sm text-white/70">
                        @if($cat)
                            <a href="{{ route('blog.index', ['cat' => $cat->slug]) }}"
                                class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/80 hover:bg-white/15">
                                {{ $cat->name }}
                            </a>
                        @else
                            <span
                                class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/80">
                                Tanpa Kategori
                            </span>
                        @endif

                        <span class="text-white/30">•</span>
                        <span>{{ $published->format('d M Y') }}</span>

                        @auth
                            <span class="text-white/30">•</span>
                            <a href="{{ route('owner.posts.edit', $post) }}"
                                class="underline underline-offset-4 hover:text-white">
                                Edit (admin)
                            </a>
                        @endauth
                    </div>

                    <h1 class="mt-4 text-3xl sm:text-5xl font-bold tracking-tight text-white leading-tight">
                        {{ $post->title }}
                    </h1>

                    @if(!empty($post->excerpt))
                        <p class="mt-4 text-white/70 leading-relaxed max-w-prose">
                            {{ $post->excerpt }}
                        </p>
                    @endif

                    {{-- quick actions --}}
                    <div class="mt-6 flex flex-col sm:flex-row gap-3">
                        <a href="#content"
                            class="inline-flex justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 hover:bg-gray-100">
                            Baca sekarang
                        </a>

                        {{-- share link simple --}}
                        <button type="button"
                            onclick="navigator.clipboard.writeText(window.location.href).then(()=>{this.innerText='Link tersalin ✓'})"
                            class="inline-flex justify-center rounded-full bg-white/10 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/15 border border-white/10">
                            Salin link
                        </button>
                    </div>
                </div>

                {{-- Cover image (optional) --}}
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                        <div class="aspect-[16/10] w-full bg-gradient-to-br from-white/10 to-white/5">
                            @if(!empty($post->cover_image))
                                <img src="{{ asset('storage/' . $post->cover_image) }}" alt="{{ $post->title }}"
                                    class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <span class="text-xs text-white/50">No cover</span>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BODY --}}
    <section id="content" class="mx-auto max-w-6xl px-4 sm:px-6 pb-16">
        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Main article --}}
            <div class="lg:col-span-8">
                <article class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-10 shadow-sm">
                    <div class="prose prose-gray max-w-none
                            prose-headings:tracking-tight
                            prose-a:underline prose-a:underline-offset-4
                            prose-img:rounded-xl prose-img:shadow-sm
                            prose-blockquote:border-l-gray-300 prose-blockquote:text-gray-700
                            prose-hr:my-10">
                        {!! $post->content !!}
                        {{-- kalau plain text:
                        {!! nl2br(e($post->content)) !!}
                        --}}
                    </div>
                </article>

                {{-- Bottom nav --}}
                <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('blog.index') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        ← Home
                    </a>

                    @if($cat)
                        <a href="{{ route('blog.index', ['cat' => $cat->slug]) }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm text-white hover:bg-gray-800">
                            Lihat kategori: {{ $cat->name }} →
                        </a>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="lg:col-span-4">
                <div class="space-y-6 lg:sticky lg:top-6">
                    {{-- Card meta --}}
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="text-sm font-semibold text-gray-900">Info</div>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-gray-500">Tanggal</dt>
                                <dd class="font-medium text-gray-900">{{ $published->format('d M Y') }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-gray-500">Kategori</dt>
                                <dd class="font-medium text-gray-900">{{ $cat?->name ?? '—' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-gray-500">Estimasi baca</dt>
                                <dd class="font-medium text-gray-900">
                                    @php
                                        $words = str_word_count(strip_tags($post->content ?? ''));
                                        $minutes = max(1, (int) ceil($words / 200));
                                    @endphp
                                    {{ $minutes }} menit
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex gap-2">
                            <button type="button"
                                onclick="navigator.clipboard.writeText(window.location.href).then(()=>{this.innerText='Tersalin ✓'})"
                                class="flex-1 rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                                Salin link
                            </button>
                            <a href="#content"
                                class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                                Ke atas
                            </a>
                        </div>
                    </div>

                    {{-- Related posts (opsional)
                    Kamu perlu kirim $relatedPosts dari controller (limit 3-5).
                    --}}
                    @isset($relatedPosts)
                        @if($relatedPosts->count())
                            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                                <div class="text-sm font-semibold text-gray-900">Artikel terkait</div>
                                <div class="mt-4 space-y-4">
                                    @foreach($relatedPosts as $rp)
                                        <a href="{{ route('blog.show', $rp->slug) }}"
                                            class="block rounded-xl p-3 hover:bg-gray-50 border border-gray-100">
                                            <div class="text-sm font-semibold text-gray-900 leading-snug">
                                                {{ $rp->title }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500">
                                                {{ optional($rp->published_at ?? $rp->created_at)->format('d M Y') }}
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endisset
                </div>
            </aside>
        </div>
    </section>
@endsection