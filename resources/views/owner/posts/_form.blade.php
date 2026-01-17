@php
    $isEdit = isset($post);

    $publishedChecked = old('publish_now');
    if ($publishedChecked === null) {
        // default: create = publish true, edit = publish true jika sudah published
        $publishedChecked = $isEdit ? (bool) ($post->published_at ?? false) : true;
    }
@endphp

<div class="grid gap-6 lg:grid-cols-12">
    {{-- LEFT: FORM --}}
    <div class="lg:col-span-8">
        <div class="rounded-3xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-gray-100">
                <h1 class="text-2xl font-semibold text-gray-900">
                    {{ $isEdit ? 'Edit Post' : 'Buat Post Baru' }}
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Pastikan judul jelas, cover menarik, excerpt singkat, konten rapi.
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
                        placeholder="Contoh: Cara Deploy Laravel ke VPS (Nginx + SSL)"
                        required
                    />
                    <p class="mt-2 text-xs text-gray-500">Judul dipakai untuk bikin slug otomatis.</p>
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
                        placeholder="contoh: cara-deploy-laravel-ke-vps"
                        required
                    />
                    <p class="mt-2 text-xs text-gray-500">
                        URL jadi: <span class="font-medium text-gray-700">/post/<span id="slugPreview">{{ old('slug', $post->slug ?? '') }}</span></span>
                    </p>
                </div>

                {{-- Row: Category + Date (opsional) --}}
                <div class="grid gap-4 sm:grid-cols-2">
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
                        <p class="mt-2 text-xs text-gray-500">Kategori dipakai untuk filter di navbar.</p>
                    </div>

                    {{-- Excerpt --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-800">Excerpt (ringkasan)</label>
                        <input
                            id="excerpt"
                            name="excerpt"
                            type="text"
                            maxlength="255"
                            value="{{ old('excerpt', $post->excerpt ?? '') }}"
                            class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:bg-white focus:border-gray-300 focus:ring-0"
                            placeholder="1–2 kalimat ringkas buat preview di listing"
                        />
                        <p class="mt-2 text-xs text-gray-500">Dipakai di kartu blog & subtitle.</p>
                    </div>
                </div>

                {{-- Cover Image --}}
                <div>
                    <label class="block text-sm font-medium text-gray-800">Cover Image</label>

                    <div class="mt-2 grid gap-4 sm:grid-cols-12 items-start">
                        <div class="sm:col-span-7">
                            <input
                                id="cover_image"
                                name="cover_image"
                                type="file"
                                accept="image/*"
                                class="block w-full text-sm text-gray-700
                                       file:mr-4 file:rounded-xl file:border-0
                                       file:bg-gray-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white
                                       hover:file:bg-gray-800"
                            />
                            <p class="mt-2 text-xs text-gray-500">
                                Rekomendasi: 1200×675 (16:9) biar pas di card & hero.
                            </p>
                        </div>

                        <div class="sm:col-span-5">
                            <div class="rounded-2xl border border-gray-200 bg-gray-50 overflow-hidden">
                                <div class="aspect-[16/9] w-full">
                                    @if($isEdit && !empty($post->cover_image))
                                        <img
                                            src="{{ asset('storage/' . $post->cover_image) }}"
                                            alt="Cover"
                                            class="h-full w-full object-cover"
                                            id="coverPreview"
                                        >
                                    @else
                                        <div class="h-full w-full flex items-center justify-center text-xs text-gray-500" id="coverEmpty">
                                            Belum ada cover
                                        </div>
                                        <img id="coverPreview" class="hidden h-full w-full object-cover" alt="Cover preview">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Content --}}
                <div>
                    <label class="block text-sm font-medium text-gray-800">Konten</label>
                    <textarea
                        name="content"
                        rows="14"
                        class="mt-2 w-full rounded-2xl border-gray-200 bg-gray-50 px-4 py-3 text-sm leading-relaxed focus:bg-white focus:border-gray-300 focus:ring-0"
                        placeholder="Tulis isi artikel di sini..."
                        required
                    >{{ old('content', $post->content ?? '') }}</textarea>

                    <p class="mt-2 text-xs text-gray-500">
                        Tip: pakai heading, paragraf pendek, dan list biar enak dibaca.
                    </p>
                </div>
            </div>

            {{-- ACTION BAR --}}
            <div class="p-6 sm:p-8 border-t border-gray-100 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('owner.posts.index') }}"
                   class="inline-flex justify-center rounded-2xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50">
                    ← Kembali
                </a>

                <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
                    <label class="inline-flex items-center gap-2 rounded-2xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-700">
                        <input
                            type="checkbox"
                            name="publish_now"
                            value="1"
                            class="rounded border-gray-300 text-gray-900 focus:ring-0"
                            @checked((bool) $publishedChecked)
                        />
                        Publish sekarang
                    </label>

                    <button
                        type="submit"
                        class="inline-flex justify-center rounded-2xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-gray-800"
                    >
                        {{ $isEdit ? 'Simpan Perubahan' : 'Publish Post' }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT: SIDEBAR --}}
    <div class="lg:col-span-4">
        <div class="lg:sticky lg:top-6 space-y-4">
            {{-- Preview --}}
            <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="text-sm font-semibold text-gray-900">Preview singkat</div>

                <div class="mt-4 rounded-2xl border border-gray-200 overflow-hidden">
                    <div class="aspect-[16/9] bg-gray-100">
                        <img id="prevCover" class="hidden h-full w-full object-cover" alt="Preview cover">
                        <div id="prevCoverEmpty" class="h-full w-full flex items-center justify-center text-xs text-gray-500">
                            Cover preview
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="text-xs text-gray-500">Judul</div>
                        <div id="prevTitle" class="mt-1 font-semibold text-gray-900">
                            {{ old('title', $post->title ?? 'Judul artikel...') }}
                        </div>

                        <div class="mt-4 text-xs text-gray-500">Slug</div>
                        <div class="mt-1 text-sm text-gray-800 break-words">
                            /post/<span id="prevSlug">{{ old('slug', $post->slug ?? '') }}</span>
                        </div>

                        <div class="mt-4 text-xs text-gray-500">Excerpt</div>
                        <div id="prevExcerpt" class="mt-1 text-sm text-gray-700 line-clamp-4">
                            {{ old('excerpt', $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags(old('content', $post->content ?? 'Isi artikel...')), 140)) }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="rounded-3xl border border-gray-200 bg-gray-50 p-6">
                <div class="text-sm font-semibold text-gray-900">Checklist</div>
                <ul class="mt-3 text-sm text-gray-600 space-y-2 list-disc ms-5">
                    <li>Cover 16:9 biar rapi di blog.</li>
                    <li>Excerpt 1–2 kalimat untuk preview.</li>
                    <li>Slug harus unik dan singkat.</li>
                </ul>
            </div>

            @if($isEdit && !empty($post->slug))
                <a href="{{ route('blog.show', $post->slug) }}"
                   class="inline-flex w-full items-center justify-center rounded-2xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Preview di Publik →
                </a>
            @endif
        </div>
    </div>
