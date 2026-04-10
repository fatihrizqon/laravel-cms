<?php

namespace App\Http\Controllers\Dashboard;

use App\Enum\PostStatusEnum;
use App\Enum\PostTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\SeoService;
use App\Traits\AuthorizationTrait;
use App\Traits\ControllerTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    use ControllerTrait, AuthorizationTrait;

    public function __construct(private SeoService $seoService)
    {
        $this->authorizeResource(Post::class, 'post');
    }

    /**
     * Display a listing of posts.
     */
    public function index(Request $request): View
    {
        $models = Post::with(['author', 'categories'])
                      ->filter($request->get('filters'))
                      ->search($request->get('search'))
                      ->latest('published_at')
                      ->paginate($request->get('per-page', 15))
                      ->appends('query', null)
                      ->withQueryString();

        $statuses   = PostStatusEnum::labels();
        $types      = PostTypeEnum::labels();
        $categories = Category::orderBy('name')->get();

        return view('cms.posts.index', compact('models', 'statuses', 'types', 'categories'));
    }

    /**
     * Show the form for creating/editing a post.
     */
    public function form(?string $id = null): View
    {
        $model      = empty($id) ? new Post : Post::find($id);
        $statuses   = PostStatusEnum::labels();
        $types      = PostTypeEnum::labels();
        $categories = Category::orderBy('name')->get();
        $tags       = Tag::orderBy('name')->get();

        return view('cms.posts.form', compact('model', 'statuses', 'types', 'categories', 'tags'));
    }

    /**
     * Save (create or update) a post.
     */
    public function save(Request $request, ?string $id = null)
    {
        $model  = empty($id) ? new Post : Post::find($id);
        $params = $request->all();

        // Auto-generate slug if empty
        if (empty($params['slug'])) {
            $params['slug'] = Str::slug($params['title'] ?? '');
        }

        // Set author on create
        if (empty($id)) {
            $params['author_id'] = auth()->id();
        }

        // Set published_at when publishing
        if (($params['status'] ?? '') === PostStatusEnum::Published->value && empty($model->published_at)) {
            $params['published_at'] = now();
        }

        $model->validator($params, $model->rules(empty($id) ? null : 'update'))->validate();

        $model->autoFill($params);
        $model->save();

        // Sync categories & tags
        if ($request->has('categories')) {
            $model->categories()->sync($request->input('categories', []));
        }

        if ($request->has('tags')) {
            $model->tags()->sync($request->input('tags', []));
        }

        // Save SEO
        if ($request->has('seo')) {
            $this->seoService->save($model, $request->input('seo', []));
        }

        return redirect()->route('cms.posts.index')
                         ->with('success', 'Post berhasil disimpan.');
    }

    /**
     * Delete a post.
     */
    public function delete(string $id, Request $request)
    {
        $model = Post::find($id);

        try {
            $model->deleteOrFail();
        } catch (\Throwable $e) {
            return redirect()->back()->with('warning', 'Tidak dapat menghapus post ini.');
        }

        if ($request->ajax()) return;

        return redirect()->back()->with('success', 'Post berhasil dihapus.');
    }
}
