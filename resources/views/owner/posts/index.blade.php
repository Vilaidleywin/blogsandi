<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Owner Panel • Posts</h2>
                <p class="mt-1 text-sm text-gray-500">Kelola artikel, cek status publish, dan edit cepat.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <a href="{{ route('blog.index') }}"
                   class="inline-flex items-center justify-center rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Lihat Publik
                </a>

                <a href="{{ route('owner.posts.create') }}"
                   class="inline-flex items-center justify-center rounded-full bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                    + Post Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        @if (session('success'))
            <div class="mb-5 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Toolbar: search + filters --}}
        <div class="mb-5 grid gap-3 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <form method="GET" class="flex flex-col sm:flex-row gap-2">
                    <div class="flex-1">
                        <label class="sr-only">Cari</label>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari judul / slug..."
                            class="w-full rounded-2xl border-gray-200 bg-white px-4 py-2.5 text-sm focus:border-gray-300 focus:ring-0"
                        />
                    </div>

                    <button
                        class="inline-flex items-center justify-center rounded-2xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800">
                        Cari
                    </button>

                    @if(request()->hasAny(['q','cat','status']))
                        <a href="{{ route('owner.posts.index') }}"
                           class="inline-flex items-center justify-center rounded-2xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="lg:col-span-4">
                <form method="GET" class="grid grid-cols-2 gap-2">
                    {{-- keep q when filtering --}}
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    <select name="cat"
                        class="rounded-2xl border-gray-200 bg-white px-3 py-2.5 text-sm focus:border-gray-300 focus:ring-0"
                        onchange="this.form.submit()">
                        <option value="">Semua kategori</option>
                        @foreach($categories ?? [] as $c)
                            <option value="{{ $c->slug }}" @selected(request('cat') === $c->slug)>{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <select name="status"
                        class="rounded-2xl border-gray-200 bg-white px-3 py-2.5 text-sm focus:border-gray-300 focus:ring-0"
                        onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        <option value="published" @selected(request('status') === 'published')>Published</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    </select>
                </form>
            </div>
        </div>

        {{-- Card table --}}
        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="text-sm text-gray-600">
                    Total post:
                    <span class="font-semibold text-gray-900">{{ $posts->total() }}</span>
                </div>

                <div class="text-xs text-gray-500">
                    Menampilkan {{ $posts->firstItem() ?? 0 }}–{{ $posts->lastItem() ?? 0 }}
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-600 bg-white">
                        <tr class="border-b">
                            <th class="p-4">Post</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($posts as $post)
                            @php
                                $isPublished = !empty($post->published_at);
                                $date = $isPublished
                                    ? \Carbon\Carbon::parse($post->published_at)->format('d M Y H:i')
                                    : '—';
                            @endphp

                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="flex items-start gap-3">
                                        {{-- mini cover (optional) --}}
                                        <div class="hidden sm:block h-12 w-16 overflow-hidden rounded-xl bg-gray-100 border border-gray-200">
                                            @if(!empty($post->cover_image))
                                                <img src="{{ asset('storage/' . $post->cover_image) }}"
                                                     alt="cover" class="h-full w-full object-cover">
                                            @endif
                                        </div>

                                        <div class="min-w-0">
                                            <div class="font-semibold text-gray-900 truncate">
                                                {{ $post->title }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500 break-words">
                                                <span class="font-medium text-gray-600">Slug:</span> {{ $post->slug }}
                                            </div>
                                            <div class="mt-1 text-xs text-gray-500">
                                                <span class="font-medium text-gray-600">Publish:</span> {{ $date }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4 text-gray-700">
                                    @if($post->category)
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-700">
                                            {{ $post->category->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    @if($isPublished)
                                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('blog.show', $post->slug) }}"
                                           class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            Lihat
                                        </a>

                                        <a href="{{ route('owner.posts.edit', $post) }}"
                                           class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('owner.posts.destroy', $post) }}"
                                              onsubmit="return confirm('Hapus post ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="inline-flex items-center justify-center rounded-xl border border-red-200 bg-white px-3 py-2 text-sm text-red-700 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="p-10 text-center text-gray-600" colspan="4">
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
