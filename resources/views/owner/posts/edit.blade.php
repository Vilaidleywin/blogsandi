<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Post</h2>
            <a href="{{ route('blog.show', $post->slug) }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                Lihat di Publik →
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6">
        <form method="POST" action="{{ route('owner.posts.update', $post) }}">
            @csrf
            @method('PUT')
            @include('owner.posts._form', ['post' => $post, 'categories' => $categories])
        </form>

        <div class="mt-6">
            <form method="POST" action="{{ route('owner.posts.destroy', $post) }}"
                  onsubmit="return confirm('Yakin hapus post ini?')">
                @csrf
                @method('DELETE')
                <button class="text-sm text-red-600 hover:text-red-700 underline">
                    Hapus Post
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
