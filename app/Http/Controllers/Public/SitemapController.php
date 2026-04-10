<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * GET /sitemap.xml
     */
    public function index(): Response
    {
        $posts = Post::published()
                     ->ofType('post')
                     ->select('slug', 'updated_at')
                     ->latest('updated_at')
                     ->get();

        $pages = Post::published()
                     ->ofType('page')
                     ->select('slug', 'updated_at')
                     ->latest('updated_at')
                     ->get();

        $categories = Category::select('slug', 'updated_at')
                               ->latest('updated_at')
                               ->get();

        $tags = Tag::select('slug', 'updated_at')
                   ->latest('updated_at')
                   ->get();

        $content = view('public.sitemap', compact('posts', 'pages', 'categories', 'tags'))->render();

        return response($content, 200, ['Content-Type' => 'application/xml']);
    }
}
