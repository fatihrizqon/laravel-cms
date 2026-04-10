<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\SeoService;
use App\Services\SiteSettingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        private SeoService $seoService,
        private SiteSettingService $settings
    ) {}

    /**
     * GET /  — Homepage: latest published posts.
     */
    public function index(Request $request): View
    {
        $perPage = (int) $this->settings->get('posts_per_page', 10);

        $posts = Post::with(['author', 'categories', 'seo'])
                     ->published()
                     ->ofType('post')
                     ->latest('published_at')
                     ->paginate($perPage);

        $seoMeta = [
            'meta_title'       => $this->settings->get('default_meta_title', config('app.name')),
            'meta_description' => $this->settings->get('default_meta_description'),
        ];

        return view('public.blog.index', compact('posts', 'seoMeta'));
    }

    /**
     * GET /blog/{slug}  — Single post.
     */
    public function show(string $slug): View
    {
        $post = Post::with(['author', 'categories', 'tags', 'seo'])
                    ->published()
                    ->ofType('post')
                    ->where('slug', $slug)
                    ->firstOrFail();

        $seoMeta = $this->seoService->resolve($post, [
            'meta_title'       => $post->title,
            'meta_description' => $post->excerpt,
            'og_image'         => $post->featured_image ? asset('storage/' . $post->featured_image) : null,
        ]);

        $schema = $this->seoService->articleSchema($post);

        $related = Post::with(['categories'])
                       ->published()
                       ->ofType('post')
                       ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $post->categories->pluck('id')))
                       ->where('id', '!=', $post->id)
                       ->latest('published_at')
                       ->limit(3)
                       ->get();

        return view('public.blog.show', compact('post', 'seoMeta', 'schema', 'related'));
    }

    /**
     * GET /category/{slug}  — Posts by category.
     */
    public function category(Request $request, string $slug): View
    {
        $category = Category::with('seo')->where('slug', $slug)->firstOrFail();

        $perPage = (int) $this->settings->get('posts_per_page', 10);

        $posts = Post::with(['author', 'categories'])
                     ->published()
                     ->ofType('post')
                     ->whereHas('categories', fn ($q) => $q->where('categories.id', $category->id))
                     ->latest('published_at')
                     ->paginate($perPage);

        $seoMeta = $this->seoService->resolve($category, [
            'meta_title'       => $category->name,
            'meta_description' => $category->description,
        ]);

        return view('public.blog.category', compact('category', 'posts', 'seoMeta'));
    }

    /**
     * GET /tag/{slug}  — Posts by tag.
     */
    public function tag(Request $request, string $slug): View
    {
        $tag = Tag::with('seo')->where('slug', $slug)->firstOrFail();

        $perPage = (int) $this->settings->get('posts_per_page', 10);

        $posts = Post::with(['author', 'categories'])
                     ->published()
                     ->ofType('post')
                     ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
                     ->latest('published_at')
                     ->paginate($perPage);

        $seoMeta = $this->seoService->resolve($tag, [
            'meta_title'       => $tag->name,
            'meta_description' => $tag->description,
        ]);

        return view('public.blog.tag', compact('tag', 'posts', 'seoMeta'));
    }
}
