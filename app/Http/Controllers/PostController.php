<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('category')
            ->latest()
            ->paginate(10);

        return view('owner.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = $this->categories();
        return view('owner.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publish_now' => ['nullable'],
        ]);

        $slugInput = $data['slug'] ?? null;
        $slug = $this->makeUniqueSlug($slugInput ?: $data['title']);

        $publishNow = $request->boolean('publish_now');

        Post::create([
            'user_id'      => auth()->id(),
            'title'        => $data['title'],
            'slug'         => $slug,
            'content'      => $data['content'],
            'category_id'  => $data['category_id'] ?? null,
            'published_at' => $publishNow ? now() : null,
        ]);

        return redirect()
            ->route('owner.posts.index')
            ->with('success', $publishNow ? 'Post berhasil dipublish!' : 'Post berhasil disimpan (draft).');
    }

    public function edit(Post $post)
    {
        $categories = $this->categories();
        return view('owner.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publish_now' => ['nullable'],
        ]);

        // slug update kalau user ubah title/slug
        $incomingSlug = trim((string) ($data['slug'] ?? ''));
        if ($incomingSlug === '') {
            $incomingSlug = $data['title'];
        }

        // cek apakah slug perlu di-update
        $newSlugBase = Str::slug($incomingSlug);
        if ($newSlugBase !== $post->slug && Str::slug($post->title) !== Str::slug($data['title'])) {
            // kondisi ini jarang kepake, tapi aman.
        }

        if (Str::slug($incomingSlug) !== $post->slug) {
            $post->slug = $this->makeUniqueSlug($incomingSlug, $post->id);
        }

        $post->title = $data['title'];
        $post->content = $data['content'];
        $post->category_id = $data['category_id'] ?? null;

        $publishNow = $request->boolean('publish_now');
        $post->published_at = $publishNow ? ($post->published_at ?? now()) : null;

        $post->save();

        return redirect()
            ->route('owner.posts.index')
            ->with('success', 'Post berhasil diupdate!');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()
            ->route('owner.posts.index')
            ->with('success', 'Post berhasil dihapus.');
    }

    // Optional: public blog pakai routes closure
    public function show(Post $post)
    {
        abort(404);
    }

    /**
     * Ambil kategori untuk dropdown (exclude 'semua').
     */
    private function categories()
    {
        return Category::query()
            ->where('slug', '!=', 'semua')
            ->orderBy('name')
            ->get();
    }

    /**
     * Buat slug unik dari title/slug input.
     */
    private function makeUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $slug = Str::slug($source);
        $base = $slug ?: 'post';

        $slug = $base;
        $i = 2;

        while (
            Post::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
