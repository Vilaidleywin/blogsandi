<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC BLOG ROUTES (No Login)
|--------------------------------------------------------------------------
*/

// Home + filter kategori via query ?cat=slug
Route::get('/', function (Request $request) {
    $cat = $request->query('cat'); // slug kategori, contoh: edutech

    $posts = Post::query()
        ->whereNotNull('published_at')
        ->when($cat && $cat !== 'semua', function ($q) use ($cat) {
            $q->whereHas('category', fn($cq) => $cq->where('slug', $cat));
        })
        ->latest('published_at')
        ->paginate(6)
        ->appends(['cat' => $cat]);

    return view('blog.index', compact('posts', 'cat'));
})->name('blog.index');

// Detail post publik
Route::get('/post/{slug}', function (string $slug) {
    $post = Post::where('slug', $slug)
        ->whereNotNull('published_at')
        ->firstOrFail();

    return view('blog.show', compact('post'));
})->name('blog.show');

// Live search endpoint (return partial cards)
// Support kategori juga (?q=...&cat=...)
Route::get('/search', function (Request $request) {
    $q = trim((string) $request->query('q', ''));
    $cat = $request->query('cat'); // slug kategori

    $posts = Post::query()
        ->whereNotNull('published_at')
        ->when($cat && $cat !== 'semua', function ($query) use ($cat) {
            $query->whereHas('category', fn($cq) => $cq->where('slug', $cat));
        })
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        })
        ->latest('published_at')
        ->paginate(6);

    // keep query params on pagination
    $posts->appends(['q' => $q, 'cat' => $cat]);

    return view('blog.partials.cards', compact('posts', 'q', 'cat'));
})->name('blog.search');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Breeze Profile)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| OWNER / ADMIN ROUTES (Only Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/owner', function () {
        return redirect()->route('owner.posts.index');
    })->name('owner.dashboard');

    Route::resource('/owner/posts', PostController::class)->names('owner.posts');
});


/*
|--------------------------------------------------------------------------
| DEFAULT DASHBOARD (optional)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
