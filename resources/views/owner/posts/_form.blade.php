@php
    $isEdit = isset($post);
@endphp

<div class="grid gap-6 lg:grid-cols-3">
    {{-- LEFT: Form --}}
    <div class="lg:col-span-2">
        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm">
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <h1 class="text-2xl font-semibold text-gray-900">
                    {{ $isEdit ? 'Edit Post' : 'Buat Post Baru' }}
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Tulis artikel yang rapi dan enak dibaca. Owner langsung publish.
                </p>
            </div>

            <div class="p-6 sm:p-8 space-y-6">
                {{-- Errors --}}
                @if ($errors->any())
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <div class="font-semibold mb-2">Ada error:</div>
                        <ul class="list-disc ms-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-gray-800">Judul</label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title', $post->title ?? '') }}"
                        class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:bg-white focus:border-gray-300 focus:ring-0"
                        placeholder="Contoh: Cara bikin CRUD Laravel yang rapi"
                        required
                    />
                    <p class="mt-2 text-xs text-gray-500">Judul akan dipakai untuk bikin slug otomatis.</p>
                </div>

                {{-- Slug --}}
                <div>
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium text-gray-800">Slug</label>
                        <button type="button" id="regenSlug"
                            class="text-xs text-gray-600 hover:text-gray-900 underline">
                            generate ulang
                        </button>
                    </div>

                    <input
                        id="slug"
                        name="slug"
                        type="text"
                        value="{{ old('slug', $post->slug ?? '') }}"
                        class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:bg-white focus:border-gray-300 focus:ring-0"
                        placeholder="contoh: cara-bikin-crud-laravel"
                        required
                    />
                    <p class="mt-2 text-xs text-gray-500">
                        URL jadi: <span class="font-medium text-gray-700">/post/<span id="slugPreview">{{ old('slug', $post->slug ?? '') }}</span></span>
                    </p>
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-sm font-medium text-gray-800">Kategori</label>
                    <select
                        name="category_id"
                        class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:bg-white focus:border-gray-300 focus:ring-0"
                    >
                        <option value="">— Pilih kategori —</option>
                        @foreach($categories as $cat)
                            <option
                                value="{{ $cat->id }}"
                                @selected(old('category_id', $post->category_id ?? null) == $cat->id)
                            >
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-gray-500">Kategori dipakai untuk navbar filter.</p>
                </div>

                {{-- Content --}}
                <div>
                    <label class="block text-sm font-medium text-gray-800">Konten</label>
                    <textarea
                        name="content"
                        rows="10"
                        class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 text-sm leading-relaxed focus:bg-white focus:border-gray-300 focus:ring-0"
                        placeholder="Tulis isi artikel di sini..."
                        required
                    >{{ old('content', $post->content ?? '') }}</textarea>

                    <p class="mt-2 text-xs text-gray-500">
                        Tip: pakai paragraf baru biar rapih. (Enter untuk newline).
                    </p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="p-6 sm:p-8 border-t border-gray-100 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('owner.posts.index') }}"
                   class="inline-flex justify-center rounded-2xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                    ← Kembali
                </a>

                <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
                    {{-- Publish toggle --}}
                    <label class="inline-flex items-center gap-2 rounded-2xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700">
                        <input
                            type="checkbox"
                            name="publish_now"
                            value="1"
                            class="rounded border-gray-300 text-gray-900 focus:ring-0"
                            @checked(old('publish_now', ($post->published_at ?? null) ? true : true))
                        />
                        Publish sekarang
                    </label>

                    <button
                        type="submit"
                        class="inline-flex justify-center rounded-2xl bg-gray-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-gray-800"
                    >
                        {{ $isEdit ? 'Simpan Perubahan' : 'Publish Post' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: Preview card --}}
    <div class="lg:col-span-1">
        <div class="sticky top-6 space-y-4">
            <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold text-gray-900">Preview singkat</div>
                <div class="mt-3 rounded-2xl border border-gray-200 p-4">
                    <div class="text-xs text-gray-500">Judul</div>
                    <div id="prevTitle" class="mt-1 font-semibold text-gray-900">
                        {{ old('title', $post->title ?? 'Judul artikel...') }}
                    </div>

                    <div class="mt-4 text-xs text-gray-500">Slug</div>
                    <div class="mt-1 text-sm text-gray-800 break-words">
                        /post/<span id="prevSlug">{{ old('slug', $post->slug ?? '') }}</span>
                    </div>

                    <div class="mt-4 text-xs text-gray-500">Cuplikan</div>
                    <div id="prevExcerpt" class="mt-1 text-sm text-gray-700 line-clamp-4">
                        {{ \Illuminate\Support\Str::limit(strip_tags(old('content', $post->content ?? 'Isi artikel...')), 140) }}
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6">
                <div class="text-sm font-semibold text-gray-900">Catatan</div>
                <ul class="mt-3 text-sm text-gray-600 space-y-2 list-disc ms-5">
                    <li>Slug harus unik.</li>
                    <li>Kategori biar navbar rapi.</li>
                    <li>Owner publish langsung.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    const regen = document.getElementById('regenSlug');

    const slugPreview = document.getElementById('slugPreview');
    const prevTitle = document.getElementById('prevTitle');
    const prevSlug = document.getElementById('prevSlug');
    const prevExcerpt = document.getElementById('prevExcerpt');

    function slugify(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/[\s\_]+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }

    function updatePreview() {
        if (prevTitle) prevTitle.textContent = title?.value || 'Judul artikel...';
        if (prevSlug) prevSlug.textContent = slug?.value || '';
        if (slugPreview) slugPreview.textContent = slug?.value || '';

        if (prevExcerpt) {
            const content = document.querySelector('textarea[name="content"]')?.value || '';
            const plain = content.replace(/\s+/g, ' ').trim();
            prevExcerpt.textContent = plain ? (plain.length > 140 ? plain.slice(0, 140) + '…' : plain) : 'Isi artikel...';
        }
    }

    // auto slug ketika slug kosong / belum diedit manual
    let slugTouched = false;
    slug?.addEventListener('input', () => { slugTouched = true; updatePreview(); });

    title?.addEventListener('input', () => {
        if (!slugTouched || !slug.value) {
            slug.value = slugify(title.value);
        }
        updatePreview();
    });

    regen?.addEventListener('click', () => {
        slugTouched = true;
        slug.value = slugify(title.value);
        updatePreview();
    });

    document.querySelector('textarea[name="content"]')?.addEventListener('input', updatePreview);

    updatePreview();
})();
</script>
