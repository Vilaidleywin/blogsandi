<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Owner Panel • Posts</h2>

            <div class="flex items-center gap-2">
                <a href="{{ route('blog.index') }}"
                   class="rounded-lg border px-3 py-2 text-sm hover:bg-white">
                    Lihat Publik
                </a>

                <a href="{{ route('owner.posts.create') }}"
                   class="rounded-xl bg-gray-900 px-4 py-2 text-white text-sm font-medium hover:bg-gray-800">
                    + Post Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6">
        @if (session('success'))
            <div class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-5 py-4 border-b bg-gray-50 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Total post: <span class="font-semibold text-gray-900">{{ $posts->total() }}</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-600">
                        <tr class="border-b">
                            <th class="p-4">Judul</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Published</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="font-medium text-gray-900">{{ $post->title }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ $post->slug }}</div>
                                </td>

                                <td class="p-4 text-gray-700">
                                    {{ $post->category?->name ?? '-' }}
                                </td>

                                <td class="p-4 text-gray-700">
                                    {{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('d M Y H:i') : '-' }}
                                </td>

                                <td class="p-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('blog.show', $post->slug) }}"
                                           class="rounded-lg border px-3 py-1.5 hover:bg-white">
                                            Lihat
                                        </a>

                                        <a href="{{ route('owner.posts.edit', $post) }}"
                                           class="rounded-lg border px-3 py-1.5 hover:bg-white">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('owner.posts.destroy', $post) }}"
                                              onsubmit="return confirm('Hapus post ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border px-3 py-1.5 hover:bg-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="p-6 text-center text-gray-600" colspan="4">
                                    Belum ada post. Klik <span class="font-semibold">Post Baru</span> untuk mulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>
