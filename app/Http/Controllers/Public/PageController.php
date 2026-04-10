<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\SeoService;

class PageController extends Controller
{
    public function __construct(private SeoService $seoService) {}

    /**
     * GET /pages/{slug}  — Render a static CMS page.
     */
    public function show(string $slug)
    {
        $page = Post::with(['author', 'seo'])
                    ->published()
                    ->ofType('page')
                    ->where('slug', $slug)
                    ->firstOrFail();

        $seoMeta = $this->seoService->resolve($page, [
            'meta_title'       => $page->title,
            'meta_description' => $page->excerpt,
            'og_image'         => $page->featured_image ? asset('storage/' . $page->featured_image) : null,
        ]);

        return view('public.pages.show', compact('page', 'seoMeta'));
    }
}
