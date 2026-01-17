<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Post</h2>
                <p class="text-sm text-gray-500 mt-1">Perbarui judul, cover, kategori, dan konten.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('blog.show', $post->slug) }}"
                   class="inline-flex items-center justify-center rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Lihat di Publik →
                </a>

                <a href="{{ route('owner.posts.index') }}"
                   class="inline-flex items-center justify-center rounded-full bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                    Kelola Posts
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <form method="POST" action="{{ route('owner.posts.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('owner.posts._form', ['post' => $post, 'categories' => $categories])
        </form>

        <div class="mt-8">
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-red-700">Zona bahaya</div>
                    <div class="text-sm text-red-600">Hapus post ini secara permanen.</div>
                </div>

                <form method="POST" action="{{ route('owner.posts.destroy', $post) }}"
                      onsubmit="return confirm('Yakin hapus post ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Hapus Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
