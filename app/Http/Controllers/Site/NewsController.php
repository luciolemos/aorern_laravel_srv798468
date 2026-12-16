<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->filled('categoria')
            ? PostCategory::where('slug', $request->string('categoria'))->first()
            : null;

        $posts = Post::published()->with('category')
            ->when($category, fn ($q) => $q->where('post_category_id', $category->id))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%'.$request->string('q').'%')
                ->orWhere('excerpt', 'like', '%'.$request->string('q').'%')))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('site.news.index', [
            'posts' => $posts,
            'category' => $category,
            'categories' => PostCategory::whereHas('posts', fn ($q) => $q->published())->orderBy('name')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::with('category', 'author')->where('slug', $slug)->firstOrFail();

        // Quem está no painel vê a prévia de rascunhos; o público só vê publicadas.
        abort_unless(
            Post::published()->whereKey($post->id)->exists() || (auth()->user()?->role?->canAccessPanel() ?? false),
            404,
        );

        return view('site.news.show', [
            'post' => $post,
            'related' => Post::published()->whereKeyNot($post->id)
                ->when($post->post_category_id, fn ($q) => $q->where('post_category_id', $post->post_category_id))
                ->latest('published_at')->take(3)->get(),
        ]);
    }
}
