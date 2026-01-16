@extends('layouts.blog')

@section('title', $post->title . ' • ' . config('app.name', 'Blog'))

@section('content')
<section class="mx-auto max-w-3xl px-6 py-10">
    {{-- Back --}}
    <div class="mb-8">
        <a href="{{ route('blog.index', ['cat' => request('cat')]) }}"
           class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900">
            <span class="text-lg">←</span> Kembali
        </a>
    </div>

    {{-- Header --}}
    <header class="mb-8">
        <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500">
            @if($post->category)
                <a href="{{ route('blog.index', ['cat' => $post->category->slug]) }}"
                   class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200">
                    {{ $post->category->name }}
                </a>
            @else
                <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                    Tanpa Kategori
                </span>
            @endif

            <span>•</span>

            <span>
                {{ $post->published_at
                    ? \Carbon\Carbon::parse($post->published_at)->format('d M Y')
                    : $post->created_at->format('d M Y') }}
            </span>

            @auth
                <span>•</span>
                <a href="{{ route('owner.posts.edit', $post) }}"
                   class="underline underline-offset-4 hover:text-gray-900">
                    Edit (admin)
                </a>
            @endauth
        </div>

        <h1 class="mt-4 text-3xl sm:text-4xl font-bold tracking-tight text-gray-900 leading-tight">
            {{ $post->title }}
        </h1>

        {{-- Optional: deskripsi kalau punya field excerpt/subtitle --}}
        {{-- <p class="mt-3 text-base text-gray-600 leading-relaxed">{{ $post->excerpt }}</p> --}}
    </header>

    {{-- Content --}}
    <article class="rounded-2xl border border-gray-200 bg-white px-6 py-8 sm:px-10 sm:py-10 shadow-sm">
        <div class="prose prose-gray max-w-none
                    prose-headings:tracking-tight
                    prose-a:underline prose-a:underline-offset-4
                    prose-img:rounded-xl prose-img:shadow-sm
                    prose-blockquote:border-l-gray-300 prose-blockquote:text-gray-700
                    prose-hr:my-10">
            {{-- OPSI A (kalau konten kamu HTML dari editor, misal Trix/CKEditor/TinyMCE) --}}
            {!! $post->content !!}

            {{-- OPSI B (kalau konten kamu PLAIN TEXT, pakai ini dan HAPUS opsi A) --}}
            {{-- {!! nl2br(e($post->content)) !!} --}}
        </div>
    </article>

    {{-- Bottom navigation --}}
    <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('blog.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
            ← Home
        </a>

        @if($post->category)
            <a href="{{ route('blog.index', ['cat' => $post->category->slug]) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm text-white hover:bg-gray-800">
                Lihat kategori: {{ $post->category->name }} →
            </a>
        @endif
    </div>
</section>
@endsection