</div>

<script>
(function () {
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    const excerpt = document.getElementById('excerpt');
    const regen = document.getElementById('regenSlug');

    const slugPreview = document.getElementById('slugPreview');
    const prevTitle = document.getElementById('prevTitle');
    const prevSlug = document.getElementById('prevSlug');
    const prevExcerpt = document.getElementById('prevExcerpt');

    const coverInput = document.getElementById('cover_image');
    const coverPreview = document.getElementById('coverPreview');
    const coverEmpty = document.getElementById('coverEmpty');

    const prevCover = document.getElementById('prevCover');
    const prevCoverEmpty = document.getElementById('prevCoverEmpty');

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

    function setImagePreview(imgEl, emptyEl, file) {
        if (!imgEl) return;
        if (!file) return;

        const url = URL.createObjectURL(file);
        imgEl.src = url;
        imgEl.classList.remove('hidden');
        emptyEl?.classList.add('hidden');
    }

    function updatePreview() {
        if (prevTitle) prevTitle.textContent = title?.value || 'Judul artikel...';
        if (prevSlug) prevSlug.textContent = slug?.value || '';
        if (slugPreview) slugPreview.textContent = slug?.value || '';

        // excerpt: pakai excerpt kalau ada, kalau kosong fallback dari content
        if (prevExcerpt) {
            const ex = (excerpt?.value || '').trim();
            if (ex) {
                prevExcerpt.textContent = ex;
            } else {
                const content = document.querySelector('textarea[name="content"]')?.value || '';
                const plain = content.replace(/\s+/g, ' ').trim();
                prevExcerpt.textContent = plain ? (plain.length > 140 ? plain.slice(0, 140) + '…' : plain) : 'Isi artikel...';
            }
        }
    }

    // auto slug ketika slug belum disentuh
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

    excerpt?.addEventListener('input', updatePreview);
    document.querySelector('textarea[name="content"]')?.addEventListener('input', updatePreview);

    coverInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;

        // kanan: preview existing cover box
        if (coverPreview) setImagePreview(coverPreview, coverEmpty, file);

        // sidebar: preview card
        if (prevCover) setImagePreview(prevCover, prevCoverEmpty, file);
    });

    updatePreview();
})();
</script>
