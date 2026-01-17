<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class PostController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $cat = $request->string('cat')->toString();      // slug category
        $status = $request->string('status')->toString(); // published | draft

        $posts = Post::query()
            ->with('category')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('title', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%");
                });
            })
            ->when($cat, function ($query) use ($cat) {
                $query->whereHas('category', fn($c) => $c->where('slug', $cat));
            })
            ->when($status === 'published', fn($query) => $query->whereNotNull('published_at'))
            ->when($status === 'draft', fn($query) => $query->whereNull('published_at'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = $this->categories();

        return view('owner.posts.index', compact('posts', 'categories'));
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
            'excerpt'     => ['nullable', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publish_now' => ['nullable'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $slugInput = $data['slug'] ?? null;
        $slug = $this->makeUniqueSlug($slugInput ?: $data['title']);

        $publishNow = $request->boolean('publish_now');

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('posts/covers', 'public');
        }

        Post::create([
            'user_id'      => auth()->id(),
            'title'        => $data['title'],
            'slug'         => $slug,
            'excerpt'      => $data['excerpt'] ?? null,
            'content'      => $data['content'],
            'cover_image'  => $coverPath,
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
            'excerpt'     => ['nullable', 'string', 'max:255'],
            'content'     => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'publish_now' => ['nullable'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $incomingSlug = trim((string) ($data['slug'] ?? ''));
        if ($incomingSlug === '') $incomingSlug = $data['title'];

        if (Str::slug($incomingSlug) !== $post->slug) {
            $post->slug = $this->makeUniqueSlug($incomingSlug, $post->id);
        }

        // cover upload (hapus cover lama kalau ada)
        if ($request->hasFile('cover_image')) {
            if (!empty($post->cover_image)) {
                Storage::disk('public')->delete($post->cover_image);
            }
            $post->cover_image = $request->file('cover_image')->store('posts/covers', 'public');
        }

        $post->title = $data['title'];
        $post->excerpt = $data['excerpt'] ?? null;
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
        if (!empty($post->cover_image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($post->cover_image);
        }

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
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
