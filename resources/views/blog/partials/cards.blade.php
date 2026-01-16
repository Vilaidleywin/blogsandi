<div class="space-y-6">
    @forelse ($posts as $post)
        <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm hover:shadow-md transition">
            <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500">
                @if($post->category)
                    <a href="{{ route('blog.index', ['cat' => $post->category->slug]) }}"
                       class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-200">
                        {{ $post->category->name }}
                    </a>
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
                {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 220) }}
            </p>

            <div class="mt-5">
                <a href="{{ route('blog.show', $post->slug) }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-900 hover:text-gray-700">
                    Baca selengkapnya <span class="inline-block">→</span>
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
